<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;
use setasign\Fpdi\Fpdi;
use Illuminate\Support\Str;
use Config;
use Redirect;
use Session;
use DateTime;
use stdClass;
use PDF;
// use Input;


use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class TilbudController extends Controller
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

            $mainheading = 'Tilbud';
            $has_admin = $this->has_access('is_admin');
            $menu = 'tilbud';
            $userid = Auth::user()->id;
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));

            
            $subs_paid = $tilbud_paid = 0;
            if($this->has_access('is_admin'))
            {
                $subs_paid = 1;
            }
            else 
            {
                // if($fetchCompany->member_ship == "pro")
                // {
                //     $subs = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship);
                //     if($subs)
                // 		$subs_paid = 1;
                // }

                // if($fetchCompany->member_ship == "basis")
                // {
                //     $basis = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                //     if($basis)
                // 	{
                //         foreach ($basis as $key => $info) 
                // 		{
                // 			if(isset($info->usubs_tilbud_create))
                // 			{
                // 				$tilbud_paid += $info->usubs_tilbud_create;
                // 			}
                // 		}

                //     }
                // }
            }
            $iframe = Session::get('iframe');
            $tilbud = DB::table('tilbud')
                                        ->leftJoin('kunder','kunder.id', 'tilbud.kundeid')
                                        ->leftJoin('skabeloner',function ($join) {
                                            $join->on('skabeloner.titel', '=', 'tilbud.id')
                                                ->on('skabeloner.company_id', '=', 'tilbud.company_id');
                                        })
                                        ->where('tilbud.company_id','=',$fetchCompany->id)
                                        ->orderby('tilbud.id','DESC')
                                        ->get(array('tilbud.id',
                                                    'tilbud.titel',
                                                    'tilbud.tilbudOprettet',
                                                    'tilbud.tilbudRettet',
                                                    'tilbud.status',
                                                    'tilbud.kundeid',
                                                    'kunder.navn',
                                                    'skabeloner.type'
                                                )); 
            // echo "<pre>";
            // print_r($tilbud);
            // echo "</pre>";
            // die();
            return view('tilbud/tilbud', [
                                            'mainheading' => $mainheading, 
                                            'fetchCompany' => $fetchCompany,
                                            'has_admin' => $has_admin,
                                            'menu' => $menu,
                                            'userid' => $userid,
                                            'iframe' => $iframe,
                                            'tilbud' => $tilbud
                                        ]);
            // die('333333333333333333');
        }
    }

    public function tekstoldTilbud($id)
    {
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            if($this->isTilbud($id) && isset($id))
            {
                $tilbud_kunde_exist = new stdClass();
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = array();
                $fetchCompany =DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));

                if($fetchCompany->member_ship == 'basis')
                {
                    $tilbud_kunde_exist = DB::table('tilbud')
                                                ->where('company_id', '=', $fetchCompany->id)
                                                ->where('id', '=', $id)
                                                ->where('kundeid', '!=', 0)
                                                ->first(array('id'));
                    
                    if($tilbud_kunde_exist &&  isset($tilbud_kunde_exist->id) && $tilbud_kunde_exist->id > 0)
                    {
                        // echo public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_kunde_exist->id);
                        if(is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_kunde_exist->id))){
                            return Redirect::back()->with('warning', __('member.cannot_edit_subscribe', array('subs_link' => secure_url('kunder/subscribe?e=1'))));
                        }
                    }
                }
                // die('Stop delete');
                /*$randomDate = new DateTime();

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

                $data = json_decode($tilbud->tilbudsdata);

                $kunde = DB::table('kunder')
                            ->where('company_id','=',$fetchCompany->id)
                            ->where('id','=',$tilbud->kundeid)
                            ->first();

                $kundeAtts = DB::table('kunder_kontaktperson')
                                ->where('kunde_id','=',$kunde->id)
                                ->orderby('id','ASC')->get();
                
                $default=0;
                if(count($kundeAtts)>0)
                {
                    foreach ($kundeAtts as $key => $value) 
                    {
                        if($value->default==1)
                        {
                            $default=1;
                            $value->id;

                            $kundeAtt = DB::table('kunder_kontaktperson')
                                            ->where('id','=',$value->id)
                                            ->orderby('id','ASC')
                                            ->first();
                            break;
                        }
                    }
                }

                if($default==0 && count($kundeAtts)>0)
                {
                    $kundeAtt = DB::table('kunder_kontaktperson')
                                    ->where('kunde_id','=',$kunde->id)
                                    ->orderby('id','ASC')
                                    ->first();
                }

                $koder = array(0 => '110',1 => '111',2 => '210',3 => '211',4 => '220',5 => '221',6 => '222',7 => '310',8 => '311',9 => '320',10 => '321',11 => '322',12 => '330',13 => '331',14 => '332',15 => '333',16 => '410',17 => '411',18 => '420',19 => '421',20 => '422',21 => '430',22 => '431',23 => '432',24 => '433',25 => '440',26 => '441',27 => '442',28 => '443',29 => '444',30 => '510',31 => '511',32 => '520',33 => '521',34 => '522',35 => '530',36 => '531',37 => '532',38 => '533',39 => '540',40 => '541',41 => '542',42 => '543',43 => '544',44 => '550',45 => '551',46 => '552',47 => '553',48 => '554',49 => '555',50 => '610',51 => '611',52 => '620',53 => '621',54 => '622',55 => '630',56 => '631',57 => '632',58 => '633',59 => '640',60 => '641',61 => '642',62 => '643',63 => '644',64 => '650',65 => '651',66 => '652',67 => '653',68 => '654',69 => '655',70 => '660',71 => '661',72 => '662',73 => '663',74 => '664',75 => '665',76 => '666',77 => '710',78 => '711',79 => '720',80 => '721',81 => '722',82 => '730',83 => '731',84 => '732',85 => '733',86 => '740',87 => '741',88 => '742',89 => '743',90 => '744',91 => '750',92 => '751',93 => '752',94 => '753',95 => '754',96 => '755',97 => '760',98 => '761',99 => '762',100 => '763',101 => '764',102 => '765',103 => '766',104 => '770',105 => '771',106 => '772',107 => '773',108 => '774',109 => '775',110 => '776',111 => '777',);
                $maaneder = array("januar","februar","marts","april","maj","juni","juli","august","september","oktober","november","december",);
                $dato = date("d",$tilbud->tilbudoprettet).'. '.$maaneder[date("n",$tilbud->tilbudoprettet)-1].' '.date("Y",$tilbud->tilbudoprettet);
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
                if($custom_template)
                {
                    $search[] = '[[Virksomhed]]';
                    $replace[] = $kunde->navn;
                    
                    $search[] = '[[Telefon]]';
                    $replace[] = $kunde->telefon;
                    $search[] = '[[Email]]';
                    $replace[] = $kunde->email;
                    
                    $search[] = '[[Navn]]';
                    $replace[] = $kundeAtt->navn;
                    
                    $search[] = '[[Kontaktperson]]';
                    $replace[] = $kundeAtt->navn;
                    
                    $search[] = '[[CVR]]';
                    $replace[] = $kunde->cvr;
                    $search[] = '[[Adresse]]';
                    $replace[] = $kunde->adresse;
                    
                    
                    $search[] = '[[Zip]]';
                    $replace[] = $kunde->postnummer;
                    
                    $search[] = '[[By]]';
                    $replace[] = $kunde->by;
                    
                    $search[] = '[[Post]]';
                    $replace[] = $kunde->postnummer;
                    
                    $search[] = '[[Dato]]';
                    $replace[] = $new_dated;
                    
                    $search[] = '[[dato]]';
                    $replace[] = $dato;
                    
                    $search[] = '[[KundeNaven]]';
                    $replace[] =  $kunde->navn;
                    
                }
                else
                {
                    
                    $search[] = '[[Virksomhed]]';
                    $replace[] = $fetchCompany->c_name;
                    
                    $search[] = '[[Telefon]]';
                    $replace[] = $fetchCompany->c_phone;
                    
                    
                    $search[] = '[[Email]]';
                    $replace[] = $user["email"];
                    
                    
                    $search[] = '[[Navn]]';
                    $replace[] = $user["metadata"]["first_name"] . ' ' . $user["metadata"]["last_name"];
                    
                    $search[] = '[[Kontaktperson]]';
                    $replace[] = $kundeAtt->navn;
                    
                    $search[] = '[[CVR]]';
                    $replace[] = $fetchCompany->c_cvr;
                    $search[] = '[[Adresse]]';
                    $replace[] = $fetchCompany->c_adress;
                    
                    $search[] = '[[Zip]]';
                    $replace[] = $fetchCompany->c_zip;
                    
                    $search[] = '[[By]]';
                    $replace[] = $fetchCompany->c_city;
                    
                    $search[] = '[[Post]]';
                    $replace[] = $kunde->postnummer;
                    
                    $search[] = '[[Dato]]';
                    $replace[] = $new_dated;
                    
                    $search[] = '[[dato]]';
                    $replace[] = $dato;
                    
                    $search[] = '[[KundeNaven]]';
                    $replace[] =  $kunde->navn;
                    
                }
                $breakdown = str_replace($search,$replace,$skabelon->indhold);
                $breakdown=json_decode($breakdown);

                if($breakdown == null)
                {
                    json_decode( $skabelon->indhold, true, 9);
                    $json_errors = array(
                                            JSON_ERROR_NONE => 'No error has occurred',
                                            JSON_ERROR_DEPTH => 'The maximum stack depth has been exceeded',
                                            JSON_ERROR_CTRL_CHAR => 'Control character error, possibly incorrectly encoded',
                                            JSON_ERROR_SYNTAX => 'Syntax error',
                                        );
                    // $last_error = 'Last error : ', $json_errors[json_last_error()], PHP_EOL, PHP_EOL;
                }*/

                return view('tilbud/tilbudtekstold', [
                                                        'mainheading' => @$mainheading, 
                                                        'fetchCompany' => @$fetchCompany,
                                                        'has_admin' => @$has_admin,
                                                        'menu' => @$menu,
                                                        'id' => @$id,
                                                        //'randomDate' => $randomDate
                                                    ]);
            }
        }
    }
    public function tekstTilbud($id)
    { 
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            if($this->isTilbud($id) && isset($id))
            {
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = array();
                $fetchCompany =DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
                
                // if($fetchCompany->member_ship == 'basis')
                // {
                //     $tilbud_kunde_exist = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                //                             ->where('id', '=', $id)->where('kundeid', '!=', 0)->first(array('id'));
                    
                //     if($tilbud_kunde_exist){
                //         if(is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_kunde_exist->id))){
                //             return Redirect::back()->with('warning', __('member.cannot_edit_subscribe', array('subs_link' => secure_url('member/kunder/subscribe'))));
                //         }
                //     }
                // }

                return view('tilbud/tilbudtekst', [
                                                        'mainheading' => @$mainheading, 
                                                        'fetchCompany' => @$fetchCompany,
                                                        'has_admin' => @$has_admin,
                                                        'menu' => @$menu,
                                                        'id' => @$id,
                                                        //'randomDate' => $randomDate
                                                    ]);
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
            if($this->isTilbud($id) && isset($id))
            {
                $fetchCompany = array();
                $fetchCompany =DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
                $getTilbud = DB::table('tilbud')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                if(count((array)$getTilbud) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                if($fetchCompany->member_ship == 'basis')
                {
                    return Redirect::to('kunder/subscribe?e=1')->with( 'company', $fetchCompany )
															->with( 'user_email', Auth::user()->email )
															->with( 'warning', 'You do not have Subscription to continue for this operation' );
                }
                DB::table('tilbud')->where('id','=',$id)->delete();
                $tilbud_counter = DB::table('tilbud')->where('id','=',$id)->count();
                if(isset($tilbud_counter) && $tilbud_counter <= 0)
                {
                    $tilbud_details_counter = DB::table('tilbud_details')->where('tilbud_id','=',$id)->count();
                    if(isset($tilbud_details_counter) && $tilbud_details_counter > 0)
                    {
                        DB::table('tilbud_details')->where('tilbud_id','=',$id)->delete();
                    }
                }
                return Redirect::to('tilbud')->with('message','Dit tilbud er nu slettet.');
            }
        }
    }
    public function previewTekstTilbud(Request $request, $id)
    {   
                // try
        // {
        $input = array();
        $input = $request->input();
        $sider = [];
    
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
        
   
        
            $files = glob(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/*'));
            if(count($files)>0){
                foreach($files as $file){
                    if(is_file($file))
                        @unlink($file);
                }
            }
            
            if(!is_dir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/')))
            {
                chmod(public_path('previews/'), 0777);
                if(!is_dir(public_path('previews/'.md5($fetchCompany->id))))
                {
                    mkdir(public_path('previews/'.md5($fetchCompany->id)), 0777);
                }
                if(!is_dir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/')))
                {
                    mkdir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'), 0777);
                }

                mkdir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/'), 0777);
            }

            $searchList = array(
                'font-size: xx-small;',
                'font-size: x-small;    ',
                'font-size: small;',
                'font-size: medium;',
                'font-size: large;',
                'font-size: x-large;',
                'font-size: xx-large;',
                'http://app.clecoplan.dk/',
                '../../../../',
                '><!-- pagebreak -->',
            );
            $replaceList = array(
                'font-size: 8px;',
                'font-size: 10px;',
                'font-size: 12px; ',
                'font-size: 14px;',
                'font-size: 16px; ',
                'font-size: 21px; ',
                'font-size: 29px;',
                public_path().'/',
                public_path().'/',
                ' style="height: 1px; page-break-before: always;">'
            );

            $trail="<div id='content'>";

            $user_type=$fetchCompany->member_ship ;
            $info=json_decode($fetchCompany->setting_payment);
            $client='';
            $trial = '';
            $client_main='';
            if($input['tempe_type']=='2'){
                $client .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/watermarkTemplate2.png); background-position: center center; background-repeat: no-repeat;height:90%'>";

                $client_main .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/bag.jpg); background-position:center bottom;background-repeat: no-repeat'>";
            }

            if($user_type=='pro' && $info->prove > ""){
                $trail="<div id='content' style='background-image:url(http://app.test.clebiz.dk/images/watermark1.png); background-position: center center;background-repeat: no-repeat;height:90%'>";
            }
            if($input['tempe_type']=='2'){
                $footer_forside=  '<footer  style=\"position: fixed; left: -5px; bottom: -225px; right: 0px; height: 300px; text-align:right; \">';
            }else{  
                $footer_forside=  '<footer  style=\"position: fixed; left: -64px; bottom: -15px; right: 0px; height: 300px; text-align:center; \">';
            }


            $html["skab_forside"] = array('fil' => 'skab_forside','html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/><style> .pagebreak {page-break-before: always;}</style></head><body>
                  ".$client_main."
                  ".$trail."
                    <div>" . str_replace($searchList,$replaceList,@$input["contentForside"]) . "</div>
                  </div>
                  ".$footer_forside."<span>" . str_replace($searchList,$replaceList,$input["contentCFooter"]??'') . "</span></footer></body></html>");

            $getSkabelon = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');
                                

            $tester = array();
            if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template!=4 && $getSkabelon->custom_template!=5 && $getSkabelon->custom_template!=6 && $getSkabelon->custom_template!=7 && $getSkabelon->custom_template!=8 && $getSkabelon->custom_template!=9 && $getSkabelon->custom_template!=10 )
            {
                if($getSkabelon->custom_template==1)
                {
                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                    if(!empty($input['contentNservice']))
                        $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                    elseif(!empty($input['contentNService']))
                        $tester[] = array('Stor' => "NService",'Fil' => "skab_nservice");
                    $tester[] = array('Stor' => "Bleg",'Fil' => "skab_bleg");
                    if(!empty($input['contentEservice']))
                        $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                    elseif(!empty($input['contentEService']))
                        $tester[] = array('Stor' => "EService",'Fil' => "skab_eservice");
                    $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                    $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                    $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                }
                else
                { 
                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                    $tester[] = array('Stor' => "Aftale",'Fil' => "skab_aftale");
                }  
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==4)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==5)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                // $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                // $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                // $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==6)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==7)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==8)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==9)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10)
            {  
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                // $tester[] = array('Stor' => "Økonomi",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Hotline2",'Fil' => "skab_hotline2");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Servicecenter",'Fil' => "skab_servicecenter");
                $tester[] = array('Stor' => "Hotline",'Fil' => "skab_hotline");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Hotline3",'Fil' => "skab_hotline3");
                // $tester[] = array('Stor' => "Serviceplan, Haveservice",'Fil' => "skab_serviceplan_haveservice");
                $tester[] = array('Stor' => "Serviceplanejendomsservice",'Fil' => "skab_serviceplanejendomsservice");
                $tester[] = array('Stor' => "Serviceplanvintertjeneste",'Fil' => "skab_serviceplanvintertjeneste");
               

                $tester[] = array('Stor' => "Serviceaftalefacility",'Fil' => "skab_serviceaftalefacility");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");     
            }
            else
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");

            }
            if($getSkabelon->custom_template==1) 
            {
                    $page_comt="<style> @page { margin: 120px 0px 64px 64px; position: fixed; right: 0px; } #header { position: fixed; left: 0px; top: -100px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } .pagebreak{page-break-before: always;}</style>";
            }
            elseif($getSkabelon->custom_template==3)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==4)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==5)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==6)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==7 || $getSkabelon->custom_template==8 || $getSkabelon->custom_template==9)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==10)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]]; 
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    { 
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            else
            {
                    $page_comt="<style> @page { margin-top: 180px; margin-bottom: 60px;  } #footer{position: fixed; left: 0px; bottom: -65px; right: 0px; height: 60px; text-align:center;} #header{position: fixed; left: 0px; top: -160px; right: 0px; height: 120px;} .pagebreak{page-break-before: always;}</style>";
            }
 
            foreach($tester as $t)
            {
                $content =  @$input["content".@$t["Stor"]];

               
                $content = str_replace($searchList,$replaceList,$content);

                if($getSkabelon->custom_template==3)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==4)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==5)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==6)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==7 || $getSkabelon->custom_template==8 || $getSkabelon->custom_template==9)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                    ");
                    }
                }
                elseif($getSkabelon->custom_template==10)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                else{
                    $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div>
                    </body></html>");
                }

            }


            file_put_contents(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/gltest.txt'), json_encode($html));


            $tilbud = DB::table('tilbud')
                            ->where('company_id','=',$fetchCompany->id)
                            ->where('id','=',$id)
                            ->first(array('tilbudsdata'));

            $data = json_decode($tilbud->tilbudsdata);
            $getSkabelon = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');

            if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template!=4 && $getSkabelon->custom_template!=5 && $getSkabelon->custom_template!=6  && $getSkabelon->custom_template!=7  && $getSkabelon->custom_template!=8  && $getSkabelon->custom_template!=9 && $getSkabelon->custom_template!=10) 
            {

                if($getSkabelon->custom_template==1) {

                    foreach(explode(",",@$data->dokumenterSorted_cus) as $d)
                    {

                        if(@$d[0] == "s")
                        {

                            if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                            if(substr($d, 5) == 'intro') { $n   = 'Index'; }
                            if(substr($d, 5) == 'tilbud') { $n  = 'Intro'; }
                            if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                            if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
               
                            if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService'  || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                            if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
                  
                            if(substr($d, 5) == 'eservice'  || substr($d, 5) == 'EService'  || substr($d, 5) == 'Eservice') { $n = 'Serviceaftale'; }
                            if(substr($d, 5) == 'kviltest'  || substr($d, 5) == 'Kviltest') { $n = 'Kvalitet'; }
                            if(substr($d, 5) == 'miljo' || substr($d, 5) == 'Miljo') { $n = 'Miljø'; }
                            if(substr($d, 5) == 'personal' || substr($d, 5) == 'Personal') { $n = 'Personale'; }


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
                                if(@$data->priceVindueIndvendige > 0
                                    || @$data->priceVindueUdvendige > 0
                                    || @$data->priceVindueInterne > 0
                                    || @$data->priceVindueAfrensning > 0
                                    || @$data->priceVindueAndet > 0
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

                                if(@$data->priceGulv > 0)
                                {
                                    $sider[] = array(
                                        'id' => 'gulv',
                                        'callid' => 'contentGulv',
                                        'type' => $d[0],
                                        'navn' => 'Gulv'
                                    );
                                    $tjeckSider[] = 'contentGulv';
                                }

                                if(@$data->extraHoved > 0)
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
                        if(@$data->priceVindueIndvendige > 0
                            || @$data->priceVindueUdvendige > 0
                            || @$data->priceVindueInterne > 0
                            || @$data->priceVindueAfrensning > 0
                            || @$data->priceVindueAndet > 0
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

                        if(@$data->priceGulv > 0)
                        {
                            $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                            );
                            $tjeckSider[] = 'contentGulv';

                        }

                        if(@$data->extraHoved > 0)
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

                    foreach(explode(",",@$data->dokumenterSorted) as $d)
                    {

                        if(@$d[0] == "s")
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
                        if(@$data->priceVindueIndvendige > 0
                            || @$data->priceVindueUdvendige > 0
                            || @$data->priceVindueInterne > 0
                            || @$data->priceVindueAfrensning > 0
                            || @$data->priceVindueAndet > 0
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

                        if(@$data->priceGulv > 0)
                        {
                            $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                            );
                            $tjeckSider[] = 'contentGulv';

                        }

                        if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==4) 
            {

                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==5) 
            {

                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        /*if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }*/
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==6) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==7) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==8) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==9) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            // else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10) 
            // { 
            //     $tilbud = DB::table('tilbud')->where('company_id','=',$fetchCompany->id)->where('id','=',$id)->first();

  
            //     $lokalerTotal_db = DB::table('tilbud_details')
            //     ->where('tilbud_temp_id','=', $tilbud->id)
            //     ->orderBy('row_index', 'ASC')
            //     ->orderBy('id', 'ASC')
            //     ->get(); 
            //     $lokalerTotal = $lokalerTotal2 = array();
            //     foreach($lokalerTotal_db as $i=>$l2)
            //     {
            //         $lokalerTotal[$i]["lokalebetegnelse"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse));
            //         $lokalerTotal[$i]["lokalebetegnelse_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse_trans));
            //         $lokalerTotal[$i]["kvm"] = number_format($l2->kvm,2,",",".");
            //         $lokalerTotal[$i]["hverdag"] = $l2->hverdag;
            //         $lokalerTotal[$i]["floortypecode"] = $l2->floortype.'.'.$l2->floorcode;
            //         $lokalerTotal[$i]["bemaerkning"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning));
            //         $lokalerTotal[$i]["bemaerkning_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning_trans));
            //         $lokalerTotal[$i]["sideskift_val"] = $l2->sideskift_val;
            //     }
            //     foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
            //     {
            //     // Check if the document type is 's'
            //                 if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
            //                 {
            //                     $doc_id = substr($d, 5); // Store the document ID for cleaner code
            //                     $n = ''; // Initialize $n

            //                     // --- Document Name Mappings ---
            //                     if($doc_id == 'forside') { $n = 'Forside'; }
            //                     if($doc_id == 'index') { $n = 'Index'; }
            //                     if($doc_id == 'intro') { $n = 'Intro'; }
            //                     if($doc_id == 'profil') { $n = 'Profil'; }
            //                     if($doc_id == 'hotline2') { $n = 'Økonomi'; }
                                
            //                     if($doc_id == 'rengoring') { $n = 'Kundecenter'; }
            //                     if($doc_id == 'servicecenter') { $n = 'Servicecenter'; }
                                
            //                     // --- Document to insert after: Hotline ---
            //                     if($doc_id == 'hotline') { $n = 'Hotline'; }
                    
                                
            //                     if($doc_id == 'hotline3') { $n = 'Serviceplan, Haveservice'; }
            //                     if($doc_id == 'serviceplanejendomsservice') { $n = 'Serviceplan, Ejendomsservice'; }
            //                     if($doc_id == 'serviceplanvintertjeneste') { $n = 'Serviceplan, Vintertjeneste'; }
            //                     if($doc_id == 'serviceaftalefacility') { $n = 'Service Aftale'; }
            //                     if($doc_id == 'kviltest') { $n = 'Kvalitet'; }
            //                     if($doc_id == 'miljo') { $n = 'Miljø'; }
            //                     if($doc_id == 'personal') { $n = 'Personale'; }
                                
            //                     if($doc_id == 'vinduespolering') { $n = 'Vinduespolering'; }
            //                     if($doc_id == 'gulv') { $n = 'Gulv'; }
            //                     if($doc_id == 'hovedrengøring') { $n = 'Hovedrengøring'; }


            //                     // --- 1. Push the current document entry (e.g., Hotline) ---
            //                     $sider[] = array(
            //                         'id' => $doc_id,
            //                         'callid' => 'content'.ucfirst($doc_id),
            //                         'type' => $d[0],
            //                         'navn' => $n
            //                     );

            //                     $tjeckSider[] = 'content'.ucfirst($doc_id);


            //                     // --- 2. CONDITIONALLY Insert 'Serviceplan' right after 'Hotline' ---
            //                     // This checks if the document we just processed was 'hotline'
            //                     // AND checks the condition from your initial request.
            //                     if($doc_id == 'hotline' && is_array($lokalerTotal)  ) 
            //                     {
            //                         $sider[] = array(
            //                             'id' => 'nservice',
            //                             'callid' => 'contentNservice',
            //                             'type' => 's', // Assuming same type 's'
            //                             'navn' => 'Serviceplan'
            //                         );
            //                         $tjeckSider[] = 'contentNservice'; // Using your original check ID
            //                     }
                    
            //                     if(substr($d, 5) == "aftale") //tjek for Vinduer, Hoved, Gulv
            //                     {
            //                         $aftaleSET = 1;
            //                         if($data->priceVindueIndvendige > 0
            //                                 || $data->priceVindueUdvendige > 0
            //                                 || $data->priceVindueInterne > 0
            //                                 || $data->priceVindueAfrensning > 0
            //                                 || $data->priceVindueAndet > 0
            //                         )
            //                         {
            //                             $sider[] = array(
            //                                     'id' => 'vindue',
            //                                     'callid' => 'contentVindue',
            //                                     'type' => $d[0],
            //                                     'navn' => 'Vinduespolering'
            //                             );
            //                             $tjeckSider[] = 'contentVindue';
            //                         }

            //                         if($data->priceGulv > 0)
            //                         {
            //                             $sider[] = array(
            //                                     'id' => 'gulv',
            //                                     'callid' => 'contentGulv',
            //                                     'type' => $d[0],
            //                                     'navn' => 'Gulv'
            //                             );
            //                             $tjeckSider[] = 'contentGulv';
            //                         }

            //                         if(!empty($data->extraHoved))
            //                         {
            //                             $sider[] = array(
            //                                     'id' => 'hoved',
            //                                     'callid' => 'contentHoved',
            //                                     'type' => $d[0],
            //                                     'navn' => 'Hovedrengøring'
            //                             );
            //                             $tjeckSider[] = 'contentHoved';
            //                         }
            //                     }
            //                 }
            //                 else {

            //                     $dok = DB::table('dokumenter')
            //                             ->where('id','=',substr($d, 4))
            //                             ->where('company_id','=',$fetchCompany->id)
            //                             ->first();

            //                     if($dok != null)
            //                     {
            //                         $sider[] = array(
            //                                 'id' => substr($d, 4),
            //                                 'callid' => $dok->titel, //NaVN
            //                                 'type' => $d[0],
            //                                 'ref' => $dok->filnavn, //Pdf
            //                                 'navn' => $dok->titel
            //                         );
            //                     }

            //                 }
            //     }

            //     if(!isset($aftaleSET))
            //     {
            //         if(@$data->priceVindueIndvendige > 0
            //             || @$data->priceVindueUdvendige > 0
            //             || @$data->priceVindueInterne > 0
            //             || @$data->priceVindueAfrensning > 0
            //             || @$data->priceVindueAndet > 0
            //         )
            //         {
            //             $sider[] = array(
            //                 'id' => 'vindue',
            //                 'callid' => 'contentVindue',
            //                 'type' => 's',
            //                 'navn' => 'Vinduespolering'
            //             );
            //             $tjeckSider[] = 'contentVindue';
            //         }

            //         if(@$data->priceGulv > 0)
            //         {
            //             $sider[] = array(
            //                 'id' => 'gulv',
            //                 'callid' => 'contentGulv',
            //                 'type' => 's',
            //                 'navn' => 'Gulv'
            //             );
            //             $tjeckSider[] = 'contentGulv';

            //         }

            //         if(@$data->extraHoved > 0)
            //         {
            //             $sider[] = array(
            //                 'id' => 'hoved',
            //                 'callid' => 'contentHoved',
            //                 'type' =>'s',
            //                 'navn' => 'Hovedrengøring'
            //             );
            //             $tjeckSider[] = 'contentHoved';
            //         }
            //     }
        
            // }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10) 
            { 
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        
                        if(substr($d, 5) == 'servicecenter') { $n = 'Servicecenter'; }
                        if(substr($d, 5) == 'hotline') { $n = 'Hotline'; }
                 
                         if(substr($d, 5) == 'hotline3') { $n = 'Serviceplan, Haveservice'; }
                        if(substr($d, 5) == 'serviceplanejendomsservice') { $n = 'Serviceplan, Ejendomsservice'; }
                        if(substr($d, 5) == 'serviceplanvintertjeneste') { $n = 'Serviceplan, Vintertjeneste'; }
                        if(substr($d, 5) == 'serviceaftalefacility') { $n = 'Service Aftale'; }
                         if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

                        $sider[] = array(
                            'id' => substr($d, 5),
                            'callid' => 'content'.ucfirst(substr($d, 5)),
                            'type' => $d[0],
                            'navn' => $n
                        );
                        $tjeckSider[] = 'content'.ucfirst(substr($d, 5));
                        if (substr($d, 5) == 'hotline') {

 
                            $sider[] = [
                                'id' => 'nservice',
                                'callid' => 'contentNservice',
                                'type' => 's',
                                'navn' => 'Serviceplan' 
                            ];

                            
                                $tjeckSider[] = 'contentNservice';
                            
                        }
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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            $filesToMerge = array();
 
            foreach($sider as $s)
            { 
                if($s["type"] == "s")
                {
                    $filesToMerge[] = public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/skab_'.strtolower($s["id"]).'.pdf');
                    
                }
                else
                {
                    if(is_file(public_path('previews/'.md5($fetchCompany->id).'/'.$s["ref"])))
                    {
                        $filesToMerge[] = public_path('previews/'.md5($fetchCompany->id).'/'.$s["ref"]);
                    }

                }
            }  
            $userid = Auth::user()->get('id');
            
            file_put_contents(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/filer.txt'), json_encode($filesToMerge));

            set_time_limit(0);
            ini_set('memory_limit', '512M');
            
            $input["X"] = md5($fetchCompany->id);
            $input["I"] = $id;
 
            $file = public_path('previews/'.$input["X"].'/tilbud/'.$input["I"].'/gltest.txt');

            if(is_file($file))
            {
                $content = file_get_contents($file);
                $decode = json_decode($content);
                // foreach($decode as $index=>$d)
                // {
                $d = new stdClass; 
                $selected_tab = 'skab_'.$input["selected_tab"];      
                $d = $decode->$selected_tab;      
                    if(!empty($d->html)) 
                    {
                        // if ($d->fil == 'skab_'.$input["selected_tab"]) 
                        // {
                            $html = '';
                            $html = str_replace('\"', '"', $d->html);

                            $html = str_replace('https://','http://',$html);
                            $html = str_replace('app.test.clebiz.dk','app.clebiz.dk',$html);

                            $html = str_replace('test.clebiz.dk/app/public','app.clebiz.dk',$html);

                            $pdf = PDF::loadHtml($html)->setOptions(['isRemoteEnabled'=> true,'fontHeightRatio'=> 1.0])->setpaper('A4', 'portrait');
                            file_put_contents(public_path("previews/" . $input["X"] . '/tilbud/' . $input["I"] . '/' . $d->fil . '.pdf'), $pdf->output());
                            // break;
                            // echo $input["selected_tab"]." === ".$d->fil."<br>";
                             // code...
                        // }
                    }
                // }
                // $pdf = PDF::loadHtml($html)->setOptions(['isRemoteEnabled'=> true,'fontHeightRatio'=> 1.0])->setpaper('A4', 'portrait');
                return response()->file(public_path("previews/" . $input["X"] . '/tilbud/' . $input["I"] . '/skab_'.$input["selected_tab"].'.pdf'));
            }
            else 
            {
                return Redirect::to('tilbud/tekstnew/'.$id.'/e')->with('warning','error');
            }
    }
    public function previewTekstTilbudforEdit(Request $request,$id,$type,$foredit_id=0)
    {  
                // try
        // {
        // die($type.' ============= Type');
        $input = array();
        $input = $request->input();
        $sider = [];
    
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
        
   
        
            $files = glob(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/*'));
            if(count($files)>0){
                foreach($files as $file){
                    if(is_file($file))
                        @unlink($file);
                }
            }
            
            if(!is_dir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/')))
            {
                chmod(public_path('previews/'), 0777);
                if(!is_dir(public_path('previews/'.md5($fetchCompany->id))))
                {
                    mkdir(public_path('previews/'.md5($fetchCompany->id)), 0777);
                }
                if(!is_dir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/')))
                {
                    mkdir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'), 0777);
                }

                mkdir(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/'), 0777);
            }

            $searchList = array(
                'font-size: xx-small;',
                'font-size: x-small;    ',
                'font-size: small;',
                'font-size: medium;',
                'font-size: large;',
                'font-size: x-large;',
                'font-size: xx-large;',
                'http://app.clecoplan.dk/',
                '../../../../',
                '><!-- pagebreak -->',
            );
            $replaceList = array(
                'font-size: 8px;',
                'font-size: 10px;',
                'font-size: 12px; ',
                'font-size: 14px;',
                'font-size: 16px; ',
                'font-size: 21px; ',
                'font-size: 29px;',
                public_path().'/',
                public_path().'/',
                ' style="height: 1px; page-break-before: always;">'
            );

            $trail="<div id='content'>";

            $user_type=$fetchCompany->member_ship ;
            $info=json_decode($fetchCompany->setting_payment);
            $client='';
            $trial = '';
            $client_main='';
            if($input['tempe_type']=='2'){
                $client .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/watermarkTemplate2.png); background-position: center center; background-repeat: no-repeat;height:90%'>";

                $client_main .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/bag.jpg); background-position:center bottom;background-repeat: no-repeat'>";
            }

            if($user_type=='pro' && $info->prove > ""){
                $trail="<div id='content' style='background-image:url(http://app.test.clebiz.dk/images/watermark1.png); background-position: center center;background-repeat: no-repeat;height:90%'>";
            }
            if($input['tempe_type']=='2'){
                $footer_forside=  '<footer  style=\"position: fixed; left: -5px; bottom: -225px; right: 0px; height: 300px; text-align:right; \">';
            }else{
                $footer_forside=  '<footer  style=\"position: fixed; left: -64px; bottom: -15px; right: 0px; height: 300px; text-align:center; \">';
            }


            $html["skab_forside"] = array('fil' => 'skab_forside','html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/><style> .pagebreak {page-break-before: always;}</style></head><body>
                  ".$client_main."
                  ".$trail."
                    <div>" . str_replace($searchList,$replaceList,@$input["contentForside"]) . "</div>
                  </div>
                  ".$footer_forside."<span>" . str_replace($searchList,$replaceList,$input["contentCFooter"]) . "</span></footer></body></html>");
            if(isset($type) && $type == 'C')
            {
                $getSkabelon = DB::table('skabeloner_temp')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');
            }
            elseif(isset($type) && $type == 'E')
            {
                $getSkabelon = DB::table('skabeloner_foredit')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('foredit_id','=', @$foredit_id)
                                ->orderby('id','DESC')
                                ->first('custom_template');
            }
            else
            {
                $getSkabelon = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');
            }
            

            $tester = array();
            if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template!=4 && $getSkabelon->custom_template!=5 && $getSkabelon->custom_template!=6 && $getSkabelon->custom_template!=7 && $getSkabelon->custom_template!=8 && $getSkabelon->custom_template!=9 && $getSkabelon->custom_template!=10)
            {
                if($getSkabelon->custom_template==1)
                {
                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                    if(!empty($input['contentNservice']))
                        $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                    elseif(!empty($input['contentNService']))
                        $tester[] = array('Stor' => "NService",'Fil' => "skab_nservice");
                    $tester[] = array('Stor' => "Bleg",'Fil' => "skab_bleg");
                    if(!empty($input['contentEservice']))
                        $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                    elseif(!empty($input['contentEService']))
                        $tester[] = array('Stor' => "EService",'Fil' => "skab_eservice");
                    $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                    $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                    $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                }
                else
                {
                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                    $tester[] = array('Stor' => "Aftale",'Fil' => "skab_aftale");
                }
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==4)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==5)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                // $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                // $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                // $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==6)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==7)
            {   
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==8)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==9)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Hotline2",'Fil' => "skab_hotline2");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Servicecenter",'Fil' => "skab_servicecenter");
                $tester[] = array('Stor' => "Hotline",'Fil' => "skab_hotline");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");

                $tester[] = array('Stor' => "Hotline3",'Fil' => "skab_hotline3");
                // $tester[] = array('Stor' => "Serviceplan, Haveservice",'Fil' => "skab_serviceplan_haveservice");
                $tester[] = array('Stor' => "Serviceplanejendomsservice",'Fil' => "skab_serviceplanejendomsservice");
                $tester[] = array('Stor' => "Serviceplanvintertjeneste",'Fil' => "skab_serviceplanvintertjeneste");
                 

                $tester[] = array('Stor' => "Serviceaftalefacility",'Fil' => "skab_serviceaftalefacility");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");

            }
            if($getSkabelon->custom_template==1) 
            {
                    $page_comt="<style> @page { margin: 120px 0px 64px 64px; position: fixed; right: 0px; } #header { position: fixed; left: 0px; top: -100px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } .pagebreak{page-break-before: always;}</style>";
            }
            elseif($getSkabelon->custom_template==3)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==4)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==5)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==6)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==7 || $getSkabelon->custom_template==8 || $getSkabelon->custom_template==9)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]]; 
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==10)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            else
            {
                    $page_comt="<style> @page { margin-top: 180px; margin-bottom: 60px;  } #footer{position: fixed; left: 0px; bottom: -65px; right: 0px; height: 60px; text-align:center;} #header{position: fixed; left: 0px; top: -160px; right: 0px; height: 120px;} .pagebreak{page-break-before: always;}</style>";
            }

            foreach($tester as $t)
            {
                $content =  @$input["content".@$t["Stor"]];

               
                $content = str_replace($searchList,$replaceList,$content);

                if($getSkabelon->custom_template==3)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==4)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==5)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==6)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==7 || $getSkabelon->custom_template==8 || $getSkabelon->custom_template==9)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {

 
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                    ");
                    }
                }
                elseif($getSkabelon->custom_template==10)
                { 
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                else{
                    $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div>
                    </body></html>");
                }

            }


            file_put_contents(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/gltest.txt'), json_encode($html));


            // $tilbud = DB::table('tilbud')
            //                 ->where('company_id','=',$fetchCompany->id)
            //                 ->where('id','=',$id)
            //                 ->first(array('tilbudsdata'));

           

            // $data = json_decode($tilbud->tilbudsdata);
            
            if(isset($type) && $type == 'C')
            {
                $tilbud = DB::table('tilbud_temp')
                            ->where('company_id','=',$fetchCompany->id)
                            ->where('id','=',$id)
                            ->first(array('tilbudsdata'));
                $data = json_decode($tilbud->tilbudsdata);
                $getSkabelon = DB::table('skabeloner_temp')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');
            }
            elseif(isset($type) && $type == 'E')
            {
                $tilbud = DB::table('tilbud_foredit')
                            ->where('company_id','=',$fetchCompany->id)
                            ->where('foredit_id','=', @$foredit_id)
                            ->where('id','=',$id)
                            ->first(array('tilbudsdata'));
                $data = json_decode($tilbud->tilbudsdata);
                $getSkabelon = DB::table('skabeloner_foredit')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('foredit_id','=', @$foredit_id)
                                ->orderby('id','DESC')
                                ->first('custom_template');
            }
            else
            {
                $tilbud = DB::table('tilbud')
                            ->where('company_id','=',$fetchCompany->id)
                            ->where('id','=',$id)
                            ->first(array('tilbudsdata'));
                $data = json_decode($tilbud->tilbudsdata); 
                $getSkabelon = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');

            }

            if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template!=4 && $getSkabelon->custom_template!=5 && $getSkabelon->custom_template!=6 && $getSkabelon->custom_template!=7 && $getSkabelon->custom_template!=8 && $getSkabelon->custom_template!=9 && $getSkabelon->custom_template!=10) 
            {

                if($getSkabelon->custom_template==1) {

                    foreach(explode(",",@$data->dokumenterSorted_cus) as $d)
                    {

                        if(@$d[0] == "s")
                        {

                            if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                            if(substr($d, 5) == 'intro') { $n   = 'Index'; }
                            if(substr($d, 5) == 'tilbud') { $n  = 'Intro'; }
                            if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                            if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
               
                            if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService'  || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                            if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
                  
                            if(substr($d, 5) == 'eservice'  || substr($d, 5) == 'EService'  || substr($d, 5) == 'Eservice') { $n = 'Serviceaftale'; }
                            if(substr($d, 5) == 'kviltest'  || substr($d, 5) == 'Kviltest') { $n = 'Kvalitet'; }
                            if(substr($d, 5) == 'miljo' || substr($d, 5) == 'Miljo') { $n = 'Miljø'; }
                            if(substr($d, 5) == 'personal' || substr($d, 5) == 'Personal') { $n = 'Personale'; }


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
                                if(@$data->priceVindueIndvendige > 0
                                    || @$data->priceVindueUdvendige > 0
                                    || @$data->priceVindueInterne > 0
                                    || @$data->priceVindueAfrensning > 0
                                    || @$data->priceVindueAndet > 0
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

                                if(@$data->priceGulv > 0)
                                {
                                    $sider[] = array(
                                        'id' => 'gulv',
                                        'callid' => 'contentGulv',
                                        'type' => $d[0],
                                        'navn' => 'Gulv'
                                    );
                                    $tjeckSider[] = 'contentGulv';
                                }

                                if(@$data->extraHoved > 0)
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
                        if(@$data->priceVindueIndvendige > 0
                            || @$data->priceVindueUdvendige > 0
                            || @$data->priceVindueInterne > 0
                            || @$data->priceVindueAfrensning > 0
                            || @$data->priceVindueAndet > 0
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

                        if(@$data->priceGulv > 0)
                        {
                            $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                            );
                            $tjeckSider[] = 'contentGulv';

                        }

                        if(@$data->extraHoved > 0)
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

                    foreach(explode(",",@$data->dokumenterSorted) as $d)
                    {

                        if(@$d[0] == "s")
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
                        if(@$data->priceVindueIndvendige > 0
                            || @$data->priceVindueUdvendige > 0
                            || @$data->priceVindueInterne > 0
                            || @$data->priceVindueAfrensning > 0
                            || @$data->priceVindueAndet > 0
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

                        if(@$data->priceGulv > 0)
                        {
                            $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                            );
                            $tjeckSider[] = 'contentGulv';

                        }

                        if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==4) 
            {

                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==5) 
            {

                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        /*if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }*/
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==6) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==7) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==8) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==9) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10) 
            { 
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        
                        if(substr($d, 5) == 'servicecenter') { $n = 'Servicecenter'; }
                        if(substr($d, 5) == 'hotline') { $n = 'Hotline'; }
                 
                         if(substr($d, 5) == 'hotline3') { $n = 'Serviceplan, Haveservice'; }
                        if(substr($d, 5) == 'serviceplanejendomsservice') { $n = 'Serviceplan, Ejendomsservice'; }
                        if(substr($d, 5) == 'serviceplanvintertjeneste') { $n = 'Serviceplan, Vintertjeneste'; }
                        if(substr($d, 5) == 'serviceaftalefacility') { $n = 'Service Aftale'; }
                         if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

                        $sider[] = array(
                            'id' => substr($d, 5),
                            'callid' => 'content'.ucfirst(substr($d, 5)),
                            'type' => $d[0],
                            'navn' => $n
                        );
                        $tjeckSider[] = 'content'.ucfirst(substr($d, 5));
                        if (substr($d, 5) == 'hotline') {

 
                            $sider[] = [
                                'id' => 'nservice',
                                'callid' => 'contentNservice',
                                'type' => 's',
                                'navn' => 'Serviceplan' 
                            ];

                            
                                $tjeckSider[] = 'contentNservice';
                            
                        }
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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            $filesToMerge = array();

            foreach($sider as $s)
            {
                if($s["type"] == "s")
                {
                    $filesToMerge[] = public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/skab_'.strtolower($s["id"]).'.pdf');
                }
                else
                {
                    if(is_file(public_path('previews/'.md5($fetchCompany->id).'/'.$s["ref"])))
                    {
                        $filesToMerge[] = public_path('previews/'.md5($fetchCompany->id).'/'.$s["ref"]);
                    }

                }
            }
            $userid = Auth::user()->get('id');
            
            file_put_contents(public_path('previews/'.md5($fetchCompany->id).'/tilbud/'.$id.'/filer.txt'), json_encode($filesToMerge));

            set_time_limit(0);
            ini_set('memory_limit', '512M');
            
            $input["X"] = md5($fetchCompany->id);
            $input["I"] = $id;

            $file = public_path('previews/'.$input["X"].'/tilbud/'.$input["I"].'/gltest.txt');

            if(is_file($file))
            {
                $content = file_get_contents($file);
                $decode = json_decode($content);
                // foreach($decode as $index=>$d)
                // {
                $d = new stdClass;
                $selected_tab = 'skab_'.$input["selected_tab"];
                $d = $decode->$selected_tab;
                    if(!empty($d->html)) 
                    {
                        // if ($d->fil == 'skab_'.$input["selected_tab"]) 
                        // {
                            $html = '';
                            $html = str_replace('\"', '"', $d->html);

                            $html = str_replace('https://','http://',$html);
                            $html = str_replace('app.test.clebiz.dk','app.clebiz.dk',$html);

                            $html = str_replace('test.clebiz.dk/app/public','app.clebiz.dk',$html);

                            $pdf = PDF::loadHtml($html)->setOptions(['isRemoteEnabled'=> true,'fontHeightRatio'=> 1.0])->setpaper('A4', 'portrait');
                            file_put_contents(public_path("previews/" . $input["X"] . '/tilbud/' . $input["I"] . '/' . $d->fil . '.pdf'), $pdf->output());
                            // break;
                            // echo $input["selected_tab"]." === ".$d->fil."<br>";
                             // code...
                        // }
                    }
                // }
                // $pdf = PDF::loadHtml($html)->setOptions(['isRemoteEnabled'=> true,'fontHeightRatio'=> 1.0])->setpaper('A4', 'portrait');
                return response()->file(public_path("previews/" . $input["X"] . '/tilbud/' . $input["I"] . '/skab_'.$input["selected_tab"].'.pdf'));
            }
            else 
            {
                return Redirect::to('tilbud/tekstnew/'.$id.'/e')->with('warning','error');
            }
    }
    public function saveTekstTilbud(Request $request, $id)
    {
        // try
        // {
        $input = array();
        $input = $request->input();
        $sider = [];
    
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
        
   
        
            $files = glob(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/*'));
            if(count($files)>0){
                foreach($files as $file){
                    if(is_file($file))
                        @unlink($file);
                }
            }

            if(!isset($input['ch_nsave']))
            {
                DB::table('skabeloner')
                    ->where('company_id','=',$fetchCompany->id)
                    ->where('titel','=',$id)
                    ->update(array(
                                    'indhold' => json_encode(str_replace("\\\"", "\"", $input))
                            ));
            }
            
            if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/')))
            {
                chmod(public_path('dokumenters/'), 0777);
                if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id))))
                {
                    mkdir(public_path('dokumenters/'.md5($fetchCompany->id)), 0777);
                }
                if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/')))
                {
                    mkdir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'), 0777);
                }

                mkdir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/'), 0777);
            }

            $searchList = array(
                'font-size: xx-small;',
                'font-size: x-small;    ',
                'font-size: small;',
                'font-size: medium;',
                'font-size: large;',
                'font-size: x-large;',
                'font-size: xx-large;',
                'http://app.clecoplan.dk/',
                '../../../../',
                '><!-- pagebreak -->',
            );
            $replaceList = array(
                'font-size: 8px;',
                'font-size: 10px;',
                'font-size: 12px; ',
                'font-size: 14px;',
                'font-size: 16px; ',
                'font-size: 21px; ',
                'font-size: 29px;',
                public_path().'/',
                public_path().'/',
                ' style="height: 1px; page-break-before: always;">'
            );

            $trail="<div id='content'>";

            $user_type=$fetchCompany->member_ship ;
            $info=json_decode($fetchCompany->setting_payment);
            $client='';
            $trial = '';
            $client_main='';
            if($input['tempe_type']=='2'){
                $client .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/watermarkTemplate2.png); background-position: center center; background-repeat: no-repeat;height:90%'>";

                $client_main .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/bag.jpg); background-position:center bottom;background-repeat: no-repeat'>";
            }

            if($user_type=='pro' && $info->prove > ""){
                $trail="<div id='content' style='background-image:url(http://app.test.clebiz.dk/images/watermark1.png); background-position: center center;background-repeat: no-repeat;height:90%'>";
            }
            if($input['tempe_type']=='2'){
                $footer_forside=  '<footer  style=\"position: fixed; left: -5px; bottom: -225px; right: 0px; height: 300px; text-align:right; \">';
            }else{
                $footer_forside=  '<footer  style=\"position: fixed; left: -64px; bottom: -15px; right: 0px; height: 300px; text-align:center; \">';
            }


            $html["skab_forside"] = array('fil' => 'skab_forside','html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/><style> .pagebreak {page-break-before: always;}</style></head><body>
                  ".$client_main."
                  ".$trail."
                    <div>" . str_replace($searchList,$replaceList,@$input["contentForside"]) . "</div>
                  </div>
                  ".$footer_forside."<span>" . str_replace($searchList,$replaceList,$input["contentCFooter"]??'') . "</span></footer></body></html>");

            $getSkabelon = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');
 
            $tester = array();
            if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template!=4 && $getSkabelon->custom_template!=5 && $getSkabelon->custom_template!=6 && $getSkabelon->custom_template!=7 && $getSkabelon->custom_template!=8 && $getSkabelon->custom_template!=9  && $getSkabelon->custom_template!=10 )
            {
                if($getSkabelon->custom_template==1)
                {
                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                    if(!empty($input['contentNservice']))
                        $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                    elseif(!empty($input['contentNService']))
                        $tester[] = array('Stor' => "NService",'Fil' => "skab_nservice");
                    $tester[] = array('Stor' => "Bleg",'Fil' => "skab_bleg");
                    if(!empty($input['contentEservice']))
                        $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                    elseif(!empty($input['contentEService']))
                        $tester[] = array('Stor' => "EService",'Fil' => "skab_eservice");
                    $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                    $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                    $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                }
                else
                {
                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                    $tester[] = array('Stor' => "Aftale",'Fil' => "skab_aftale");
                }
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==4)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==5)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                // $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                // $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                // $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==6)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==7)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==8)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==9)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                
            }
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10)
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Hotline2",'Fil' => "skab_hotline2");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Servicecenter",'Fil' => "skab_servicecenter");
                $tester[] = array('Stor' => "Hotline",'Fil' => "skab_hotline");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");

                $tester[] = array('Stor' => "Hotline3",'Fil' => "skab_hotline3");
                
                // $tester[] = array('Stor' => "Serviceplan, Haveservice",'Fil' => "skab_serviceplan_haveservice");
                $tester[] = array('Stor' => "Serviceplanejendomsservice",'Fil' => "skab_serviceplanejendomsservice");
                $tester[] = array('Stor' => "Serviceplanvintertjeneste",'Fil' => "skab_serviceplanvintertjeneste");
              

                $tester[] = array('Stor' => "Serviceaftalefacility",'Fil' => "skab_serviceaftalefacility");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");   
            }
            else
            {
                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");

            }
            if($getSkabelon->custom_template==1) 
            {
                    $page_comt="<style> @page { margin: 120px 0px 64px 64px; position: fixed; right: 0px; } #header { position: fixed; left: 0px; top: -100px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } .pagebreak{page-break-before: always;}</style>";
            }
            elseif($getSkabelon->custom_template==3)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==4)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==5)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==6)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==7)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==8)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==9)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }
            elseif($getSkabelon->custom_template==10)
            {
                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];
                    if($t["Stor"]=='Forside')
                    {
                        $page_comt1="<style>
                         @page { margin: 0; position: fixed; right: 0px; }
                         @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                         @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                       .pagebreak{page-break-before: always;}
                       </style>";
                    }
                    else
                    {
                        $page_comt="<style> 
                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                        .pagebreak {page-break-before: always;}
                        </style>";
                    }
                }

            }

            else
            {
                    $page_comt="<style> @page { margin-top: 180px; margin-bottom: 60px;  } #footer{position: fixed; left: 0px; bottom: -65px; right: 0px; height: 60px; text-align:center;} #header{position: fixed; left: 0px; top: -160px; right: 0px; height: 120px;} .pagebreak{page-break-before: always;}</style>";
            }

            foreach($tester as $t)
            {
                $content =  @$input["content".@$t["Stor"]];

               
                $content = str_replace($searchList,$replaceList,$content);

                if($getSkabelon->custom_template==3)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==4)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==5)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==6)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                elseif($getSkabelon->custom_template==7)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                    ");
                    }
                }
                elseif($getSkabelon->custom_template==8)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                    ");
                    }
                }
                elseif($getSkabelon->custom_template==9)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                    ");
                    }
                }
                elseif($getSkabelon->custom_template==10)
                {
                    if($t["Stor"]=='Forside')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else if($t["Stor"]=='Index')
                    {
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                        ".$client."
                        ".$trail."
                        <div>" . $content. "</div>
                        </div>
                        </body></html>");
                    }
                    else
                    {


                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div></body></html>
                ");
                    }
                }
                else{
                    $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                      <div id=\"header\">
                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                      </div>
                      <div id=\"footer\">
                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                      </div>
                         ".$client."
                          ".$trail."
                        <div>" . $content. "</div>
                      </div>
                    </body></html>");
                }

            }


            file_put_contents(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/gltest.txt'), json_encode($html));


            $tilbud = DB::table('tilbud')
                            ->where('company_id','=',$fetchCompany->id)
                            ->where('id','=',$id)
                            ->first(array('tilbudsdata'));

            $data = json_decode($tilbud->tilbudsdata);
            $getSkabelon = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');

            if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template!=4 && $getSkabelon->custom_template!=5 && $getSkabelon->custom_template!=6 && $getSkabelon->custom_template!=7 && $getSkabelon->custom_template!=8 && $getSkabelon->custom_template!=9 && $getSkabelon->custom_template!=10) 
            {

                if($getSkabelon->custom_template==1) {

                    foreach(explode(",",@$data->dokumenterSorted_cus) as $d)
                    {

                        if(@$d[0] == "s")
                        {

                            if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                            if(substr($d, 5) == 'intro') { $n   = 'Index'; }
                            if(substr($d, 5) == 'tilbud') { $n  = 'Intro'; }
                            if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                            if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
               
                            if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService'  || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                            if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
                  
                            if(substr($d, 5) == 'eservice'  || substr($d, 5) == 'EService'  || substr($d, 5) == 'Eservice') { $n = 'Serviceaftale'; }
                            if(substr($d, 5) == 'kviltest'  || substr($d, 5) == 'Kviltest') { $n = 'Kvalitet'; }
                            if(substr($d, 5) == 'miljo' || substr($d, 5) == 'Miljo') { $n = 'Miljø'; }
                            if(substr($d, 5) == 'personal' || substr($d, 5) == 'Personal') { $n = 'Personale'; }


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
                                if(@$data->priceVindueIndvendige > 0
                                    || @$data->priceVindueUdvendige > 0
                                    || @$data->priceVindueInterne > 0
                                    || @$data->priceVindueAfrensning > 0
                                    || @$data->priceVindueAndet > 0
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

                                if(@$data->priceGulv > 0)
                                {
                                    $sider[] = array(
                                        'id' => 'gulv',
                                        'callid' => 'contentGulv',
                                        'type' => $d[0],
                                        'navn' => 'Gulv'
                                    );
                                    $tjeckSider[] = 'contentGulv';
                                }

                                if(@$data->extraHoved > 0)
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
                        if(@$data->priceVindueIndvendige > 0
                            || @$data->priceVindueUdvendige > 0
                            || @$data->priceVindueInterne > 0
                            || @$data->priceVindueAfrensning > 0
                            || @$data->priceVindueAndet > 0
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

                        if(@$data->priceGulv > 0)
                        {
                            $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                            );
                            $tjeckSider[] = 'contentGulv';

                        }

                        if(@$data->extraHoved > 0)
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

                    foreach(explode(",",@$data->dokumenterSorted) as $d)
                    {

                        if(@$d[0] == "s")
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
                        if(@$data->priceVindueIndvendige > 0
                            || @$data->priceVindueUdvendige > 0
                            || @$data->priceVindueInterne > 0
                            || @$data->priceVindueAfrensning > 0
                            || @$data->priceVindueAndet > 0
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

                        if(@$data->priceGulv > 0)
                        {
                            $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                            );
                            $tjeckSider[] = 'contentGulv';

                        }

                        if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==4) 
            {

                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==5) 
            {

                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        /*if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }*/
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==6) 
            {
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profil'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Serviceplan'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==7) 
            {  
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'vindue') { $n = 'Vinduespolering'; }
                         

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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==8) 
            {  
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==9) 
            {  
                 foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'gulv') { $n = 'Gulv'; }
                         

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
            else if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10) 
            { 
                $tilbud = DB::table('tilbud')->where('company_id','=',$fetchCompany->id)->where('id','=',$id)->first();

 
                $lokalerTotal_db = DB::table('tilbud_details')
                ->where('tilbud_id','=', $tilbud->id)
                ->orderBy('row_index', 'ASC')
                ->orderBy('id', 'ASC')
                ->get();  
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
                                if($doc_id == 'personal') { $n = 'Ydelser'; }
                               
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

                if(!isset($aftaleSET))
                {
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if(@$d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                 
                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                    if(@$data->priceVindueIndvendige > 0
                        || @$data->priceVindueUdvendige > 0
                        || @$data->priceVindueInterne > 0
                        || @$data->priceVindueAfrensning > 0
                        || @$data->priceVindueAndet > 0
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

                    if(@$data->priceGulv > 0)
                    {
                        $sider[] = array(
                            'id' => 'gulv',
                            'callid' => 'contentGulv',
                            'type' => 's',
                            'navn' => 'Gulv'
                        );
                        $tjeckSider[] = 'contentGulv';

                    }

                    if(@$data->extraHoved > 0)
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
            $filesToMerge = array();

            foreach($sider as $s)
            {
                if($s["type"] == "s")
                {
                    if($getSkabelon->custom_template!=3 && $getSkabelon->custom_template==10) {
                        if (
                            strtolower($s['id']) === 'nservice' &&
                            (
                                !is_array($lokalerTotal) ||
                                count($lokalerTotal) <= 1 ||
                                empty(trim($s['navn']))
                            )
                        ) {
                            continue;
                        } 
                    }
                    $filesToMerge[] = public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/skab_'.strtolower($s["id"]).'.pdf');
                }
                else
                {
                    if(is_file(public_path('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"])))
                    {
                        $filesToMerge[] = public_path('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"]);
                    }

                }
            } 
            $userid = Auth::user()->get('id');
            
            file_put_contents(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/filer.txt'), json_encode($filesToMerge));
            
            if(isset($input['ptype']) && $input['ptype'] == 'C')
            {
                // https://localhost/clebiz/public/tilbud/tekstpopup/4370/E
                // tekstTilbudpopup
            ?>
                <script>
                    window.parent.location.href = "<?php echo secure_url('/tilbud/retnew/'.$id); ?>"; 
                </script>
            <?php
                // return Redirect::to('tilbud/tekstpopup/'.$id.'/E');
            }
            else if(isset($input['ptype']) && $input['ptype'] == 'E')
            {
                // https://localhost/clebiz/public/tilbud/tekstpopup/4370/E
                // tekstTilbudpopup
                return Redirect::to('tilbud/tekstpopup/'.$id.'/E');
            }
            else
            {
   
                return Redirect::to('tilbud')->with('iframe',secure_url('/generate-pdf?X='.md5($fetchCompany->id).'&I='.$id))->with('message','Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.');
            }
    }

    public function saveTekstTilbudPopup(Request $request, $id)
    {     
            try
            {  
                        $input = array();
                        $input = $request->input();

                       
                        if (isset($input['offer_name']) && Str::contains($input['offer_name'], 'tilbud/vinduespolering')) {
                            $input['offer_name'] = 'vindues';
                        }
                        else if (isset($input['offer_name']) && Str::contains($input['offer_name'], 'tilbud/hovedrengoring')) {
                            $input['offer_name'] = 'hoved';
                        }
                        else if (isset($input['offer_name']) && Str::contains($input['offer_name'], 'tilbud/gulv')) {
                            $input['offer_name'] = 'gulv';
                        }else{
                            $input['offer_name'] = 'NULL';
                        }
                      
                        $sider = [];
                        // Start Saving
                        $fetchCompany = array();
                        $fetchCompany =DB::table('companies')
                                            ->join('users_companies','users_companies.company_id','=','companies.id')
                                            ->where('users_companies.user_id','=',Auth::user()->id)
                                            ->first(array('companies.id',
                                                        'companies.c_name',
                                                        'companies.c_cvr',
                                                        'companies.c_email',
                                                        'companies.c_phone',
                                                        'companies.member_ship',
                                                        'companies.c_city',
                                                        'companies.c_zip',
                                                        'companies.c_adress',
                                                        'companies.tilbud_number',
                                                        'companies.setting_lokaletypes_programcode',
                                                        'companies.setting_payment',
                                                        'companies.c_modul_basisydelse'));


                        DB::table('companies')
                            ->where('id','=',$fetchCompany->id)
                            ->update(array('tilbud_number' => $fetchCompany->tilbud_number+1));
                        
                        
                        $tilbud_temp = DB::table('tilbud_temp')
                                            ->where('id','=',$id)
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->first();
 
                        $drag_value = self::getTemplateType($tilbud_temp->skabelon);
                        $drag_value['type'];
                        $old_name = $drag_value['val']; 
                        $new_name = $tilbud_temp->dokumenterSorted_cus_smp_new;
                        $oldArray = explode(',', $old_name);
                        $newArray = explode(',', $new_name);

                        // Get values that are in old but not in new
                        $removedValues = array_diff($oldArray, $newArray);
                        $removedString = implode(', ', $removedValues);
                      
  
 

                        if(!empty($tilbud_temp->kundeNewOrOld) && $tilbud_temp->kundeNewOrOld == 'kundeNew')
                        {
                            $tilbud_temp_arr_data =DB::table('tilbud_temp')
                                                ->where('tilbud_temp.id','=',@$id)
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                            $kunder_temp = DB::table('kunder_temp')
                                                ->where('id','=',@$tilbud_temp_arr_data->kundeid)
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                            // die('gdfgdfgdfgdfgdfgdfgdfg');

                            if(auth()->user()->role === 'salg'){
                                        $kunder_user_role = 'salg';
                                $user_idFk = auth()->user()->id;
                                $salg_assign_user_idFk = auth()->user()->id;
                            }else{
                                $kunder_user_role = "NULL";
                                $user_idFk = "NULL";
                                $salg_assign_user_idFk = "NULL";
                            }
                            $kunde_insert_id = DB::table('kunder')
                                                    ->insertGetId(array(
                                                                        'company_id' => @$kunder_temp->company_id,
                                                                        'cvr' => @$kunder_temp->cvr,
                                                                        'navn' => @$kunder_temp->navn,
                                                                        'adresse' => @$kunder_temp->adresse,
                                                                        'postnummer' => @$kunder_temp->postnummer,
                                                                        'by' => @$kunder_temp->by,
                                                                        'telefon' => @$kunder_temp->telefon,
                                                                        'email' => @$kunder_temp->email,
                                                                        'opretet_tid' => @$kunder_temp->opretet_tid,
                                                                        'seneste_aktivitet' => @$kunder_temp->seneste_aktivitet,
                                                                        'deaktiveret' => @$kunder_temp->deaktiveret,
                                                                        'mobiltelefon' => @$kunder_temp->mobiltelefon,
                                                                        'kunder_user_role' => $kunder_user_role,
                                                                        'salg_assign_user_idFk'=> $salg_assign_user_idFk,
                                                                        'being_user' => @$kunder_temp->being_user
                                                                ));
                            
                            
                            $kunder_kontaktperson_temp = DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',@$tilbud_temp->kundeid)->get();
                            foreach($kunder_kontaktperson_temp as $i=>$kkperson_temp)
                            {
                                DB::table('kunder_kontaktperson')->insert(array('kunde_id' => @$kunde_insert_id,
                                                                                'navn' => @$kkperson_temp->navn,
                                                                                'telefon' => @$kkperson_temp->telefon,
                                                                                'email' => @$kkperson_temp->email,
                                                                                'mobiltelefon' => @$kkperson_temp->mobiltelefon,
                                                                                'default' => @$kkperson_temp->default
                                                                            ));   
                            }

                        }
                        else 
                        {  

                            $kunde_insert_id = @$tilbud_temp->kundeid;
                        }

                        $tempe_type = $input['tempe_type'] ?? null;

                        if ($tempe_type == '7') {
                            $offer_value = 'vindues';
                        } else {
                            $offer_value = null;
                        }
       
                        $tilbud_insert_id = DB::table('tilbud')->insertGetId(array('company_id' => @$tilbud_temp->company_id,
                                                                    'kundeid' => @$kunde_insert_id,
                                                                    'tilbudOprettet' => @$tilbud_temp->tilbudOprettet,
                                                                    'tilbudRettet' => @$tilbud_temp->tilbudRettet,
                                                                    'titel' => @$tilbud_temp->titel,
                                                                    'tilbud_number' => @$fetchCompany->tilbud_number+1,
                                                                    'status' => @$tilbud_temp->status,
                                                                    'being_user' => @$tilbud_temp->being_user,
                                                                    'tilbudsData' => @$tilbud_temp->tilbudsData,
                                                                    'kundeNewOrOld' => @$tilbud_temp->kundeNewOrOld,
                                                                    'ren_hverdag' => @$tilbud_temp->ren_hverdag,
                                                                    'dato' => @$tilbud_temp->dato,
                                                                    'opretcommentNote' => @$tilbud_temp->opretcommentNote,
                                                                    'timeloen' => @$tilbud_temp->timeloen,
                                                                    'materiale' => @$tilbud_temp->materiale,
                                                                    'loentillaeg' => @$tilbud_temp->loentillaeg,
                                                                    'medarbjeder' => @$tilbud_temp->medarbjeder,
                                                                    'aften' => @$tilbud_temp->aften,
                                                                    'nat' => @$tilbud_temp->nat,
                                                                    'weekend' => @$tilbud_temp->weekend,
                                                                    'helligdagstillaeg' => @$tilbud_temp->helligdagstillaeg,
                                                                    'lokaletypeValue' => @$tilbud_temp->lokaletypeValue,
                                                                    'extraAntalKvadratmeter' => @$tilbud_temp->extraAntalKvadratmeter,
                                                                    'extraKvadratmeterPris' => @$tilbud_temp->extraKvadratmeterPris,
                                                                    'extraTidsforbrug' => @$tilbud_temp->extraTidsforbrug,
                                                                    'extraTimepris' => @$tilbud_temp->extraTimepris,
                                                                    'extraHoved' => @$tilbud_temp->extraHoved,
                                                                    'extraHovedNote' => @$tilbud_temp->extraHovedNote,
                                                                    'extraKoersel' => @$tilbud_temp->extraKoersel,
                                                                    'extraKoerselNote' => @$tilbud_temp->extraKoerselNote,
                                                                    'extraRent' => @$tilbud_temp->extraRent,
                                                                    'extraRentNote' => @$tilbud_temp->extraRentNote,
                                                                    'extraOevrige' => @$tilbud_temp->extraOevrige,
                                                                    'extraOevrigeNote' => @$tilbud_temp->extraOevrigeNote,
                                                                    'extraPeriod' => @$tilbud_temp->extraPeriod,
                                                                    'extraPeriodNote' => @$tilbud_temp->extraPeriodNote,
                                                                    'extraTime' => @$tilbud_temp->extraTime,
                                                                    'extraTimeNote' => @$tilbud_temp->extraTimeNote,
                                                                    'extraWalking' => @$tilbud_temp->extraWalking,
                                                                    'extraWalkingNote' => @$tilbud_temp->extraWalkingNote,
                                                                    'calculatedtimeHour' => @$tilbud_temp->calculatedtimeHour,
                                                                    'calculatedtimeMin' => @$tilbud_temp->calculatedtimeMin,
                                                                    'timeBonusAften' => @$tilbud_temp->timeBonusAften,
                                                                    'timeBonusNat' => @$tilbud_temp->timeBonusNat,
                                                                    'timeBonusWeekend' => @$tilbud_temp->timeBonusWeekend,
                                                                    'calculatedprice' => @$tilbud_temp->calculatedprice,
                                                                    'skabelon' => @$tilbud_temp->skabelon,
                                                                    'dokumenterSorted' => @$tilbud_temp->dokumenterSorted,
                                                                    'dokumenterSorted_cus' => @$tilbud_temp->dokumenterSorted_cus,
                                                                    'old_template_selected' => @$tilbud_temp->old_template_selected,
                                                                    'new_template_selected' => @$tilbud_temp->new_template_selected,
                                                                    'dokumenterSorted_cus_smp_new' => @$tilbud_temp->dokumenterSorted_cus_smp_new,
                                                                    'dokumenterSorted_cus_smp_old_remove'=> @$removedString,
                                                                    'priceNormal' => @$tilbud_temp->priceNormal,
                                                                    'priceVindueIndvendige' => @$tilbud_temp->priceVindueIndvendige,
                                                                    'priceVindueUdvendige' => @$tilbud_temp->priceVindueUdvendige,
                                                                    'priceVindueInterne' => @$tilbud_temp->priceVindueInterne,
                                                                    'priceVindueAfrensning' => @$tilbud_temp->priceVindueAfrensning,
                                                                    'priceVindueAndet' => @$tilbud_temp->priceVindueAndet,
                                                                    'priceGulv' => @$tilbud_temp->priceGulv,
                                                                    'submit' => @$tilbud_temp->submit,
                                                                    'extraVindueFortjeneste' => @$tilbud_temp->extraVindueFortjeneste,
                                                                    'extraVindueIndvendige' => @$tilbud_temp->extraVindueIndvendige,
                                                                    'extraVindueIndvendigecalculatedprice' => @$tilbud_temp->extraVindueIndvendigecalculatedprice,
                                                                    'extraVindueUdvendige' => @$tilbud_temp->extraVindueUdvendige,
                                                                    'extraVindueUdvendigecalculatedprice' => @$tilbud_temp->extraVindueUdvendigecalculatedprice,
                                                                    'extraVindueInterne' => @$tilbud_temp->extraVindueInterne,
                                                                    'extraVindueInternecalculatedprice' => @$tilbud_temp->extraVindueInternecalculatedprice,
                                                                    'extraVindueAfrensning' => @$tilbud_temp->extraVindueAfrensning,
                                                                    'extraVindueAfrensningcalculatedprice' => @$tilbud_temp->extraVindueAfrensningcalculatedprice,
                                                                    'extraVindueAndet' => @$tilbud_temp->extraVindueAndet,
                                                                    'extraVindueAndetcalculatedprice' => @$tilbud_temp->extraVindueAndetcalculatedprice,
                                                                    'extraGulvPolish' => @$tilbud_temp->extraGulvPolish,
                                                                    'extraGulvOliering' => @$tilbud_temp->extraGulvOliering,
                                                                    'extraGulvOpskuring' => @$tilbud_temp->extraGulvOpskuring,
                                                                    'extraGulvPolering' => @$tilbud_temp->extraGulvPolering,
                                                                    'extraGulvAfrensning' => @$tilbud_temp->extraGulvAfrensning,
                                                                    'extraGulvFortjeneste' => @$tilbud_temp->extraGulvFortjeneste,
                                                                    'calculatedpriceGulv' => @$tilbud_temp->calculatedpriceGulv,
                                                                    'txtLokalerId' => @$tilbud_temp->txtLokalerId,
                                                                    'txtLokalerValue' => @$tilbud_temp->txtLokalerValue,
                                                                    'defaultLokaleProcent' => @$tilbud_temp->defaultLokaleProcent,
                                                                    'need_lokalekode_val' => @$tilbud_temp->need_lokalekode_val,
                                                                    'extraHelligdagstillaeg' => @$tilbud_temp->extraHelligdagstillaeg,
                                                                    'extraHelligdagstillaegNote' => @$tilbud_temp->extraHelligdagstillaegNote,
                                                                    'indexregulering' => @$tilbud_temp->indexregulering,
                                                                    'hovedrengoring_type' => @$tilbud_temp->hovedrengoring_type,
                                                                    'extraAntalKvadratmeter1' => @$tilbud_temp->extraAntalKvadratmeter1,
                                                                    'extraKvadratmeterPris1' => @$tilbud_temp->extraKvadratmeterPris1,
                                                                    'extraFortjenesteHovedrengoring1' => @$tilbud_temp->extraFortjenesteHovedrengoring1,
                                                                    'extraCalculatedHovedrengoring1' => @$tilbud_temp->extraCalculatedHovedrengoring1,
                                                                    'txtLokalerId2' => @$tilbud_temp->txtLokalerId2,
                                                                    'txtProgramCode' => @$tilbud_temp->txtProgramCode,
                                                                    'defaultLokaleProgramCode' => @$tilbud_temp->defaultLokaleProgramCode,

                                                                    'basisydelse1_cb' => @$tilbud_temp->basisydelse1_cb,
                                                                    'basisydelse1_txt' => @$tilbud_temp->basisydelse1_txt,
                                                                    'basisydelse1_detail' => @$tilbud_temp->basisydelse1_detail,

                                                                    'basisydelse2_cb' => @$tilbud_temp->basisydelse2_cb,
                                                                    'basisydelse2_txt' => @$tilbud_temp->basisydelse2_txt,
                                                                    'basisydelse2_detail' => @$tilbud_temp->basisydelse2_detail,

                                                                    'basisydelse3_cb' => @$tilbud_temp->basisydelse3_cb,
                                                                    'basisydelse3_txt' => @$tilbud_temp->basisydelse3_txt,
                                                                    'basisydelse3_detail' => @$tilbud_temp->basisydelse3_detail,
                                                                    'offer_name' => $input["offer_name"]
                                                                    
                                                                ));
 
                        $skabeloner_temp = DB::table('skabeloner_temp')->where('titel','=',(string)$id)->first();

                        DB::table('skabeloner')->insert(array('company_id' => @$skabeloner_temp->company_id,
                                                                'dato' => @$skabeloner_temp->dato,
                                                                'titel' => (string)@$tilbud_insert_id,
                                                                'indhold' => @$skabeloner_temp->indhold,
                                                                'custom_template' => @$skabeloner_temp->custom_template,
                                                                'relation' => @$skabeloner_temp->relation,
                                                                'template' => @$skabeloner_temp->template,
                                                                'type' => @$skabeloner_temp->type,
                                                                'assign' => @$skabeloner_temp->assign
                                                        ));
                        // $tilbud_details = DB::table('tilbud_details')->where('tilbud_temp_id','=',$id)->orderby('row_index','ASC')->get();
                        // foreach($tilbud_details as $i=>$tilbud_detail)
                        // {
                            DB::table('tilbud_details')
                                ->where('tilbud_temp_id','=', $id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->update(array('tilbud_id' => @$tilbud_insert_id));
                        // }

                        // die();

                        // echo "<pre>";
                        // print_r($tilbud_temp->id);
                        // echo "</pre>";

                        // die();

                        // End Saving

                        // $fetchCompany = array();
                        // $fetchCompany =DB::table('companies')
                        //                     ->join('users_companies','users_companies.company_id','=','companies.id')
                        //                     ->where('users_companies.user_id','=',Auth::user()->id)
                        //                     ->first(array('companies.id',
                        //                                 'companies.c_name',
                        //                                 'companies.c_cvr',
                        //                                 'companies.c_email',
                        //                                 'companies.c_phone',
                        //                                 'companies.member_ship',
                        //                                 'companies.c_city',
                        //                                 'companies.c_zip',
                        //                                 'companies.c_adress',
                        //                                 'companies.setting_payment'));
                        

                        
                            $files = glob(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_insert_id.'/*'));
                            if(count($files)>0){
                                foreach($files as $file){
                                    if(is_file($file))
                                        @unlink($file);
                                }
                            }

                            if(!isset($input['ch_nsave']))
                            {
                                DB::table('skabeloner')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('titel','=',(string)$tilbud_insert_id)
                                    ->update(array(
                                                    'indhold' => json_encode(str_replace("\\\"", "\"", $input))
                                            ));
                            }
                            
                            if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_insert_id.'/')))
                            {
                                chmod(public_path('dokumenters/'), 0777);
                                if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id))))
                                {
                                    mkdir(public_path('dokumenters/'.md5($fetchCompany->id)), 0777);
                                }
                                if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/')))
                                {
                                    mkdir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'), 0777);
                                }

                                mkdir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_insert_id.'/'), 0777);
                            }

                            $searchList = array(
                                'font-size: xx-small;',
                                'font-size: x-small;    ',
                                'font-size: small;',
                                'font-size: medium;',
                                'font-size: large;',
                                'font-size: x-large;',
                                'font-size: xx-large;',
                                'http://app.clecoplan.dk/',
                                '../../../../',
                                '><!-- pagebreak -->',
                            );
                            $replaceList = array(
                                'font-size: 8px;',
                                'font-size: 10px;',
                                'font-size: 12px; ',
                                'font-size: 14px;',
                                'font-size: 16px; ',
                                'font-size: 21px; ',
                                'font-size: 29px;',
                                public_path().'/',
                                public_path().'/',
                                ' style="height: 1px; page-break-before: always;">'
                            );

                            $trail="<div id='content'>";

                            $user_type=$fetchCompany->member_ship ;
                            $info=json_decode($fetchCompany->setting_payment);
                            $client='';
                            $trial = '';
                            $client_main='';
                            if($input['tempe_type']=='2'){
                                $client .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/watermarkTemplate2.png); background-position: center center; background-repeat: no-repeat;height:90%'>";

                                $client_main .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/bag.jpg); background-position:center bottom;background-repeat: no-repeat'>";
                            }

                            if($user_type=='pro' && $info->prove > ""){
                                $trail="<div id='content' style='background-image:url(http://app.test.clebiz.dk/images/watermark1.png); background-position: center center;background-repeat: no-repeat;height:90%'>";
                            }
                            if($input['tempe_type']=='2'){
                                $footer_forside=  '<footer  style=\"position: fixed; left: -5px; bottom: -225px; right: 0px; height: 300px; text-align:right; \">';
                            }else{
                                $footer_forside=  '<footer  style=\"position: fixed; left: -64px; bottom: -15px; right: 0px; height: 300px; text-align:center; \">';
                            }


                            $html["skab_forside"] = array('fil' => 'skab_forside','html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/><style> .pagebreak {page-break-before: always;}</style></head><body>
                                ".$client_main."
                                ".$trail."
                                    <div>" . str_replace($searchList,$replaceList,@$input["contentForside"]) . "</div>
                                </div>
                                ".$footer_forside."<span>" . str_replace($searchList,$replaceList,$input["contentCFooter"]) . "</span></footer></body></html>");

                            $getSkabelon = DB::table('skabeloner')
                                                ->where('titel','=',(string)$tilbud_insert_id)
                                                ->where('company_id','=',$fetchCompany->id)
                                                ->orderby('id','DESC')
                                                ->first('custom_template');

                            $tester = array();
                            if(@$getSkabelon->custom_template<>3)
                            {
                                if(@$getSkabelon->custom_template==1)
                                {
                                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                                    if(!empty($input['contentNservice']))
                                        $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                                    elseif(!empty($input['contentNService']))
                                        $tester[] = array('Stor' => "NService",'Fil' => "skab_nservice");
                                    $tester[] = array('Stor' => "Bleg",'Fil' => "skab_bleg");
                                    if(!empty($input['contentEservice']))
                                        $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                                    elseif(!empty($input['contentEService']))
                                        $tester[] = array('Stor' => "EService",'Fil' => "skab_eservice");
                                    $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                                    $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                                    $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                                }
                                else
                                {
                                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                                    $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                                    $tester[] = array('Stor' => "Aftale",'Fil' => "skab_aftale");
                                }
                            }
                            else
                            {
                                $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                                $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                                $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                                $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                                $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                                $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                                $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                                $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                                $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                                $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                                $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                                $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                                $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                                $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                                $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");

                            }
                            if(@$getSkabelon->custom_template==1) {
                                $page_comt="<style> @page { margin: 120px 0px 64px 64px; position: fixed; right: 0px; } #header { position: fixed; left: 0px; top: -100px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } .pagebreak{page-break-before: always;}</style>";
                            }
                            elseif(@$getSkabelon->custom_template==3)
                            {
                                foreach($tester as $t)
                                {
                                    $content =  @$input["content".@$t["Stor"]];
                                    if($t["Stor"]=='Forside')
                                    {
                                        $page_comt1="<style>
                                        @page { margin: 0; position: fixed; right: 0px; }
                                        @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                                        @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                                        @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                                    .pagebreak{page-break-before: always;}
                                    </style>";
                                    }
                                    else
                                    {
                                        $page_comt="<style> 
                                        @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                                        @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                                        @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                                        @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                                        @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                                        #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                                        .pagebreak {page-break-before: always;}
                                        </style>";
                                    }
                                }

                            }
                            else{
                                $page_comt="<style> @page { margin-top: 180px; margin-bottom: 60px;  } #footer{position: fixed; left: 0px; bottom: -65px; right: 0px; height: 60px; text-align:center;} #header{position: fixed; left: 0px; top: -160px; right: 0px; height: 120px;} .pagebreak{page-break-before: always;}</style>";
                            }

                            foreach($tester as $t)
                            {
                                $content =  @$input["content".@$t["Stor"]];

                            
                                $content = str_replace($searchList,$replaceList,$content);

                                if(@$getSkabelon->custom_template==3)
                                {
                                    if($t["Stor"]=='Forside')
                                    {
                                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                    ".$client."
                    ".$trail."
                    <div>" . $content. "</div>
                    </div>
                    </body></html>");
                                    }
                                    else if($t["Stor"]=='Index')
                                    {
                                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                    ".$client."
                    ".$trail."
                    <div>" . $content. "</div>
                    </div>
                    </body></html>");
                                    }
                                    else
                                    {


                                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                                    <div id=\"header\">
                                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                                    </div>
                                    <div id=\"footer\">
                                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                                    </div>
                                        ".$client."
                                        ".$trail."
                                        <div>" . $content. "</div>
                                    </div></body></html>
                                ");
                                    }
                                }
                                else{
                                    $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                                    <div id=\"header\">
                                        <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                                    </div>
                                    <div id=\"footer\">
                                        <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                                    </div>
                                        ".$client."
                                        ".$trail."
                                        <div>" . $content. "</div>
                                    </div>
                                    </body></html>");
                                }

                            }


                            file_put_contents(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_insert_id.'/gltest.txt'), json_encode($html));

                            $tilbud = DB::table('tilbud')
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->where('id','=',$tilbud_insert_id)
                                            ->first(array('tilbudsdata'));

                            $data = json_decode($tilbud->tilbudsdata);
                            $getSkabelon = DB::table('skabeloner')
                                                ->where('titel','=',(string)$tilbud_insert_id)
                                                ->where('company_id','=',$fetchCompany->id)
                                                ->orderby('id','DESC')
                                                ->first('custom_template');

                            if(@$getSkabelon->custom_template!=3) {

                                if(@$getSkabelon->custom_template==1) {

                                    foreach(explode(",",$data->dokumenterSorted_cus) as $d)
                                    {

                                        if($d[0] == "s")
                                        {

                                            if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                                            if(substr($d, 5) == 'intro') { $n   = 'Index'; }
                                            if(substr($d, 5) == 'tilbud') { $n  = 'Intro'; }
                                            if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                                            if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                            
                                            if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService'  || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                                            if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
                                
                                            if(substr($d, 5) == 'eservice'  || substr($d, 5) == 'EService'  || substr($d, 5) == 'Eservice') { $n = 'Serviceaftale'; }
                                            if(substr($d, 5) == 'kviltest'  || substr($d, 5) == 'Kviltest') { $n = 'Kvalitet'; }
                                            if(substr($d, 5) == 'miljo' || substr($d, 5) == 'Miljo') { $n = 'Miljø'; }
                                            if(substr($d, 5) == 'personal' || substr($d, 5) == 'Personal') { $n = 'Personale'; }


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
                                else
                                {

                                    foreach(explode(",",@$data->dokumenterSorted) as $d)
                                    {

                                        if(@$d[0] == "s")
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
                                        if(@$data->priceVindueIndvendige > 0
                                            || @$data->priceVindueUdvendige > 0
                                            || @$data->priceVindueInterne > 0
                                            || @$data->priceVindueAfrensning > 0
                                            || @$data->priceVindueAndet > 0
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

                                        if(@$data->priceGulv > 0)
                                        {
                                            $sider[] = array(
                                                'id' => 'gulv',
                                                'callid' => 'contentGulv',
                                                'type' => 's',
                                                'navn' => 'Gulv'
                                            );
                                            $tjeckSider[] = 'contentGulv';

                                        }

                                        if(@$data->extraHoved > 0)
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
                                foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                                {

                                    if(@$d[0] == "s")
                                    {

                                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                                        if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
                                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                                        if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                                
                                        if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                                        if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                                        if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                                        if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                                        if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                                        if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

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
                                            if(@$data->priceVindueIndvendige > 0
                                                || @$data->priceVindueUdvendige > 0
                                                || @$data->priceVindueInterne > 0
                                                || @$data->priceVindueAfrensning > 0
                                                || @$data->priceVindueAndet > 0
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

                                            if(@$data->priceGulv > 0)
                                            {
                                                $sider[] = array(
                                                    'id' => 'gulv',
                                                    'callid' => 'contentGulv',
                                                    'type' => $d[0],
                                                    'navn' => 'Gulv'
                                                );
                                                $tjeckSider[] = 'contentGulv';
                                            }

                                            if(@$data->extraHoved > 0)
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

                                        if(@$dok != null)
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
                                    if(@$data->priceVindueIndvendige > 0
                                        || @$data->priceVindueUdvendige > 0
                                        || @$data->priceVindueInterne > 0
                                        || @$data->priceVindueAfrensning > 0
                                        || @$data->priceVindueAndet > 0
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

                                    if(@$data->priceGulv > 0)
                                    {
                                        $sider[] = array(
                                            'id' => 'gulv',
                                            'callid' => 'contentGulv',
                                            'type' => 's',
                                            'navn' => 'Gulv'
                                        );
                                        $tjeckSider[] = 'contentGulv';

                                    }

                                    if(@$data->extraHoved > 0)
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
                            $filesToMerge = array();

                            if(is_array($sider) > 0)
                            {
                                foreach($sider as $s)
                                {
                                    if(@$s["type"] == "s")
                                    {
                                        $filesToMerge[] = public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_insert_id.'/skab_'.strtolower($s["id"]).'.pdf');
                                    }
                                    else
                                    {
                                        if(is_file(public_path('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"])))
                                        {
                                            $filesToMerge[] = public_path('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"]);
                                        }

                                    }
                                }
                            }
                            $userid = Auth::user()->get('id');
                            
                            file_put_contents(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_insert_id.'/filer.txt'), json_encode($filesToMerge));
                            
                            if(isset($input['ptype']) && $input['ptype'] == 'C')
                            {
                                // https://localhost/clebiz/public/tilbud/tekstpopup/4370/E
                                // tekstTilbudpopup
                    
                    ?>
                        <?php
                        if ($input["offer_name"] == 'vindues') {
                            ?>
                            <script>
                                window.parent.location.href = "<?php echo secure_url('tilbud/vinduespoleringretnew/'.$tilbud_insert_id); ?>";
                            </script>
                            <?php
                        }else if ($input["offer_name"] == 'hoved') {
                            ?>
                            <script>
                                window.parent.location.href = "<?php echo secure_url('tilbud/hovedrengoringretnew/'.$tilbud_insert_id); ?>";
                            </script>
                            <?php
                        }
                        else if ($input["offer_name"] == 'gulv') {
                            ?>
                            <script>
                                window.parent.location.href = "<?php echo secure_url('tilbud/gulvretnew/'.$tilbud_insert_id); ?>";
                            </script>
                            <?php
                        } else {
                            ?>
                            <script>
                                window.parent.location.href = "<?php echo secure_url('/tilbud/retnew/'.$tilbud_insert_id); ?>"; 
                            </script>
                            <?php
                        }
                        ?>
                                
                    <?php
                                // return Redirect::to('tilbud/tekstpopup/'.$id.'/E');
                            }
                            else if(isset($input['ptype']) && $input['ptype'] == 'E')
                            {
                                // https://localhost/clebiz/public/tilbud/tekstpopup/4370/E
                                // tekstTilbudpopup
                                return Redirect::to('tilbud/tekstpopup/'.$tilbud_insert_id.'/E');
                            }
                            else
                            {

                                return Redirect::to('tilbud')->with('iframe',secure_url('/generate-pdf?X='.md5($fetchCompany->id).'&I='.$tilbud_insert_id))->with('message','Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.');
                            }
                            
                            //return Redirect::to('member/tilbud')->with(array(
                            //    'iframe' => URL::base().'/pdf-gen/dompdf/GeneratePDF2.php?X='.md5($fetchCompany->id).'&I='.$id.'',
                            //    'message'=>'Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.',
                            //    'tgh' => 'testing'
                            //    )
                            //);


                            //}
                        
            }
            catch(\Exception $e)
            {
                $myretval = "0__Exception__1__TC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                return $myretval;
                // Log::channel('custom')->critical('0__Exception__1__TilbudController__'.$e->getMessage());
                // return "0__Exception";
            }
    }
    public function opret(Request $request, $kunde=0)
    {
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            // date_default_timezone_set('Europe/Copenhagen');
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $input = array();
            $input = $request->input();
            $input['kunde'] = $kunde;
            $mainheading = 'Tilbud';
            $has_admin = $this->has_access('is_admin');
            $menu = 'tilbud';
            $fetchCompany = array();
            $fetchCompany = DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name',
                                    'companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone',
                                    'companies.member_ship','companies.setting_offers','companies.setting_payment','companies.setting_lokaletypes','companies.c_modul_translate','companies.c_modul_basisydelse'));
            $paid_translation = [];
            $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
            
            $verify_tilbud = 0;
            if($this->has_access('is_admin'))
            {
                $verify_tilbud = 1;
            }
            else
            {
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                    // echo "<pre>";
                    // print_r($subs);
                    // echo "</pre>";
                    // die();
                    if(!empty($subs))
                    {
                        $verify_tilbud = 1;
                    }
                }
                else
                {
                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //	CHECKING BY TABLE COUNT
                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                    $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                    $tilbud_month_count = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                                                                ->where('tilbudRettet', '>', $month_start_datetime)
                                                                ->where('tilbudRettet', '<', $month_end_datetime)
                                                                ->count();
                    $verify_tilbud = 0;
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    if($tilbud_month_count < Config::get('stripe.company_monthly_tilbud_limit'))
                    {
                        
                        $verify_tilbud = 1;
                    }
                    else
                    {
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
                        // die();
                        if(!empty($verify))
                        {
                            $verify_tilbud = 1;
                        }
                        // die($fetchCompany->member_ship);
                    }
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    
                }
            }
            if($verify_tilbud == 1)
            {
                $trans_check = $fetchCompany->c_modul_translate;
                $tilbud = json_decode($fetchCompany->setting_offers);
                // echo "<pre>";
                // print_r($tilbud);
                // echo "</pre>";
                // die();
                $lokaletypes = array();
                
                
                if($fetchCompany->member_ship == 'pro')
                {
                $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];
                    if(count($setting_lokaletypes) > 0)
                    {
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $lokaletypes[$index] = $setting_lokaletype;
                        }
                    }
                }
                $kunde  = array();
                $kunder = array();
                if(isset($input['kunde']))
                {
                    $kunde = DB::table('kunder')
                                ->where('id','=',$input['kunde'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->first();
                    
                    $kunder = DB::table('kunder')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('deaktiveret','=',0)
                                    ->where('id', '=', $input['kunde'])
                                    ->get();
                    // echo "<pre>";
                    // // print_r(Auth::user()->all());
                    // print_r($kunde);
                    // echo "</pre>";
                    // die();
                }
                $koder = array(0 => '110',1 => '111',2 => '210',3 => '211',4 => '220',5 => '221',6 => '222',7 => '310',8 => '311',9 => '320',10 => '321',11 => '322',12 => '330',13 => '331',14 => '332',15 => '333',16 => '410',17 => '411',18 => '420',19 => '421',20 => '422',21 => '430',22 => '431',23 => '432',24 => '433',25 => '440',26 => '441',27 => '442',28 => '443',29 => '444',30 => '510',31 => '511',32 => '520',33 => '521',34 => '522',35 => '530',36 => '531',37 => '532',38 => '533',39 => '540',40 => '541',41 => '542',42 => '543',43 => '544',44 => '550',45 => '551',46 => '552',47 => '553',48 => '554',49 => '555',50 => '610',51 => '611',52 => '620',53 => '621',54 => '622',55 => '630',56 => '631',57 => '632',58 => '633',59 => '640',60 => '641',61 => '642',62 => '643',63 => '644',64 => '650',65 => '651',66 => '652',67 => '653',68 => '654',69 => '655',70 => '660',71 => '661',72 => '662',73 => '663',74 => '664',75 => '665',76 => '666',77 => '710',78 => '711',79 => '720',80 => '721',81 => '722',82 => '730',83 => '731',84 => '732',85 => '733',86 => '740',87 => '741',88 => '742',89 => '743',90 => '744',91 => '750',92 => '751',93 => '752',94 => '753',95 => '754',96 => '755',97 => '760',98 => '761',99 => '762',100 => '763',101 => '764',102 => '765',103 => '766',104 => '770',105 => '771',106 => '772',107 => '773',108 => '774',109 => '775',110 => '776',111 => '777');
                $i = 0;

                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();

                $skabeloner = DB::table('skabeloner')
                                    ->wherein('company_id',array($fetchCompany->id))
                                    ->where('dato','!=',0)
                                    ->orderby('titel','ASC')
                                    ->get();
                
                $dokumenter = DB::table('dokumenter')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('dato','!=',0)
                                    ->get();

                return view('tilbud/tilbudopret', [
                                                    'mainheading' => $mainheading, 
                                                    'has_admin'    => $has_admin,
                                                    'menu'         => $menu,
                                                    'input'        => $input,
                                                    'fetchCompany' => $fetchCompany,
                                                    'tilbud'       => $tilbud,
                                                    'trans_check'  => $trans_check,
                                                    'kunde'        => $kunde,
                                                    'kunder'       => $kunder,
                                                    'koder'        => $koder,
                                                    'i'            => $i,
                                                    'lokaletypes'  => $lokaletypes,
                                                    'lokaletyper'  => $lokaletyper,
                                                    'skabeloner'   => $skabeloner,
                                                    'dokumenter'   => $dokumenter,
                                                    'paid_translation' => @$paid_translation
                                                    
                                                ]);
            }
            //	IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
            return Redirect::to('kunder/subscribe?e=1')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
        }
    }
    public function ret($id)
    {
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            if($this->isTilbud($id) && isset($id))
            {
                // date_default_timezone_set('Europe/Copenhagen');
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id',
                                                'companies.c_name',
                                        'companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'setting_payment',
                                                'companies.setting_lokaletypes',
                                                'companies.c_modul_translate',
                                                'companies.c_modul_basisydelse'
                                            ));
                $paid_translation = [];
                $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
                
                $trans_check = @$fetchCompany->c_modul_translate;
                $tilbud = DB::table('tilbud')
                            ->where('company_id','=', @$fetchCompany->id)
                            ->where('id','=', @$id)
                            ->first();
                $data = json_decode(@$tilbud->tilbudsData);
                


                $defaultLokaleTypes = array();
                if(@$fetchCompany->member_ship == 'pro')
                {
                    if(isset($data->defaultLokaleProcent) && $data->defaultLokaleProcent != '')
                    {    
                        foreach($data->defaultLokaleProcent AS $index=>$setting_lokaletype)
                        {
                            $defaultLokaleTypes[$index] = @$setting_lokaletype;
                        }
                    }
                    else 
                    {
                        $defaultLokaleTypes = array();                
                    }
                }
                $kunder = DB::table('kunder')
                            ->where('company_id','=',   @$fetchCompany->id)
                            ->where('deaktiveret','=',0)
                            ->where('id', '=', @$tilbud->kundeid)
                            ->get();
                $koder = array(0 => '110',1 => '111',2 => '210',3 => '211',4 => '220',5 => '221',6 => '222',7 => '310',8 => '311',9 => '320',10 => '321',11 => '322',12 => '330',13 => '331',14 => '332',15 => '333',16 => '410',17 => '411',18 => '420',19 => '421',20 => '422',21 => '430',22 => '431',23 => '432',24 => '433',25 => '440',26 => '441',27 => '442',28 => '443',29 => '444',30 => '510',31 => '511',32 => '520',33 => '521',34 => '522',35 => '530',36 => '531',37 => '532',38 => '533',39 => '540',40 => '541',41 => '542',42 => '543',43 => '544',44 => '550',45 => '551',46 => '552',47 => '553',48 => '554',49 => '555',50 => '610',51 => '611',52 => '620',53 => '621',54 => '622',55 => '630',56 => '631',57 => '632',58 => '633',59 => '640',60 => '641',61 => '642',62 => '643',63 => '644',64 => '650',65 => '651',66 => '652',67 => '653',68 => '654',69 => '655',70 => '660',71 => '661',72 => '662',73 => '663',74 => '664',75 => '665',76 => '666',77 => '710',78 => '711',79 => '720',80 => '721',81 => '722',82 => '730',83 => '731',84 => '732',85 => '733',86 => '740',87 => '741',88 => '742',89 => '743',90 => '744',91 => '750',92 => '751',93 => '752',94 => '753',95 => '754',96 => '755',97 => '760',98 => '761',99 => '762',100 => '763',101 => '764',102 => '765',103 => '766',104 => '770',105 => '771',106 => '772',107 => '773',108 => '774',109 => '775',110 => '776',111 => '777');
                $i = 0;
                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();
                
                $getSkabelon = DB::table('skabeloner')
                                    ->where('titel','=', @$id)
                                    ->orderby('id','DESC')
                                    ->first(array('relation','template'));

                $skabeloner = DB::table('skabeloner')
                                ->wherein('company_id',array(@$fetchCompany->id))
                                ->where('dato','!=',0)
                                ->orderby('titel','ASC')
                                ->get();
                
                $dokumenter = DB::table('dokumenter')
                                ->where('company_id','=', @$fetchCompany->id)
                                ->where('dato','!=',0)
                                ->get();
                // echo "<pre>";
                // print_r($dokumenter);
                // echo "</pre>";
                // die();           

                return view('tilbud/tilbudret', [
                                                    'mainheading'        => @$mainheading,
                                                    'has_admin'          => @$has_admin,
                                                    'menu'               => @$menu,
                                                    'id'                 => @$id,
                                                    'fetchCompany'       => @$fetchCompany,
                                                    'trans_check'        => @$trans_check,
                                                    'tilbud'             => @$tilbud,
                                                    'data'               => @$data,
                                                    'defaultLokaleTypes' => @$defaultLokaleTypes,
                                                    'kunder'             => @$kunder,
                                                    'koder'              => @$koder,
                                                    'i'                  => @$i,
                                                    'lokaletyper'        => @$lokaletyper,
                                                    'getSkabelon'        => @$getSkabelon,
                                                    'skabeloner'         => $skabeloner,
                                                    'dokumenter'         => $dokumenter,
                                                    'paid_translation'   => @$paid_translation
                                                ]);
            }
        }
    }
    public function retnew($id)
    {
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            if($this->isTilbud($id) && isset($id))
            {
                // date_default_timezone_set('Europe/Copenhagen');
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'setting_payment',
                                                'companies.setting_lokaletypes',
                                                'setting_lokaletypes_programcode',
                                                'companies.c_modul_translate',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'
                                            ));
                // echo "<pre>";
                // print_r($fetchCompany);                            
                // echo "</pre>";
                // die();
                $paid_translation = [];
                $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
                $paid_new_feature = [];
                $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
                $paid_basisydelse = [];
                $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                $trans_check = @$fetchCompany->c_modul_translate;
                $tilbud = DB::table('tilbud')
                            ->where('company_id','=', @$fetchCompany->id)
                            ->where('id','=', @$id)
                            ->first();
                if(count((array)$tilbud) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                // $data = json_decode(@$tilbud->tilbudsData);
                $data = array();
                $data = $tilbud;
                $lokalerTotal_count = DB::table('tilbud_details')
                                            ->where('tilbud_id','=', @$id)
                                            ->where('row_key','<>', 'lokaltid')
                                            ->orderBy('row_index', 'ASC')
                                            ->count();

                $lokalerTotal = DB::table('tilbud_details')
                                        ->where('tilbud_id','=', @$id)
                                        ->where('row_key','<>', 'lokaltid')
                                        ->orderBy('row_index', 'ASC')
                                        ->get();
                
                $lokalerIndex = DB::table('tilbud_details')
                                        ->where('tilbud_id','=', @$id)
                                        ->orderBy('row_index', 'DESC')
                                        ->first();   

                $defaultLokaleTypes = array();
                $defaultLokaleTypes2 = array();
                // echo "<pre>";
                // print_r(json_decode($data->defaultLokaleProcent, true));
                // echo "</pre>";
                // die();
                if(@$fetchCompany->member_ship == 'pro')
                {
                    if(isset($data->defaultLokaleProcent) && $data->defaultLokaleProcent != '')
                    {    
                        $defaultLokaleProcent = [];
                        $defaultLokaleProcent = json_decode($data->defaultLokaleProcent, true);
                        if(is_array($defaultLokaleProcent) > 0)
                        {
                            foreach($defaultLokaleProcent AS $index=>$setting_lokaletype)
                            {
                                $defaultLokaleTypes[$index] = @$setting_lokaletype;
                            }
                        }
                    }
                    else 
                    {
                        $defaultLokaleTypes = array();                
                    }

                    if(isset($data->defaultLokaleProgramCode) && $data->defaultLokaleProgramCode != '')
                    {    
                        $defaultLokaleProgramCode = [];
                        $defaultLokaleProgramCode = json_decode($data->defaultLokaleProgramCode, true);
                        if(is_array($defaultLokaleProgramCode) > 0)
                        {
                            foreach($defaultLokaleProgramCode AS $index=>$setting_lokaletypeProgramCode)
                            {
                                $defaultLokaleTypes2[$index] = @$setting_lokaletypeProgramCode;
                            }
                        }
                    }
                    else 
                    {
                        $defaultLokaleTypes2 = array();                
                    }
                }
                $kunder = DB::table('kunder')
                            ->where('company_id','=',   @$fetchCompany->id)
                            ->where('deaktiveret','=',0)
                            ->where('id', '=', @$tilbud->kundeid)
                            ->get();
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
                $i = 0;
                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();
                $getlokaletyper = array();
                foreach($lokaletyper as $lTyper)
                {
                    // $getlokaletyper[$lTyper->id] = $lTyper->lokale_navn;
                    $getlokaletyper[$lTyper->id] = str_replace(['Å','Æ','Ø','å','æ','ø'],['\\u00c5','\\u00c6','\\u00d8','\\u00e5','\\u00e6','\\u00f8'],$lTyper->lokale_navn);
                }
                
                $getSkabelon = DB::table('skabeloner')
                                    ->where('titel','=', @$id)
                                    ->orderby('id','DESC')
                                    ->first(array('id','titel','relation','template'));

                $skabeloner = DB::table('skabeloner')
                                ->wherein('company_id',array(@$fetchCompany->id))
                                ->where('dato','!=',0)
                                ->orderby('titel','ASC')
                                ->get();
                
                $dokumenter = DB::table('dokumenter')
                                ->where('company_id','=', @$fetchCompany->id)
                                ->where('dato','!=',0)
                                ->get();
                // echo "<pre>";
                // print_r($lokalerTotal);
                // echo "</pre>";
                // die();           

                return view('tilbud/tilbudretnew', [
                                                    'mainheading'        => @$mainheading,
                                                    'has_admin'          => @$has_admin,
                                                    'menu'               => @$menu,
                                                    'id'                 => @$id,
                                                    'fetchCompany'       => @$fetchCompany,
                                                    'trans_check'        => @$trans_check,
                                                    'tilbud'             => @$tilbud,
                                                    'data'               => @$data,
                                                    'defaultLokaleTypes' => @$defaultLokaleTypes,
                                                    'defaultLokaleTypes2' => @$defaultLokaleTypes2,
                                                    'kunder'             => @$kunder,
                                                    'koder'              => @$koder,
                                                    'i'                  => @$i,
                                                    'lokaletyper'        => @$lokaletyper,
                                                    'getSkabelon'        => @$getSkabelon,
                                                    'skabeloner'         => @$skabeloner,
                                                    'dokumenter'         => @$dokumenter,
                                                    'paid_translation'   => @$paid_translation,
                                                    'paid_new_feature'   => @$paid_new_feature,
                                                    'paid_basisydelse'   => @$paid_basisydelse,
                                                    'lokalerTotal_count' => @$lokalerTotal_count,
                                                    'lokalerTotal'       => @$lokalerTotal,
                                                    'getlokaletyper'     => @$getlokaletyper,
                                                    'lokalerIndex'       => @$lokalerIndex->row_index + 1
                                                ]);
            }
        }
    }
    public function showpdf($id)
    {
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            $fetchCompany = [];
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.*'));
         
            $tilbud = DB::table('tilbud')
                        ->where('tilbud.company_id','=',$fetchCompany->id)
                        ->where('tilbud.id','=',$id);
                        if (auth()->user()->role === 'salg') {
                            $tilbud->join('kunder', 'kunder.id', '=', 'tilbud.kundeid')
                                ->where(function ($query) {
                                    $query->where(function ($q) {
                                        $q->where('kunder.kunder_user_role', 'salg')
                                        ->where('kunder.user_idFk', auth()->id());
                                    })
                                    ->orWhere('kunder.salg_assign_user_idFk', auth()->id());
                                });
                        }
            $tilbud = $tilbud->first();  
            if(count((array)$tilbud) <= 0)
            {
                // return response('<h1>Unauthorized Access</h1>', 402);
                abort(403, 'Unauthorized access.');
            }

            if($this->isTilbud($id) && isset($id))
            {

                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = $this->has_access('is_admin');
                $menu = 'tilbud';
               
                return view('tilbud/tilbudpdf', [
                                                    'id'=>$id,
                                                    'mainheading' => $mainheading, 
                                                    'has_admin'    => $has_admin,
                                                    'menu'         => $menu,
                                                    'fetchCompany' => $fetchCompany,
                                                ]);
            }
        }
    }
    public function runScript($start = 0)
    {
        $limit = 100;
        $getTilbud = DB::table('tilbud')->offset($start)->limit($limit)->orderby('id')->get();
        if(count($getTilbud) > 0)
        {
            $start += $limit;
            echo "<pre>";
            print_r($getTilbud);
            echo "</pre>";
            foreach($getTilbud as $i=>$gTilbud)
            {
                $tilbudsData = array();
                $tilbudsData = json_decode($gTilbud->tilbudsData);
                $tilbud_id = DB::table('tilbudnew')
                                ->insertgetid(array(
                                                    'id' => $gTilbud->id,
                                                    'company_id' => isset($gTilbud->company_id)?$gTilbud->company_id:0,
                                                    'kundeid' => isset($gTilbud->kundeid)?$gTilbud->kundeid:0,
                                                    'tilbudOprettet' => isset($gTilbud->tilbudOprettet)?$gTilbud->tilbudOprettet:0,
                                                    'tilbudRettet' => isset($gTilbud->tilbudRettet)?$gTilbud->tilbudRettet:0,
                                                    'titel' => isset($gTilbud->titel)?$gTilbud->titel:'',
                                                    'tilbud_number' => isset($gTilbud->tilbud_number)?$gTilbud->tilbud_number:0,
                                                    'status' => isset($gTilbud->status)?$gTilbud->status:'',
                                                    'firma' => isset($tilbudsData->firma)?$tilbudsData->firma:'',
                                                    'cvr' => isset($tilbudsData->cvr)?$tilbudsData->cvr:'',
                                                    'adresse' => isset($tilbudsData->adresse)?$tilbudsData->adresse:'',
                                                    'postnummer' => isset($tilbudsData->postnummer)?$tilbudsData->postnummer:'',
                                                    'by' => isset($tilbudsData->by)?$tilbudsData->by:'',
                                                    'telefon' => isset($tilbudsData->telefon)?$tilbudsData->telefon:'',
                                                    'email' => isset($tilbudsData->email)?$tilbudsData->email:'',
                                                    'kontaktperson' => isset($tilbudsData->kontaktperson)?$tilbudsData->kontaktperson:'',
                                                    'kundeNewOrOld' => isset($tilbudsData->kundeNewOrOld)?$tilbudsData->kundeNewOrOld:'',
                                                    'jstatus' => isset($tilbudsData->status)?$tilbudsData->status:'',
                                                    'lokalerValue' => isset($tilbudsData->txtLokalerValue)?json_encode($tilbudsData->txtLokalerValue):'',
                                                    'ren_hverdag' => isset($tilbudsData->ren_hverdag)?$tilbudsData->ren_hverdag:'',
                                                    'dato' => isset($tilbudsData->dato)?date('Y-m-d', strtotime($tilbudsData->dato)):NULL,
                                                    'timeloen' => isset($tilbudsData->timeloen)?$tilbudsData->timeloen:'',
                                                    'materiale' => isset($tilbudsData->materiale)?$tilbudsData->materiale:'',
                                                    'loentillaeg' => isset($tilbudsData->loentillaeg)?$tilbudsData->loentillaeg:'',
                                                    'medarbjeder' => isset($tilbudsData->medarbjeder)?$tilbudsData->medarbjeder:'',
                                                    'aften' => isset($tilbudsData->aften)?$tilbudsData->aften:'',
                                                    'nat' => isset($tilbudsData->nat)?$tilbudsData->nat:'',
                                                    'weekend' => isset($tilbudsData->weekend)?$tilbudsData->weekend:'',
                                                    'lokalerSorted' => isset($tilbudsData->lokalerSorted)?$tilbudsData->lokalerSorted:'',
                                                    'extraTime' => isset($tilbudsData->extraTime)?$tilbudsData->extraTime:'',
                                                    'extraTimeNote' => isset($tilbudsData->extraTimeNote)?$tilbudsData->extraTimeNote:'',
                                                    'extraWalking' => isset($tilbudsData->extraWalking)?$tilbudsData->extraWalking:'',
                                                    'extraWalkingNote' => isset($tilbudsData->extraWalkingNote)?$tilbudsData->extraWalkingNote:'',
                                                    'extraKoersel' => isset($tilbudsData->extraKoersel)?$tilbudsData->extraKoersel:'',
                                                    'extraKoerselNote' => isset($tilbudsData->extraKoerselNote)?$tilbudsData->extraKoerselNote:'',
                                                    'extraRent' => isset($tilbudsData->extraRent)?$tilbudsData->extraRent:'',
                                                    'extraRentNote' => isset($tilbudsData->extraRentNote)?$tilbudsData->extraRentNote:'',
                                                    'extraOevrige' => isset($tilbudsData->extraOevrige)?$tilbudsData->extraOevrige:'',
                                                    'extraOevrigeNote' => isset($tilbudsData->extraOevrigeNote)?$tilbudsData->extraOevrigeNote:'',
                                                    'extraPeriod' => isset($tilbudsData->extraPeriod)?$tilbudsData->extraPeriod:'',
                                                    'extraPeriodNote' => isset($tilbudsData->extraPeriodNote)?$tilbudsData->extraPeriodNote:'',
                                                    'extraHoved' => isset($tilbudsData->extraHoved)?$tilbudsData->extraHoved:'',
                                                    'extraHovedNote' => isset($tilbudsData->extraHovedNote)?$tilbudsData->extraHovedNote:'',
                                                    'calculatedtimeHour' => isset($tilbudsData->calculatedtimeHour)?$tilbudsData->calculatedtimeHour:'',
                                                    'calculatedtimeMin' => isset($tilbudsData->calculatedtimeMin)?$tilbudsData->calculatedtimeMin:'',
                                                    'timeBonusAften' => isset($tilbudsData->timeBonusAften)?$tilbudsData->timeBonusAften:'',
                                                    'timeBonusNat' => isset($tilbudsData->timeBonusNat)?$tilbudsData->timeBonusNat:'',
                                                    'timeBonusWeekend' => isset($tilbudsData->timeBonusWeekend)?$tilbudsData->timeBonusWeekend:'',
                                                    'calculatedprice' => isset($tilbudsData->calculatedprice)?$tilbudsData->calculatedprice:'',
                                                    'skabelon' => isset($tilbudsData->skabelon)?$tilbudsData->skabelon:'',
                                                    'dokumenterSorted' => isset($tilbudsData->dokumenterSorted)?$tilbudsData->dokumenterSorted:'',
                                                    'priceNormal' => isset($tilbudsData->priceNormal)?$tilbudsData->priceNormal:'',
                                                    'priceVindueIndvendige' => isset($tilbudsData->priceVindueIndvendige)?$tilbudsData->priceVindueIndvendige:'',
                                                    'priceVindueUdvendige' => isset($tilbudsData->priceVindueUdvendige)?$tilbudsData->priceVindueUdvendige:'',
                                                    'priceVindueInterne' => isset($tilbudsData->priceVindueInterne)?$tilbudsData->priceVindueInterne:'',
                                                    'priceVindueAfrensning' => isset($tilbudsData->priceVindueAfrensning)?$tilbudsData->priceVindueAfrensning:'',
                                                    'priceVindueAndet' => isset($tilbudsData->priceVindueAndet)?$tilbudsData->priceVindueAndet:'',
                                                    'priceGulv' => isset($tilbudsData->priceGulv)?$tilbudsData->priceGulv:'',
                                                    'submit' => isset($tilbudsData->submit)?$tilbudsData->submit:'',
                                                    'extraVindueFortjeneste' => isset($tilbudsData->extraVindueFortjeneste)?$tilbudsData->extraVindueFortjeneste:'',
                                                    'extraVindueIndvendige' => isset($tilbudsData->extraVindueIndvendige)?$tilbudsData->extraVindueIndvendige:'',
                                                    'extraVindueIndvendigecalculatedprice' => isset($tilbudsData->extraVindueIndvendigecalculatedprice)?$tilbudsData->extraVindueIndvendigecalculatedprice:'',
                                                    'extraVindueUdvendige' => isset($tilbudsData->extraVindueUdvendige)?$tilbudsData->extraVindueUdvendige:'',
                                                    'extraVindueUdvendigecalculatedprice' => isset($tilbudsData->extraVindueUdvendigecalculatedprice)?$tilbudsData->extraVindueUdvendigecalculatedprice:'',
                                                    'extraVindueInterne' => isset($tilbudsData->extraVindueInterne)?$tilbudsData->extraVindueInterne:'',
                                                    'extraVindueInternecalculatedprice' => isset($tilbudsData->extraVindueInternecalculatedprice)?$tilbudsData->extraVindueInternecalculatedprice:'',
                                                    'extraVindueAfrensning' => isset($tilbudsData->extraVindueAfrensning)?$tilbudsData->extraVindueAfrensning:'',
                                                    'extraVindueAfrensningcalculatedprice' => isset($tilbudsData->extraVindueAfrensningcalculatedprice)?$tilbudsData->extraVindueAfrensningcalculatedprice:'',
                                                    'extraVindueAndet' => isset($tilbudsData->extraVindueAndet)?$tilbudsData->extraVindueAndet:'',
                                                    'extraVindueAndetcalculatedprice' => isset($tilbudsData->extraVindueAndetcalculatedprice)?$tilbudsData->extraVindueAndetcalculatedprice:'',
                                                    'extraGulvPolish' => isset($tilbudsData->extraGulvPolish)?$tilbudsData->extraGulvPolish:'',
                                                    'extraGulvOliering' => isset($tilbudsData->extraGulvOliering)?$tilbudsData->extraGulvOliering:'',
                                                    'extraGulvOpskuring' => isset($tilbudsData->extraGulvOpskuring)?$tilbudsData->extraGulvOpskuring:'',
                                                    'extraGulvPolering' => isset($tilbudsData->extraGulvPolering)?$tilbudsData->extraGulvPolering:'',
                                                    'extraGulvAfrensning' => isset($tilbudsData->extraGulvAfrensning)?$tilbudsData->extraGulvAfrensning:'',
                                                    'extraGulvFortjeneste' => isset($tilbudsData->extraGulvFortjeneste)?$tilbudsData->extraGulvFortjeneste:'',
                                                    'calculatedpriceGulv' => isset($tilbudsData->calculatedpriceGulv)?$tilbudsData->calculatedpriceGulv:''
                                                ));
                foreach($tilbudsData->lokalebetegnelse as $k=>$lokalebetegnelse)
                {
                    DB::table('tilbudnew_lokaletype')
                        ->insert(array(
                                        'tilbudid' => $gTilbud->id,
                                        'fieldid' => $k,
                                        'lokalebetegnelse' => (isset($lokalebetegnelse)?$lokalebetegnelse:NULL),
                                        'lokalebetegnelse_trans' => isset($tilbudsData->lokalebetegnelse_trans->$k)?$tilbudsData->lokalebetegnelse_trans->$k:NULL,
                                        'lokaletype' => isset($tilbudsData->lokaletype->$k)?$tilbudsData->lokaletype->$k:0,
                                        'kvm' => !empty($tilbudsData->kvm->$k)?$tilbudsData->kvm->$k:'0,00',
                                        'hverdag' => isset($tilbudsData->hverdag->$k)?$tilbudsData->hverdag->$k:NULL,
                                        'procent' => isset($tilbudsData->procent->$k)?$tilbudsData->procent->$k:0,
                                        'floortype' => isset($tilbudsData->floortype->$k)?$tilbudsData->floortype->$k:NULL,
                                        'floorcode' => isset($tilbudsData->floorcode->$k)?$tilbudsData->floorcode->$k:NULL,
                                        'sideskift' => isset($tilbudsData->sideskift_val->$k)?$tilbudsData->sideskift_val->$k:NULL,
                                        'bemaerkning' => isset($tilbudsData->bemaerkning->$k)?$tilbudsData->bemaerkning->$k:NULL,
                                        'bemaerkning_trans' => isset($tilbudsData->bemaerkning_trans->$k)?$tilbudsData->bemaerkning_trans->$k:NULL
                                ));
                }
            }
            return Redirect::to('tilbud/runscript/'.$start);

        }
        else 
        {
            die('The process has been completed');
        }
    }

    public function saveTilbudLokaleType(Request $request)
    {
        $input = array();
        $input = $request->input();
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die('<br>Stop 222');
        $match = 0;
        $lokalerVals = @$input['lokalerVal'];
        if(isset($input['lokalerId']) && is_array($input['lokalerId']) && count($input['lokalerId']) > 0)
        {
            foreach(@$input['lokalerId'] AS $i=>$lokalerId)
            {
                if($lokalerId == @$input['lokaletype'])
                {
                    $match++;
                    break;	
                }
            }
        }

        // die('$match ==== '.$match);

        if($match > 0)
        {
            echo 'C__'.@$input['lokaletypeValue'];
        }
        else
        {
            $lokaler = DB::table('setting_lokaler')
                            ->where('id', '=', @$input['lokaletype'])
                            ->orderby('lokale_navn','ASC')
                            ->first();
            $lokale_navn = $lokaler->lokale_navn;
            $txtLokalerId = '';
            $txtLokalerValue = '';
			$txtLokalerId = isset($input['txtLokalerId'])?$input['txtLokalerId']:'';
            $txtLokalerValue = isset($input['txtLokalerValue'])?$input['txtLokalerValue']:'';
            // echo "<pre>";
            // print_r($lokaler);
            // echo "</pre>";
            echo 'Y__<input type="hidden" name="txtLokalerType[]" id="txtLokalerType_'.$input['lokaletype'].'" class="form-control" value="'.@$input['lokaletype'].'::'.$input['lokaletypeValue'].'"><input type="hidden" name="txtLokalerId['.@$input['lokaletype'].']" id="txtLokalerId_'.@$input['lokaletype'].'" class="form-control" value="'.@$input['lokaletype'].'"><input type="hidden" name="txtLokalerValue['.@$input['lokaletype'].']" id="txtLokalerValue_'.$input['lokaletype'].'" class="form-control" lokaletype="local" value="'.$input['lokaletypeValue'].'">';
        }
    }

    public function saveTilbudProgramCode(Request $request)
    {
        $input = array();
        $input = $request->input();
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die('<br>Stop 222');
        $match = 0;
        $program = $input['program'];
        $lokalerProgramCodes = @$input['lokalerProgramCode'];
        if(isset($input['lokalerId2']) && is_array($input['lokalerId2']) && count($input['lokalerId2']) > 0)
        {
            foreach(@$input['lokalerId2'] AS $i=>$lokalerId)
            {
                if($lokalerId == @$input['lokaletype2'])
                {
                    $match++;
                    break;	
                }
            }
        }

        // die('$match ==== '.$match);

        if($match > 0)
        {
            echo 'C__'.@$program;
        }
        else
        {
            $lokaler = DB::table('setting_lokaler')
                            ->where('id', '=', @$input['lokaletype2'])
                            ->orderby('lokale_navn','ASC')
                            ->first();
            $lokale_navn = $lokaler->lokale_navn;
            $txtLokalerId = '';
            $txtLokalerValue = '';
            $txtLokalerId = isset($input['txtLokalerId2'])?$input['txtLokalerId2']:'';
            $txtProgramCode = isset($input['txtProgramCode'])?$input['txtProgramCode']:'';
            // echo "<pre>";
            // print_r($lokaler);
            // echo "</pre>";
            echo 'Y__<input type="hidden" name="txtLokalerType2[]" id="txtLokalerType2_'.@$input['lokaletype2'].'" class="form-control" value="'.@$input['lokaletype2'].'::'.$input['program'].'"><input type="hidden" name="txtLokalerId2['.@$input['lokaletype2'].']" id="txtLokalerId2_'.@$input['lokaletype2'].'" class="form-control" value="'.@$input['lokaletype2'].'"><input type="hidden" name="txtProgramCode['.@$input['lokaletype2'].']" id="txtProgramCode_'.$input['lokaletype2'].'" class="form-control" lokaletype2="local" value="'.@$program.'">';
        }
    }

    public function getLokaleTypeandVal(Request $request)
    {
        $input = $frmLokalerValue = array();
        $input = $request->input();
        $frmLokalerValue = $input['txtLokalerValue'];
        
        
        if(!empty($input['lokaletype_selected_val']))
				$frm_lokaletype_selected_val = $input['lokaletype_selected_val'];
			else
				$frm_lokaletype_selected_val = ''; 

        $data = '<option value="">V&#230;lg lokaletype</option>';
        $lokaletyper = DB::table('setting_lokaler')->orderby('lokale_navn','ASC')->get();
        foreach($lokaletyper as $l)
        {
            $set = json_decode($l->regler_json);
            // if($set->hurtig == 1)
            // {
                if(!empty($frmLokalerValue[$l->id]))
                {
                    $lokaletypeVal = $frmLokalerValue[$l->id];
                }
                else
                    $lokaletypeVal = 100;
                if(!empty($frm_lokaletype_selected_val) && $frm_lokaletype_selected_val == $l->id)
                {
                    $data .= '<option value="'.$l->id.'" selected>'.$l->lokale_navn.' ('.$lokaletypeVal.'%)</option>';
                }
                else 
                {
                    $data .= '<option value="'.$l->id.'">'.$l->lokale_navn.' ('.$lokaletypeVal.'%)</option>';
                }
            // }
        }
        echo $data;
        die();
    }
    public function retTilbud(Request $request, $id)
    {
        $input = array();
        $input = @$request->post();

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.c_cvr',
                                        'companies.c_email',
                                        'companies.c_phone',
                                        'companies.member_ship',
                                        'companies.c_city',
                                        'companies.c_zip',
                                        'companies.c_adress',
                                        'companies.tilbud_number',
                                        'companies.setting_payment',
                                        'companies.c_modul_basisydelse'));

        if($fetchCompany->member_ship == 'pro')
        {
            $input['basisydelse1_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse1_txt']));
            $input['basisydelse2_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse2_txt']));
            $input['basisydelse3_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse3_txt']));
        }
        else
        {
            $input['basisydelse1_txt'] = 0;
            $input['basisydelse2_txt'] = 0;
            $input['basisydelse3_txt'] = 0;    
        }
        if(isset($input['lokalebetegnelse']))
        {
            foreach($input['lokalebetegnelse'] as $k=>$post_lokalebetegnelse)
            {
                $input['lokalebetegnelse'][$k] = str_replace("'","`",$post_lokalebetegnelse);
            }
        }
        if(isset($input['lokalebetegnelse_trans']))
        {
            foreach($input['lokalebetegnelse_trans'] as $k=>$post_lokalebetegnelse_trans)
            {
                $input['lokalebetegnelse_trans'][$k] = str_replace("'","`",$post_lokalebetegnelse_trans);
            }
        }
        if(isset($input['bemaerkning']))
        {
            foreach($input['bemaerkning'] as $k=>$post_bemaerkning)
            {
                $input['bemaerkning'][$k] = str_replace("'","`",$post_bemaerkning);
            }
        }
        if(isset($input['bemaerkning_trans']))
        {
            foreach($input['bemaerkning_trans'] as $k=>$post_bemaerkning_trans)
            {
                $input['bemaerkning_trans'][$k] = str_replace("'","`",$post_bemaerkning_trans);
            }
        }
        
        $tilbud = DB::table('tilbud')->where('id', '=', @$id)->where('kundeid', '!=', 0)->first();
        if($fetchCompany->member_ship == 'pro')
        {
            if(!empty($input['txtLokalerValue']))
            {
                $defaultLokaleVal = @$input['txtLokalerValue'];
            }
            else 
            {
                $defaultLokaleVal = '';
            }
        }
        $oldOffer = DB::table('tilbud')->where('id','=',@$id)->first(array('tilbudsData'));
        $data = json_decode(@$tilbud->tilbudsData);
        if(@$input["skabelon"] == "premium" || @$input["skabelon"] == "basis")
        {
            $skabelon = DB::table('skabeloner')
                            ->where('titel','=',@$input["skabelon"])
                            ->where('company_id','=',0)
                            ->where('dato','=',0)
                            ->orderby('id','DESC')
                            ->first(array('indhold','titel','custom_template','type'));
            $custom_template	=	0;
            $selected_template=@$input["skabelon"];
            $relation	=	0;
        }
        else
        {
            $skabelon = DB::table('skabeloner')
                            ->where('id','=',@$input["skabelon"])
                            ->where('company_id','=',@$fetchCompany->id)
                            ->orderby('id','DESC')
                            ->first(array('indhold','titel','custom_template','type'));
            $selected_template=@$skabelon->titel;
            if(@$skabelon->custom_template!=3)
            {
                if(@$skabelon->custom_template==1)
                {
                    $relation			=	1;
                    $custom_template	=	1;
                }
                else
                {
                    $relation			=	0;
                    $custom_template	=	0;
                }
            }
            else
            {
                $relation			=	3;
                $custom_template	=	3;
            }
        }

        if(@$input['old_template_selected']==@$input['new_template_selected'])
        {
            DB::table('skabeloner')
                ->where('company_id','=',@$fetchCompany->id)
                ->where('titel','=',@$id)
                ->update(array(
                    'template' => @$selected_template,
                    'relation' => @$relation,
                    'custom_template'	=> @$custom_template,
                    'type' => @$skabelon->type
                ));
        }
        else
        {
            DB::table('skabeloner')
                ->where('company_id','=',@$fetchCompany->id)
                ->where('titel','=',@$id)
                ->update(array(
                    'template'	=> @$selected_template,
                    'indhold'	=> @$skabelon->indhold,
                    'relation'	=> @$relation,
                    'custom_template'	=> @$custom_template,
                    'type' => @$skabelon->type
                ));
        }
        $datoExplode = explode("-",@$input["dato"]);
        //Opdater database
        if($fetchCompany->member_ship == 'pro')
        {
            $input['defaultLokaleProcent'] = @$defaultLokaleVal;
        }
        $offerId = DB::table('tilbud')
                        ->where('id','=',@$id)
                        ->where('company_id','=',@$fetchCompany->id)
                        ->update(array(
                                            'kundeid' => @$input["kunde"],
                                            'tilbudRettet' => time(),
                                            'tilbudOprettet' => mktime(0,0, 0, @$datoExplode[1], @$datoExplode[0], @$datoExplode[2]),
                                            'titel' => @$input["titel"],
                                            'status' => @$input["status"],
                                            'tilbudsData' => json_encode(@$input),
                                        ));
        return Redirect::to('tilbud/tekst/'.@$id);
    }
    /*public function opretTilbud(Request $request)
    {
        $input = array();
        $input = $request->post();
        // echo $input["kundeNewOrOld"];
        // die();
        if(isset($input['lokalebetegnelse']))
        {
            foreach($input['lokalebetegnelse'] as $k=>$post_lokalebetegnelse)
            {
                $input['lokalebetegnelse'][$k] = str_replace("'","`",$post_lokalebetegnelse);
            }
        }
        if(isset($input['lokalebetegnelse_trans']))
        {
            foreach($input['lokalebetegnelse_trans'] as $k=>$post_lokalebetegnelse_trans)
            {
                $input['lokalebetegnelse_trans'][$k] = str_replace("'","`",$post_lokalebetegnelse_trans);
            }
        }
        if(isset($input['bemaerkning']))
        {
            foreach($input['bemaerkning'] as $k=>$post_bemaerkning)
            {
                $input['bemaerkning'][$k] = str_replace("'","`",$post_bemaerkning);
            }
        }
        if(isset($input['bemaerkning_trans']))
        {
            foreach($input['bemaerkning_trans'] as $k=>$post_bemaerkning_trans)
            {
                $input['bemaerkning_trans'][$k] = str_replace("'","`",$post_bemaerkning_trans);
            }
        }

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.c_cvr',
                                        'companies.c_email',
                                        'companies.c_phone',
                                        'companies.member_ship',
                                        'companies.c_city',
                                        'companies.c_zip',
                                        'companies.c_adress',
                                        'companies.tilbud_number',
                                        'companies.setting_payment'));
        if($this->has_access('is_admin'))
        {
            if($fetchCompany->member_ship == 'pro')
            {
                $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
            }
            DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                array(
                    'tilbud_number' => $fetchCompany->tilbud_number+1));

            if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
            {
                $selected_template=$input["skabelon"];
            }
            else
            {
                $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                $selected_template=$skabelon->titel;
            }
            if($input["kundeNewOrOld"] == "kundeOld")
            {
                if(isset($input["kunde"]))
                    $kunde = $input["kunde"];
                else 
                    $kunde = 0;
                
            }
            else
            {
                
                

                $verify_kunder = 0;

                if($this->has_access('is_admin'))
                {
                    $verify_kunder = 1;
                }
                else
                {
                    //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                    if($fetchCompany->member_ship == "pro")
                    {
                        $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                        
                        if(!empty($subs))
                            $verify_kunder = 1;
                    }
                    else
                    {
                        //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                        //	CHECKING BY TABLE COUNT
                        //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                        $kunder_count = DB::table('kunder')
                                            ->where('company_id', '=', $fetchCompany->id)
                                            ->count();
                        
                        if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            
                            //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                            $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                            // echo $verify;
                            // die();
                        
                            if(!empty($verify))
                            {
                                $verify_kunder = 1;
                            }
                        }
                    }
                }

                if($verify_kunder == 1)
                {
                    $kunde = DB::table('kunder')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'navn' => $input["firma"],
                        'cvr' => $input["cvr"],
                        'adresse' => $input["adresse"],
                        'postnummer' => $input["postnummer"],
                        'by' => $input["by"],
                        'telefon' => $input["telefon"],
                        'email' => $input["email"],
                        'opretet_tid' => time(),
                        'seneste_aktivitet' => time(),
                        'deaktiveret' => 0,
                        'mobiltelefon' => '',
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                    ));

                    //Se om der skal oprettes kontakt person
                    //kontaktperson
                    if(strlen($input["kontaktperson"]) >= 1)
                    {
                        DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                    }
                }
                else
                {
                    return Redirect::to('kunder/subscribe?e=2')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
                }
            }

            
            
            $titel =  $input["titel"];
            $status =  $input["status"];

            $datoExplode = explode("-",$input["dato"]);
            if($fetchCompany->member_ship == 'pro')
            {
                $input['defaultLokaleProcent'] = $defaultLokaleVal;
            }
            unset($input['_token']);
            $offerId = DB::table('tilbud')->insertGetId(array(
                'company_id' => $fetchCompany->id,
                'kundeid' => $kunde,
                'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                'tilbudRettet' => time(),
                'titel' => $titel,
                'status' => $status,
                'tilbud_number' => $fetchCompany->tilbud_number+1,
                'tilbudsData' => json_encode($input),
                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
            ));
            
            if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
            {
                $skabelon = DB::table('skabeloner')
                                ->where('titel','=',$input["skabelon"])
                                ->where('company_id','=',0)
                                ->orderby('id','ASC')
                                ->first(array('id','indhold','custom_template','type'));

            }
            else 
            {
                $skabelon = DB::table('skabeloner')
                                ->where('id','=',$input["skabelon"])
                                ->orderby('id','DESC')
                                ->first(array('id','indhold','titel','custom_template','type'));
            }
            
            DB::table('skabeloner')->insert(array(
                'company_id' => $fetchCompany->id,
                'dato' => 0,
                'titel' => $offerId,
                'template' => $selected_template,
                'custom_template'=>$skabelon->custom_template,
                'type' => $skabelon->type,
                'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                'indhold' => $skabelon->indhold,
                'assign' => ''
            ));
            
            return Redirect::to('tilbud/tekst/'.$offerId);
        }
        else
        {
            //	IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
            if($fetchCompany->member_ship == "pro")
            {
                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                
                if(!empty($subs))
                {
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                    }
                    DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                        array(
                            'tilbud_number' => $fetchCompany->tilbud_number+1));


                    if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                    {
                        $selected_template=$input["skabelon"];
                    }
                    else
                    {
                        $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                        $selected_template=$skabelon->titel;
                    }
                    if($input["kundeNewOrOld"] == "kundeOld")
                    {
                        if(isset($input["kunde"]))
                            $kunde = $input["kunde"];
                        else 
                            $kunde = 0;
                        
                    }
                    else
                    {
                        $verify_kunder = 0;

                        if($this->has_access('is_admin'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //	CHECKING BY TABLE COUNT
                                //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                    // echo $verify;
                                    // die();
                                
                                    if(!empty($verify))
                                    {
                                        $verify_kunder = 1;
                                    }
                                }
                            }
                        }

                        if($verify_kunder == 1)
                        {

                            $kunde = DB::table('kunder')->insertGetId(array(
                                'company_id' => $fetchCompany->id,
                                'navn' => $input["firma"],
                                'cvr' => $input["cvr"],
                                'adresse' => $input["adresse"],
                                'postnummer' => $input["postnummer"],
                                'by' => $input["by"],
                                'telefon' => $input["telefon"],
                                'email' => $input["email"],
                                'opretet_tid' => time(),
                                'seneste_aktivitet' => time(),
                                'deaktiveret' => 0,
                                'mobiltelefon' => '',
                                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                            ));

                            //Se om der skal oprettes kontakt person
                            //kontaktperson
                            if(strlen($input["kontaktperson"]) >= 1)
                            {
                                DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                            }
                        }
                        else
                        {
                            return Redirect::to('kunder/subscribe?e=2')
                                    ->with( 'company', $fetchCompany )
                                    ->with( 'user_email', Auth::user()->email )
                                    ->with( 'warning', 'You do not have any Subscription or Quota' );
                        }
                    }

                    
                    
                    $titel =  $input["titel"];
                    $status =  $input["status"];

                    $datoExplode = explode("-",$input["dato"]);
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $input['defaultLokaleProcent'] = $defaultLokaleVal;
                    }
                    unset($input['_token']);
                    $offerId = DB::table('tilbud')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'kundeid' => $kunde,
                        'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                        'tilbudRettet' => time(),
                        'titel' => $titel,
                        'status' => $status,
                        'tilbud_number' => $fetchCompany->tilbud_number+1,
                        'tilbudsData' => json_encode($input),
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                    ));
                    
                    if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('titel','=',$input["skabelon"])
                                        ->where('company_id','=',0)
                                        ->orderby('id','ASC')
                                        ->first(array('id','indhold','custom_template','type'));

                    }
                    else 
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('id','=',$input["skabelon"])
                                        ->orderby('id','DESC')
                                        ->first(array('id','indhold','titel','custom_template','type'));
                    }
                    
                    DB::table('skabeloner')->insert(array(
                        'company_id' => $fetchCompany->id,
                        'dato' => 0,
                        'titel' => $offerId,
                        'template' => $selected_template,
                        'custom_template'=>$skabelon->custom_template,
                        'type' => $skabelon->type,
                        'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                        'indhold' => $skabelon->indhold,
                        'assign' => ''
                    ));
                    if($offerId)
                    {
                        return Redirect::to('tilbud/tekst/'.$offerId);
                    }
                }
            }
            else
            {
                // die('333333333333333333333333333333');
                //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
				//	CHECKING BY TABLE COUNT
				//	IF COMPANY CREATE ANY TILBUD AS PER REQUIREMENTS
                $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                $tilbud_count = DB::table('tilbud')
                                    ->where('company_id', '=', $fetchCompany->id)
                                    ->where('tilbudRettet', '>', $month_start_datetime)
                                    ->where('tilbudRettet', '<', $month_end_datetime)
                                    ->count();

                if($tilbud_count < Config::get('stripe.company_monthly_tilbud_limit'))
                {
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                    }
                    DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                        array(
                  

                    if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                    {
                        $selected_template=$input["skabelon"];
                    }
                    else
                    {
                        $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                        $selected_template=$skabelon->titel;
                    }
                    if($input["kundeNewOrOld"] == "kundeOld")
                    {
                        if(isset($input["kunde"]))
                            $kunde = $input["kunde"];
                        else 
                            $kunde = 0;
                        
                    }
                    else
                    {
                        
                        $verify_kunder = 0;

                        if($this->has_access('is_admin'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //	CHECKING BY TABLE COUNT
                                //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                    // echo $verify;
                                    // die();
                                
                                    if(!empty($verify))
                                    {
                                        $verify_kunder = 1;
                                    }
                                }
                            }
                        }
        
                        if($verify_kunder == 1)
                        {

                            $kunde = DB::table('kunder')->insertGetId(array(
                                'company_id' => $fetchCompany->id,
                                'navn' => $input["firma"],
                                'cvr' => $input["cvr"],
                                'adresse' => $input["adresse"],
                                'postnummer' => $input["postnummer"],
                                'by' => $input["by"],
                                'telefon' => $input["telefon"],
                                'email' => $input["email"],
                                'opretet_tid' => time(),
                                'seneste_aktivitet' => time(),
                                'deaktiveret' => 0,
                                'mobiltelefon' => '',
                                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                            ));

                            //Se om der skal oprettes kontakt person
                            //kontaktperson
                            if(strlen($input["kontaktperson"]) >= 1)
                            {
                                DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                            }
                        }
                        else
                        {
                            return Redirect::to('kunder/subscribe?e=2')
                                    ->with( 'company', $fetchCompany )
                                    ->with( 'user_email', Auth::user()->email )
                                    ->with( 'warning', 'You do not have any Subscription or Quota' );
                        }
                    }

                    
                    
                    $titel =  $input["titel"];
                    $status =  $input["status"];

                    $datoExplode = explode("-",$input["dato"]);
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $input['defaultLokaleProcent'] = $defaultLokaleVal;
                    }
                    unset($input['_token']);
                    $offerId = DB::table('tilbud')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'kundeid' => $kunde,
                        'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                        'tilbudRettet' => time(),
                        'titel' => $titel,
                        'status' => $status,
                        'tilbud_number' => $fetchCompany->tilbud_number+1,
                        'tilbudsData' => json_encode($input),
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                    ));
                    
                    if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('titel','=',$input["skabelon"])
                                        ->where('company_id','=',0)
                                        ->orderby('id','ASC')
                                        ->first(array('id','indhold','custom_template','type'));

                    }
                    else 
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('id','=',$input["skabelon"])
                                        ->orderby('id','DESC')
                                        ->first(array('id','indhold','titel','custom_template','type'));
                    }
                    
                    DB::table('skabeloner')->insert(array(
                        'company_id' => $fetchCompany->id,
                        'dato' => 0,
                        'titel' => $offerId,
                        'template' => $selected_template,
                        'custom_template'=>$skabelon->custom_template,
                        'type' => $skabelon->type,
                        'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                        'indhold' => $skabelon->indhold,
                        'assign' => ''
                    ));

                    if($offerId)
                    {
                        return Redirect::to('tilbud/tekst/'.$offerId);
                    }
                }
                else
                {
                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');   
                    
                    //	IF PAYMENT EXIST
                    if(!empty($verify))
                    {
                        // $verify = current($verify);
                        if($fetchCompany->member_ship == 'pro')
                        {
                            $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                        }
                        DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                            array(
                                'tilbud_number' => $fetchCompany->tilbud_number+1));
                      

                        if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                        {
                            $selected_template=$input["skabelon"];
                        }
                        else
                        {
                            $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                            $selected_template=$skabelon->titel;
                        }
                        if($input["kundeNewOrOld"] == "kundeOld")
                        {
                            if(isset($input["kunde"]))
                                $kunde = $input["kunde"];
                            else 
                                $kunde = 0;
                            
                        }
                        else
                        {
                            $verify_kunder = 0;

                            if($this->has_access('is_admin'))
                            {
                                $verify_kunder = 1;
                            }
                            else
                            {
                                //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                                if($fetchCompany->member_ship == "pro")
                                {
                                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                    
                                    if(!empty($subs))
                                        $verify_kunder = 1;
                                }
                                else
                                {
                                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                    //	CHECKING BY TABLE COUNT
                                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                    $kunder_count = DB::table('kunder')
                                                        ->where('company_id', '=', $fetchCompany->id)
                                                        ->count();
                                    
                                    if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                    {
                                        $verify_kunder = 1;
                                    }
                                    else
                                    {
                                        
                                        //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                        // echo $verify;
                                        // die();
                                    
                                        if(!empty($verify))
                                        {
                                            $verify_kunder = 1;
                                        }
                                    }
                                }
                            }
            
                            if($verify_kunder == 1)
                            {

                                $kunde = DB::table('kunder')->insertGetId(array(
                                    'company_id' => $fetchCompany->id,
                                    'navn' => $input["firma"],
                                    'cvr' => $input["cvr"],
                                    'adresse' => $input["adresse"],
                                    'postnummer' => $input["postnummer"],
                                    'by' => $input["by"],
                                    'telefon' => $input["telefon"],
                                    'email' => $input["email"],
                                    'opretet_tid' => time(),
                                    'seneste_aktivitet' => time(),
                                    'deaktiveret' => 0,
                                    'mobiltelefon' => '',
                                    'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                                ));

                                //Se om der skal oprettes kontakt person
                                //kontaktperson
                                if(strlen($input["kontaktperson"]) >= 1)
                                {
                                    DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                                }
                            }
                            else
                            {
                                return Redirect::to('kunder/subscribe?e=2')
                                        ->with( 'company', $fetchCompany )
                                        ->with( 'user_email', Auth::user()->email )
                                        ->with( 'warning', 'You do not have any Subscription or Quota' );
                            }
                        }

                        
                        
                        $titel =  $input["titel"];
                        $status =  $input["status"];

                        $datoExplode = explode("-",$input["dato"]);
                        if($fetchCompany->member_ship == 'pro')
                        {
                            $input['defaultLokaleProcent'] = $defaultLokaleVal;
                        }
                        unset($input['_token']);
                        $offerId = DB::table('tilbud')->insertGetId(array(
                            'company_id' => $fetchCompany->id,
                            'kundeid' => $kunde,
                            'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                            'tilbudRettet' => time(),
                            'titel' => $titel,
                            'status' => $status,
                            'tilbud_number' => $fetchCompany->tilbud_number+1,
                            'tilbudsData' => json_encode($input),
                            'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                        ));
                        
                        if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                        {
                            $skabelon = DB::table('skabeloner')
                                            ->where('titel','=',$input["skabelon"])
                                            ->where('company_id','=',0)
                                            ->orderby('id','ASC')
                                            ->first(array('id','indhold','custom_template','type'));

                        }
                        else 
                        {
                            $skabelon = DB::table('skabeloner')
                                            ->where('id','=',$input["skabelon"])
                                            ->orderby('id','DESC')
                                            ->first(array('id','indhold','titel','custom_template','type'));
                        }
                        
                        DB::table('skabeloner')->insert(array(
                            'company_id' => $fetchCompany->id,
                            'dato' => 0,
                            'titel' => $offerId,
                            'template' => $selected_template,
                            'custom_template'=>$skabelon->custom_template,
                            'type' => $skabelon->type,
                            'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                            'indhold' => $skabelon->indhold,
                            'assign' => ''
                        ));
                        if($offerId && isset($offerId))
						{
                            $counter = $verify->usubs_tilbud_create - 1;
                            $filter = array( "usubs_tilbud_create" => $counter );
                            if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_dokument_create == 0 && $verify->usubs_skabelon_create == 0)
                            {
                                $filter['usubs_active'] = 0;
                            }

                            $update = DB::table('users_subscription')
                                            ->where('users_subscription.id', '=', $verify->id)
                                            ->update($filter);
                                            
                            return Redirect::to('tilbud/tekst/'.$offerId);                
                        }
                    }
                }
            }
        }
    }*/
    public function opretTilbud(Request $request)
    {
        $input = array();
        $input = $request->post();

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.c_cvr',
                                        'companies.c_email',
                                        'companies.c_phone',
                                        'companies.member_ship',
                                        'companies.c_city',
                                        'companies.c_zip',
                                        'companies.c_adress',
                                        'companies.tilbud_number',
                                        'companies.setting_payment',
                                        'companies.c_modul_basisydelse'));

        if($fetchCompany->member_ship == 'pro')
        {
            $input['basisydelse1_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse1_txt']));
            $input['basisydelse2_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse2_txt']));
            $input['basisydelse3_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse3_txt']));
        }
        else
        {
            $input['basisydelse1_txt'] = 0;
            $input['basisydelse2_txt'] = 0;
            $input['basisydelse3_txt'] = 0;    
        }
        // echo $input["kundeNewOrOld"];
        // die();
        if(isset($input['lokalebetegnelse']))
        {
            foreach($input['lokalebetegnelse'] as $k=>$post_lokalebetegnelse)
            {
                $input['lokalebetegnelse'][$k] = str_replace("'","`",$post_lokalebetegnelse);
            }
        }
        if(isset($input['lokalebetegnelse_trans']))
        {
            foreach($input['lokalebetegnelse_trans'] as $k=>$post_lokalebetegnelse_trans)
            {
                $input['lokalebetegnelse_trans'][$k] = str_replace("'","`",$post_lokalebetegnelse_trans);
            }
        }
        if(isset($input['bemaerkning']))
        {
            foreach($input['bemaerkning'] as $k=>$post_bemaerkning)
            {
                $input['bemaerkning'][$k] = str_replace("'","`",$post_bemaerkning);
            }
        }
        if(isset($input['bemaerkning_trans']))
        {
            foreach($input['bemaerkning_trans'] as $k=>$post_bemaerkning_trans)
            {
                $input['bemaerkning_trans'][$k] = str_replace("'","`",$post_bemaerkning_trans);
            }
        }

        
        if($this->has_access('is_admin'))
        {
            if($fetchCompany->member_ship == 'pro')
            {
                $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
            }
            DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                array(
                    'tilbud_number' => $fetchCompany->tilbud_number+1));
            /*
            * 1. Opret eller sæt kontakt ID
            * 2. Fjern ikke brugbare felter (fra kontakt)
            * 3. Tilføj til database ;)
            */

            if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
            {
                $selected_template=$input["skabelon"];
            }
            else
            {
                $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                $selected_template=$skabelon->titel;
            }
            if($input["kundeNewOrOld"] == "kundeOld")
            {
                if(isset($input["kunde"]))
                    $kunde = $input["kunde"];
                else 
                    $kunde = 0;
                
            }
            else
            {
                
                

                $verify_kunder = 0;

                if($this->has_access('is_admin'))
                {
                    $verify_kunder = 1;
                }
                else
                {
                    //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                    if($fetchCompany->member_ship == "pro")
                    {
                        $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                        
                        if(!empty($subs))
                            $verify_kunder = 1;
                    }
                    else
                    {
                        //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                        //	CHECKING BY TABLE COUNT
                        //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                        $kunder_count = DB::table('kunder')
                                            ->where('company_id', '=', $fetchCompany->id)
                                            ->count();
                        
                        if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            
                            //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                            $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                            // echo $verify;
                            // die();
                        
                            if(!empty($verify))
                            {
                                $verify_kunder = 1;
                            }
                        }
                    }
                }

                if($verify_kunder == 1)
                {
                    $kunde = DB::table('kunder')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'navn' => $input["firma"],
                        'cvr' => $input["cvr"],
                        'adresse' => $input["adresse"],
                        'postnummer' => $input["postnummer"],
                        'by' => $input["by"],
                        'telefon' => $input["telefon"],
                        'email' => $input["email"],
                        'opretet_tid' => time(),
                        'seneste_aktivitet' => time(),
                        'deaktiveret' => 0,
                        'mobiltelefon' => '',
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                    ));

                    //Se om der skal oprettes kontakt person
                    //kontaktperson
                    if(strlen($input["kontaktperson"]) >= 1)
                    {
                        DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                    }
					if($kunde)
                    {   
						$counter = $verify->usubs_kunde_create - 1;
						$filter = array( "usubs_kunde_create" => $counter );

						if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_dokument_create == 0 && $verify->usubs_skabelon_create == 0)
						{
							$filter['usubs_active'] = 0;
						}

						$update = DB::table('users_subscription')
											->where('users_subscription.id', '=', $verify->id)
											->update($filter);
					}
					
                }
                else
                {
                    return Redirect::to('kunder/subscribe?e=2')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
                }
            }

            
            
            $titel =  $input["titel"];
            $status =  $input["status"];

            $datoExplode = explode("-",$input["dato"]);
            if($fetchCompany->member_ship == 'pro')
            {
                $input['defaultLokaleProcent'] = $defaultLokaleVal;
            }
            unset($input['_token']);
            $offerId = DB::table('tilbud')->insertGetId(array(
                'company_id' => $fetchCompany->id,
                'kundeid' => $kunde,
                'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                'tilbudRettet' => time(),
                'titel' => $titel,
                'status' => $status,
                'tilbud_number' => $fetchCompany->tilbud_number+1,
                'tilbudsData' => json_encode($input),
                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
            ));
            
            if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
            {
                $skabelon = DB::table('skabeloner')
                                ->where('titel','=',$input["skabelon"])
                                ->where('company_id','=',0)
                                ->orderby('id','ASC')
                                ->first(array('id','indhold','custom_template','type'));

            }
            else 
            {
                $skabelon = DB::table('skabeloner')
                                ->where('id','=',$input["skabelon"])
                                ->orderby('id','DESC')
                                ->first(array('id','indhold','titel','custom_template','type'));
            }
            
            DB::table('skabeloner')->insert(array(
                'company_id' => $fetchCompany->id,
                'dato' => 0,
                'titel' => $offerId,
                'template' => $selected_template,
                'custom_template'=>$skabelon->custom_template,
                'type' => $skabelon->type,
                'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                'indhold' => $skabelon->indhold,
                'assign' => ''
            ));
            
            return Redirect::to('tilbud/tekst/'.$offerId);
        }
        else
        {
            //	IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
            if($fetchCompany->member_ship == "pro")
            {
                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                
                if(!empty($subs))
                {
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                    }
                    DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                        array(
                            'tilbud_number' => $fetchCompany->tilbud_number+1));
                    /*
                    * 1. Opret eller sæt kontakt ID
                    * 2. Fjern ikke brugbare felter (fra kontakt)
                    * 3. Tilføj til database ;)
                    */

                    if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                    {
                        $selected_template=$input["skabelon"];
                    }
                    else
                    {
                        $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                        $selected_template=$skabelon->titel;
                    }
                    if($input["kundeNewOrOld"] == "kundeOld")
                    {
                        if(isset($input["kunde"]))
                            $kunde = $input["kunde"];
                        else 
                            $kunde = 0;
                        
                    }
                    else
                    {
                        $verify_kunder = 0;

                        if($this->has_access('is_admin'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //	CHECKING BY TABLE COUNT
                                //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                    // echo $verify;
                                    // die();
                                
                                    if(!empty($verify))
                                    {
                                        $verify_kunder = 1;
                                    }
                                }
                            }
                        }

                        if($verify_kunder == 1)
                        {

                            $kunde = DB::table('kunder')->insertGetId(array(
                                'company_id' => $fetchCompany->id,
                                'navn' => $input["firma"],
                                'cvr' => $input["cvr"],
                                'adresse' => $input["adresse"],
                                'postnummer' => $input["postnummer"],
                                'by' => $input["by"],
                                'telefon' => $input["telefon"],
                                'email' => $input["email"],
                                'opretet_tid' => time(),
                                'seneste_aktivitet' => time(),
                                'deaktiveret' => 0,
                                'mobiltelefon' => '',
                                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                            ));

                            //Se om der skal oprettes kontakt person
                            //kontaktperson
                            if(strlen($input["kontaktperson"]) >= 1)
                            {
                                DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                            }
							if($kunde)
							{   
								$counter = $verify->usubs_kunde_create - 1;
								$filter = array( "usubs_kunde_create" => $counter );

								if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_dokument_create == 0 && $verify->usubs_skabelon_create == 0)
								{
									$filter['usubs_active'] = 0;
								}

								$update = DB::table('users_subscription')
													->where('users_subscription.id', '=', $verify->id)
													->update($filter);
							}
                        }
                        else
                        {
                            return Redirect::to('kunder/subscribe?e=2')
                                    ->with( 'company', $fetchCompany )
                                    ->with( 'user_email', Auth::user()->email )
                                    ->with( 'warning', 'You do not have any Subscription or Quota' );
                        }
                    }

                    
                    
                    $titel =  $input["titel"];
                    $status =  $input["status"];

                    $datoExplode = explode("-",$input["dato"]);
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $input['defaultLokaleProcent'] = $defaultLokaleVal;
                    }
                    unset($input['_token']);
                    $offerId = DB::table('tilbud')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'kundeid' => $kunde,
                        'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                        'tilbudRettet' => time(),
                        'titel' => $titel,
                        'status' => $status,
                        'tilbud_number' => $fetchCompany->tilbud_number+1,
                        'tilbudsData' => json_encode($input),
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                    ));
                    
                    if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('titel','=',$input["skabelon"])
                                        ->where('company_id','=',0)
                                        ->orderby('id','ASC')
                                        ->first(array('id','indhold','custom_template','type'));

                    }
                    else 
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('id','=',$input["skabelon"])
                                        ->orderby('id','DESC')
                                        ->first(array('id','indhold','titel','custom_template','type'));
                    }
                    
                    DB::table('skabeloner')->insert(array(
                        'company_id' => $fetchCompany->id,
                        'dato' => 0,
                        'titel' => $offerId,
                        'template' => $selected_template,
                        'custom_template'=>$skabelon->custom_template,
                        'type' => $skabelon->type,
                        'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                        'indhold' => $skabelon->indhold,
                        'assign' => ''
                    ));
                    if($offerId)
                    {
                        return Redirect::to('tilbud/tekst/'.$offerId);
                    }
                }
            }
            else
            {
                // die('333333333333333333333333333333');
                //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
				//	CHECKING BY TABLE COUNT
				//	IF COMPANY CREATE ANY TILBUD AS PER REQUIREMENTS
                $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                $tilbud_count = DB::table('tilbud')
                                    ->where('company_id', '=', $fetchCompany->id)
                                    ->where('tilbudRettet', '>', $month_start_datetime)
                                    ->where('tilbudRettet', '<', $month_end_datetime)
                                    ->count();

                if($tilbud_count < Config::get('stripe.company_monthly_tilbud_limit'))
                {
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                    }
                    DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                        array(
                            'tilbud_number' => $fetchCompany->tilbud_number+1));
                    /*
                    * 1. Opret eller sæt kontakt ID
                    * 2. Fjern ikke brugbare felter (fra kontakt)
                    * 3. Tilføj til database ;)
                    */

                    if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                    {
                        $selected_template=$input["skabelon"];
                    }
                    else
                    {
                        $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                        $selected_template=$skabelon->titel;
                    }
                    if($input["kundeNewOrOld"] == "kundeOld")
                    {
                        if(isset($input["kunde"]))
                            $kunde = $input["kunde"];
                        else 
                            $kunde = 0;
                        
                    }
                    else
                    {
                        
                        $verify_kunder = 0;

                        if($this->has_access('is_admin'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //	CHECKING BY TABLE COUNT
                                //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                    // echo $verify;
                                    // die();
                                
                                    if(!empty($verify))
                                    {
                                        $verify_kunder = 1;
                                    }
                                }
                            }
                        }
        
                        if($verify_kunder == 1)
                        {

                            $kunde = DB::table('kunder')->insertGetId(array(
                                'company_id' => $fetchCompany->id,
                                'navn' => $input["firma"],
                                'cvr' => $input["cvr"],
                                'adresse' => $input["adresse"],
                                'postnummer' => $input["postnummer"],
                                'by' => $input["by"],
                                'telefon' => $input["telefon"],
                                'email' => $input["email"],
                                'opretet_tid' => time(),
                                'seneste_aktivitet' => time(),
                                'deaktiveret' => 0,
                                'mobiltelefon' => '',
                                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                            ));

                            //Se om der skal oprettes kontakt person
                            //kontaktperson
                            if(strlen($input["kontaktperson"]) >= 1)
                            {
                                DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                            }
							if($kunde)
							{   
								$counter = $verify->usubs_kunde_create - 1;
								$filter = array( "usubs_kunde_create" => $counter );

								if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_dokument_create == 0 && $verify->usubs_skabelon_create == 0)
								{
									$filter['usubs_active'] = 0;
								}

								$update = DB::table('users_subscription')
												->where('users_subscription.id', '=', $verify->id)
												->update($filter);
							}
                        }
                        else
                        {
                            return Redirect::to('kunder/subscribe?e=2')
                                    ->with( 'company', $fetchCompany )
                                    ->with( 'user_email', Auth::user()->email )
                                    ->with( 'warning', 'You do not have any Subscription or Quota' );
                        }
                    }

                    
                    
                    $titel =  $input["titel"];
                    $status =  $input["status"];

                    $datoExplode = explode("-",$input["dato"]);
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $input['defaultLokaleProcent'] = $defaultLokaleVal;
                    }
                    unset($input['_token']);
                    $offerId = DB::table('tilbud')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'kundeid' => $kunde,
                        'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                        'tilbudRettet' => time(),
                        'titel' => $titel,
                        'status' => $status,
                        'tilbud_number' => $fetchCompany->tilbud_number+1,
                        'tilbudsData' => json_encode($input),
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                    ));
                    
                    if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('titel','=',$input["skabelon"])
                                        ->where('company_id','=',0)
                                        ->orderby('id','ASC')
                                        ->first(array('id','indhold','custom_template','type'));

                    }
                    else 
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('id','=',$input["skabelon"])
                                        ->orderby('id','DESC')
                                        ->first(array('id','indhold','titel','custom_template','type'));
                    }
                    
                    DB::table('skabeloner')->insert(array(
                        'company_id' => $fetchCompany->id,
                        'dato' => 0,
                        'titel' => $offerId,
                        'template' => $selected_template,
                        'custom_template'=>$skabelon->custom_template,
                        'type' => $skabelon->type,
                        'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                        'indhold' => $skabelon->indhold,
                        'assign' => ''
                    ));

                    if($offerId)
                    {
                        return Redirect::to('tilbud/tekst/'.$offerId);
                    }
                }
                else
                {
                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');   
                    
                    //	IF PAYMENT EXIST
                    if(!empty($verify))
                    {
                        // $verify = current($verify);
                        if($fetchCompany->member_ship == 'pro')
                        {
                            $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                        }
                        DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                            array(
                                'tilbud_number' => $fetchCompany->tilbud_number+1));
                        /*
                        * 1. Opret eller sæt kontakt ID
                        * 2. Fjern ikke brugbare felter (fra kontakt)
                        * 3. Tilføj til database ;)
                        */

                        if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                        {
                            $selected_template=$input["skabelon"];
                        }
                        else
                        {
                            $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                            $selected_template=$skabelon->titel;
                        }
                        if($input["kundeNewOrOld"] == "kundeOld")
                        {
                            if(isset($input["kunde"]))
                                $kunde = $input["kunde"];
                            else 
                                $kunde = 0;
                            
                        }
                        else
                        {
                            $verify_kunder = 0;

                            if($this->has_access('is_admin'))
                            {
                                $verify_kunder = 1;
                            }
                            else
                            {
                                //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                                if($fetchCompany->member_ship == "pro")
                                {
                                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                    
                                    if(!empty($subs))
                                        $verify_kunder = 1;
                                }
                                else
                                {
                                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                    //	CHECKING BY TABLE COUNT
                                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                    $kunder_count = DB::table('kunder')
                                                        ->where('company_id', '=', $fetchCompany->id)
                                                        ->count();
                                    
                                    if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                    {
                                        $verify_kunder = 1;
                                    }
                                    else
                                    {
                                        
                                        //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                        // echo $verify;
                                        // die();
                                    
                                        if(!empty($verify))
                                        {
                                            $verify_kunder = 1;
                                        }
                                    }
                                }
                            }
            
                            if($verify_kunder == 1)
                            {

                                $kunde = DB::table('kunder')->insertGetId(array(
                                    'company_id' => $fetchCompany->id,
                                    'navn' => $input["firma"],
                                    'cvr' => $input["cvr"],
                                    'adresse' => $input["adresse"],
                                    'postnummer' => $input["postnummer"],
                                    'by' => $input["by"],
                                    'telefon' => $input["telefon"],
                                    'email' => $input["email"],
                                    'opretet_tid' => time(),
                                    'seneste_aktivitet' => time(),
                                    'deaktiveret' => 0,
                                    'mobiltelefon' => '',
                                    'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                                ));

                                //Se om der skal oprettes kontakt person
                                //kontaktperson
                                if(strlen($input["kontaktperson"]) >= 1)
                                {
                                    DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                                }
								if($kunde)
								{   
									$counter = $verify->usubs_kunde_create - 1;
									$filter = array( "usubs_kunde_create" => $counter );

									if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_dokument_create == 0 && $verify->usubs_skabelon_create == 0)
									{
										$filter['usubs_active'] = 0;
									}

									$update = DB::table('users_subscription')
														->where('users_subscription.id', '=', $verify->id)
														->update($filter);
								}
                            }
                            else
                            {
                                return Redirect::to('kunder/subscribe?e=2')
                                        ->with( 'company', $fetchCompany )
                                        ->with( 'user_email', Auth::user()->email )
                                        ->with( 'warning', 'You do not have any Subscription or Quota' );
                            }
                        }

                        
                        
                        $titel =  $input["titel"];
                        $status =  $input["status"];

                        $datoExplode = explode("-",$input["dato"]);
                        if($fetchCompany->member_ship == 'pro')
                        {
                            $input['defaultLokaleProcent'] = $defaultLokaleVal;
                        }
                        unset($input['_token']);
                        $offerId = DB::table('tilbud')->insertGetId(array(
                            'company_id' => $fetchCompany->id,
                            'kundeid' => $kunde,
                            'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                            'tilbudRettet' => time(),
                            'titel' => $titel,
                            'status' => $status,
                            'tilbud_number' => $fetchCompany->tilbud_number+1,
                            'tilbudsData' => json_encode($input),
                            'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                        ));
                        
                        if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                        {
                            $skabelon = DB::table('skabeloner')
                                            ->where('titel','=',$input["skabelon"])
                                            ->where('company_id','=',0)
                                            ->orderby('id','ASC')
                                            ->first(array('id','indhold','custom_template','type'));

                        }
                        else 
                        {
                            $skabelon = DB::table('skabeloner')
                                            ->where('id','=',$input["skabelon"])
                                            ->orderby('id','DESC')
                                            ->first(array('id','indhold','titel','custom_template','type'));
                        }
                        
                        DB::table('skabeloner')->insert(array(
                            'company_id' => $fetchCompany->id,
                            'dato' => 0,
                            'titel' => $offerId,
                            'template' => $selected_template,
                            'custom_template'=>$skabelon->custom_template,
                            'type' => $skabelon->type,
                            'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                            'indhold' => $skabelon->indhold,
                            'assign' => ''
                        ));
                        if($offerId && isset($offerId))
						{
                            $counter = $verify->usubs_tilbud_create - 1;
                            $filter = array( "usubs_tilbud_create" => $counter );
                            if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_dokument_create == 0 && $verify->usubs_skabelon_create == 0)
                            {
                                $filter['usubs_active'] = 0;
                            }

                            $update = DB::table('users_subscription')
                                            ->where('users_subscription.id', '=', $verify->id)
                                            ->update($filter);
                            
                                            
                            return Redirect::to('tilbud/tekst/'.$offerId);                
                        }
                    }
                }
            }
        }
    }
    public static function getTemplateType($id)
    {
        // Search logic (same as before)
        if ($id == 'basis' || $id == 'premium') {

            $skabelon = DB::table('skabeloner')
                ->where('titel', $id)
                ->orderBy('id', 'ASC')
                ->first();

        } else {

            $skabelon = DB::table('skabeloner')
                ->where('id', $id)
                ->first();
        }

        if (!$skabelon) {
            return [
                'type' => 'rengo',
                'val'  => ''
            ];
        }

        // Mapping ALL cases + their val strings
        $map = [

            0 => [
                'type' => 'pre',
                'val'  => ''
            ],

            3 => [
                'type' => 'smp_new',
                'val'  => ''
            ],

            4 => [
                'type' => 'landsdaekkende_aftaler',
                'val'  => 'skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser'
            ],

            5 => [
                'type' => 'simpel',
                'val'  => 'skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_ydelser'
            ],

            6 => [
                'type' => 'udvidet',
                'val'  => 'skab_forside,skab_index,skab_intro,skab_profil,skab_rengoring,skab_service,skab_nservice,skab_eservice,skab_kviltest,skab_miljo,skab_personal,skab_ydelser'
            ],

            7 => [
                'type' => 'vinduespolering',
                'val'  => ''
            ],

            8 => [
                'type' => 'hovedrengoring',
                'val'  => ''
            ],

            9 => [
                'type' => 'gulv',
                'val'  => ''
            ],

            10 => [
                'type' => 'facility_service',
                'val'  => 'skab_forside,skab_index,skab_intro,skab_profil,skab_hotline2,skab_rengoring,skab_servicecenter,skab_hotline,skab_nservice,skab_hotline3,skab_serviceplanejendomsservice,skab_serviceplanvintertjeneste,skab_serviceaftalefacility,skab_kviltest,skab_miljo,skab_personal,skab_ydelser'
            ],

        ];

        return $map[$skabelon->relation] ?? [
            'type' => 'rengo',
            'val'  => ''
        ];
    }
    public function postTemplate(Request $request, $id)
    {
        $title_search=false;
        $id_search=false;
 
        if($id=='basis')
        {  
            $title_search=true;
        }
        elseif ($id=='premium') 
        { 
            $title_search=true;
        }
        else
        {  
            $id_search=true;
        } 
         
        if($title_search)
        { 
            // $skabelon = DB::table('skabeloner')->where('titel','=',$id)->orderby('id','DESC')->first('id','relation');
            $skabelon = DB::table('skabeloner')->where('titel','=',$id)->orderby('id','ASC')->first('relation');
        
        }
        else
        { 
            $skabelon = DB::table('skabeloner')->where('id','=',$id)->first('relation');  
        }

        if($skabelon->relation==0)
        {
            $temp= 'pre';
        }
        elseif($skabelon->relation==3)
        {
            $temp= 'smp_new';
        }
        elseif($skabelon->relation==4)
        {
            $temp= 'landsdaekkende_aftaler';
        }
        elseif($skabelon->relation==5)
        {
            $temp= 'simpel';
        }
        elseif($skabelon->relation==6)
        {
            $temp= 'udvidet';
        }
        elseif($skabelon->relation==7)
        {
            $temp= 'vinduespolering';
        }
        elseif($skabelon->relation==8)
        {
            $temp= 'hovedrengoring';
        }
        elseif($skabelon->relation==9)
        {
            $temp= 'gulv';
        }
        elseif($skabelon->relation==10)
        {
            $temp= 'facility_service';
        }
        else
        {
            $temp='rengo';
        }
        return $temp;
    }

    public function runScript2()
    {
        $getTilbud = DB::table('tilbud')->get();
        // echo '<pre>';
        // print_r($getTilbud);
        // echo '</pre>';
        echo '<ul>';
        foreach($getTilbud as $i=>$gTilbud)
        {
            echo "<li>";
            echo $i;
                echo '<ul>';
                    // echo '<li>';
                    // echo '<pre>';
                    // print_r(json_decode($gTilbud->tilbudsData));
                    // echo '</pre>';
                    // echo '</li>';
                    echo "<li>";
                    echo $gTilbud->id;
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->company_id)?$tilbudsData->company_id:0;
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->kundeid)?$tilbudsData->kundeid:0;
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->tilbudOprettet)?$tilbudsData->tilbudOprettet:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->tilbudRettet)?$tilbudsData->tilbudRettet:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->titel)?$tilbudsData->titel:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->tilbud_number)?$tilbudsData->tilbud_number:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->status)?$tilbudsData->status:'';
                    echo "</li>";
                    $tilbudsData = array();
                    $tilbudsData = json_decode($gTilbud->tilbudsData);
                    echo "<li>";
                    echo isset($tilbudsData->firma)?$tilbudsData->firma:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->cvr)?$tilbudsData->cvr:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->adresse)?$tilbudsData->adresse:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->postnummer)?$tilbudsData->postnummer:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->by)?$tilbudsData->by:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->telefon)?$tilbudsData->telefon:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->email)?$tilbudsData->email:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->kontaktperson)?$tilbudsData->kontaktperson:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->kundeNewOrOld)?$tilbudsData->kundeNewOrOld:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->status)?$tilbudsData->status:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->ren_hverdag)?$tilbudsData->ren_hverdag:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->dato)?$tilbudsData->dato:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->timeloen)?$tilbudsData->timeloen:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->materiale)?$tilbudsData->materiale:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->loentillaeg)?$tilbudsData->loentillaeg:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->medarbjeder)?$tilbudsData->medarbjeder:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->aften)?$tilbudsData->aften:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->nat)?$tilbudsData->nat:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->weekend)?$tilbudsData->weekend:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->lokalerSorted)?$tilbudsData->lokalerSorted:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraTime)?$tilbudsData->extraTime:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraTimeNote)?$tilbudsData->extraTimeNote:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraWalking)?$tilbudsData->extraWalking:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraWalkingNote)?$tilbudsData->extraWalkingNote:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraKoersel)?$tilbudsData->extraKoersel:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraKoerselNote)?$tilbudsData->extraKoerselNote:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraRentNote)?$tilbudsData->extraRentNote:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraOevrige)?$tilbudsData->extraOevrige:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraOevrigeNote)?$tilbudsData->extraOevrigeNote:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraPeriod)?$tilbudsData->extraPeriod:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraPeriodNote)?$tilbudsData->extraPeriodNote:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraHoved)?$tilbudsData->extraHoved:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraHovedNote)?$tilbudsData->extraHovedNote:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->calculatedtimeHour)?$tilbudsData->calculatedtimeHour:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->calculatedtimeMin)?$tilbudsData->calculatedtimeMin:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->timeBonusAften)?$tilbudsData->timeBonusAften:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->timeBonusNat)?$tilbudsData->timeBonusNat:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->timeBonusWeekend)?$tilbudsData->timeBonusWeekend:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->calculatedprice)?$tilbudsData->calculatedprice:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->skabelon)?$tilbudsData->skabelon:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->dokumenterSorted)?$tilbudsData->dokumenterSorted:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->priceNormal)?$tilbudsData->priceNormal:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->priceVindueIndvendige)?$tilbudsData->priceVindueIndvendige:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->priceVindueUdvendige)?$tilbudsData->priceVindueUdvendige:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->priceVindueInterne)?$tilbudsData->priceVindueInterne:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->priceVindueAfrensning)?$tilbudsData->priceVindueAfrensning:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->priceVindueAndet)?$tilbudsData->priceVindueAndet:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->priceGulv)?$tilbudsData->priceGulv:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->submit)?$tilbudsData->submit:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueFortjeneste)?$tilbudsData->extraVindueFortjeneste:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueIndvendige)?$tilbudsData->extraVindueIndvendige:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueIndvendigecalculatedprice)?$tilbudsData->extraVindueIndvendigecalculatedprice:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueUdvendige)?$tilbudsData->extraVindueUdvendige:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueUdvendigecalculatedprice)?$tilbudsData->extraVindueUdvendigecalculatedprice:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueInterne)?$tilbudsData->extraVindueInterne:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueInternecalculatedprice)?$tilbudsData->extraVindueInternecalculatedprice:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueAfrensning)?$tilbudsData->extraVindueAfrensning:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueAfrensningcalculatedprice)?$tilbudsData->extraVindueAfrensningcalculatedprice:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueAndet)?$tilbudsData->extraVindueAndet:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraVindueAndetcalculatedprice)?$tilbudsData->extraVindueAndetcalculatedprice:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraGulvPolish)?$tilbudsData->extraGulvPolish:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraGulvOliering)?$tilbudsData->extraGulvOliering:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraGulvOpskuring)?$tilbudsData->extraGulvOpskuring:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraGulvPolering)?$tilbudsData->extraGulvPolering:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraGulvAfrensning)?$tilbudsData->extraGulvAfrensning:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->extraGulvFortjeneste)?$tilbudsData->extraGulvFortjeneste:'';
                    echo "</li>";
                    echo "<li>";
                    echo isset($tilbudsData->calculatedpriceGulv)?$tilbudsData->calculatedpriceGulv:'';
                    echo "</li>";
                    echo "<li>";
                        echo '<ul>';
                        foreach($tilbudsData->lokalebetegnelse as $k=>$lokalebetegnelse)
                        {
                            echo '<li>';
                            echo $k.' ==== '.(isset($lokalebetegnelse)?$lokalebetegnelse:'').' === ';
                            echo (isset($tilbudsData->lokaletype->$k)?$tilbudsData->lokaletype->$k:'').' === ';
                            echo (isset($tilbudsData->kvm->$k)?$tilbudsData->kvm->$k:'').' === ';
                            echo (isset($tilbudsData->hverdag->$k)?$tilbudsData->hverdag->$k:'').' === ';
                            echo (isset($tilbudsData->procent->$k)?$tilbudsData->procent->$k:'').' ';
                            echo (isset($tilbudsData->bemaerkning->$k)?$tilbudsData->bemaerkning->$k:'');
                            echo '</li>';
                            
                        }
                        echo '</ul>';
                        // echo "<ul>";

                        // echo "</ul>";
                    echo "</li>";
                echo '</ul>';
            echo "</li>";

            $tilbud_id = DB::table('tilbudnew')
            ->insertgetid(array(
                                'id' => $gTilbud->id,
                                'company_id' => isset($gTilbud->company_id)?$gTilbud->company_id:0,
                                'kundeid' => isset($gTilbud->kundeid)?$gTilbud->kundeid:0,
                                'tilbudOprettet' => isset($gTilbud->tilbudOprettet)?$gTilbud->tilbudOprettet:0,
                                'tilbudRettet' => isset($gTilbud->tilbudRettet)?$gTilbud->tilbudRettet:0,
                                'titel' => isset($gTilbud->titel)?$gTilbud->titel:'',
                                'tilbud_number' => isset($gTilbud->tilbud_number)?$gTilbud->tilbud_number:0,
                                'status' => isset($gTilbud->status)?$gTilbud->status:'',
                                'firma' => isset($tilbudsData->firma)?$tilbudsData->firma:'',
                                'cvr' => isset($tilbudsData->cvr)?$tilbudsData->cvr:'',
                                'adresse' => isset($tilbudsData->adresse)?$tilbudsData->adresse:'',
                                'postnummer' => isset($tilbudsData->postnummer)?$tilbudsData->postnummer:'',
                                'by' => isset($tilbudsData->by)?$tilbudsData->by:'',
                                'telefon' => isset($tilbudsData->telefon)?$tilbudsData->telefon:'',
                                'email' => isset($tilbudsData->email)?$tilbudsData->email:'',
                                'kontaktperson' => isset($tilbudsData->kontaktperson)?$tilbudsData->kontaktperson:'',
                                'kundeNewOrOld' => isset($tilbudsData->kundeNewOrOld)?$tilbudsData->kundeNewOrOld:'',
                                'jstatus' => isset($tilbudsData->status)?$tilbudsData->status:'',
                                'ren_hverdag' => isset($tilbudsData->ren_hverdag)?$tilbudsData->ren_hverdag:'',
                                'dato' => isset($tilbudsData->dato)?$tilbudsData->dato:'',
                                'timeloen' => isset($tilbudsData->timeloen)?$tilbudsData->timeloen:'',
                                'materiale' => isset($tilbudsData->materiale)?$tilbudsData->materiale:'',
                                'loentillaeg' => isset($tilbudsData->loentillaeg)?$tilbudsData->loentillaeg:'',
                                'medarbjeder' => isset($tilbudsData->medarbjeder)?$tilbudsData->medarbjeder:'',
                                'aften' => isset($tilbudsData->aften)?$tilbudsData->aften:'',
                                'nat' => isset($tilbudsData->nat)?$tilbudsData->nat:'',
                                'weekend' => isset($tilbudsData->weekend)?$tilbudsData->weekend:'',
                                'lokalerSorted' => isset($tilbudsData->lokalerSorted)?$tilbudsData->lokalerSorted:'',
                                'extraTime' => isset($tilbudsData->extraTime)?$tilbudsData->extraTime:'',
                                'extraTimeNote' => isset($tilbudsData->extraTimeNote)?$tilbudsData->extraTimeNote:'',
                                'extraWalking' => isset($tilbudsData->extraWalking)?$tilbudsData->extraWalking:'',
                                'extraWalkingNote' => isset($tilbudsData->extraWalkingNote)?$tilbudsData->extraWalkingNote:'',
                                'extraKoersel' => isset($tilbudsData->extraKoersel)?$tilbudsData->extraKoersel:'',
                                'extraKoerselNote' => isset($tilbudsData->extraKoerselNote)?$tilbudsData->extraKoerselNote:'',
                                'extraRent' => isset($tilbudsData->extraRent)?$tilbudsData->extraRent:'',
                                'extraRentNote' => isset($tilbudsData->extraRentNote)?$tilbudsData->extraRentNote:'',
                                'extraOevrige' => isset($tilbudsData->extraOevrige)?$tilbudsData->extraOevrige:'',
                                'extraOevrigeNote' => isset($tilbudsData->extraOevrigeNote)?$tilbudsData->extraOevrigeNote:'',
                                'extraPeriod' => isset($tilbudsData->extraPeriod)?$tilbudsData->extraPeriod:'',
                                'extraPeriodNote' => isset($tilbudsData->extraPeriodNote)?$tilbudsData->extraPeriodNote:'',
                                'extraHoved' => isset($tilbudsData->extraHoved)?$tilbudsData->extraHoved:'',
                                'extraHovedNote' => isset($tilbudsData->extraHovedNote)?$tilbudsData->extraHovedNote:'',
                                'calculatedtimeHour' => isset($tilbudsData->calculatedtimeHour)?$tilbudsData->calculatedtimeHour:'',
                                'calculatedtimeMin' => isset($tilbudsData->calculatedtimeMin)?$tilbudsData->calculatedtimeMin:'',
                                'timeBonusAften' => isset($tilbudsData->timeBonusAften)?$tilbudsData->timeBonusAften:'',
                                'timeBonusNat' => isset($tilbudsData->timeBonusNat)?$tilbudsData->timeBonusNat:'',
                                'timeBonusWeekend' => isset($tilbudsData->timeBonusWeekend)?$tilbudsData->timeBonusWeekend:'',
                                'calculatedprice' => isset($tilbudsData->calculatedprice)?$tilbudsData->calculatedprice:'',
                                'skabelon' => isset($tilbudsData->skabelon)?$tilbudsData->skabelon:'',
                                'dokumenterSorted' => isset($tilbudsData->dokumenterSorted)?$tilbudsData->dokumenterSorted:'',
                                'priceNormal' => isset($tilbudsData->priceNormal)?$tilbudsData->priceNormal:'',
                                'priceVindueIndvendige' => isset($tilbudsData->priceVindueIndvendige)?$tilbudsData->priceVindueIndvendige:'',
                                'priceVindueUdvendige' => isset($tilbudsData->priceVindueUdvendige)?$tilbudsData->priceVindueUdvendige:'',
                                'priceVindueInterne' => isset($tilbudsData->priceVindueInterne)?$tilbudsData->priceVindueInterne:'',
                                'priceVindueAfrensning' => isset($tilbudsData->priceVindueAfrensning)?$tilbudsData->priceVindueAfrensning:'',
                                'priceVindueAndet' => isset($tilbudsData->priceVindueAndet)?$tilbudsData->priceVindueAndet:'',
                                'priceGulv' => isset($tilbudsData->priceGulv)?$tilbudsData->priceGulv:'',
                                'submit' => isset($tilbudsData->submit)?$tilbudsData->submit:'',
                                'extraVindueFortjeneste' => isset($tilbudsData->extraVindueFortjeneste)?$tilbudsData->extraVindueFortjeneste:'',
                                'extraVindueIndvendige' => isset($tilbudsData->extraVindueIndvendige)?$tilbudsData->extraVindueIndvendige:'',
                                'extraVindueIndvendigecalculatedprice' => isset($tilbudsData->extraVindueIndvendigecalculatedprice)?$tilbudsData->extraVindueIndvendigecalculatedprice:'',
                                'extraVindueUdvendige' => isset($tilbudsData->extraVindueUdvendige)?$tilbudsData->extraVindueUdvendige:'',
                                'extraVindueUdvendigecalculatedprice' => isset($tilbudsData->extraVindueUdvendigecalculatedprice)?$tilbudsData->extraVindueUdvendigecalculatedprice:'',
                                'extraVindueInterne' => isset($tilbudsData->extraVindueInterne)?$tilbudsData->extraVindueInterne:'',
                                'extraVindueInternecalculatedprice' => isset($tilbudsData->extraVindueInternecalculatedprice)?$tilbudsData->extraVindueInternecalculatedprice:'',
                                'extraVindueAfrensning' => isset($tilbudsData->extraVindueAfrensning)?$tilbudsData->extraVindueAfrensning:'',
                                'extraVindueAfrensningcalculatedprice' => isset($tilbudsData->extraVindueAfrensningcalculatedprice)?$tilbudsData->extraVindueAfrensningcalculatedprice:'',
                                'extraVindueAndet' => isset($tilbudsData->extraVindueAndet)?$tilbudsData->extraVindueAndet:'',
                                'extraVindueAndetcalculatedprice' => isset($tilbudsData->extraVindueAndetcalculatedprice)?$tilbudsData->extraVindueAndetcalculatedprice:'',
                                'extraGulvPolish' => isset($tilbudsData->extraGulvPolish)?$tilbudsData->extraGulvPolish:'',
                                'extraGulvOliering' => isset($tilbudsData->extraGulvOliering)?$tilbudsData->extraGulvOliering:'',
                                'extraGulvOpskuring' => isset($tilbudsData->extraGulvOpskuring)?$tilbudsData->extraGulvOpskuring:'',
                                'extraGulvPolering' => isset($tilbudsData->extraGulvPolering)?$tilbudsData->extraGulvPolering:'',
                                'extraGulvAfrensning' => isset($tilbudsData->extraGulvAfrensning)?$tilbudsData->extraGulvAfrensning:'',
                                'extraGulvFortjeneste' => isset($tilbudsData->extraGulvFortjeneste)?$tilbudsData->extraGulvFortjeneste:'',
                                'calculatedpriceGulv' => isset($tilbudsData->calculatedpriceGulv)?$tilbudsData->calculatedpriceGulv:''
                            ));
foreach($tilbudsData->lokalebetegnelse as $k=>$lokalebetegnelse)
{
    DB::table('tilbudnew_lokaletype')
        ->insert(array(
                        'tilbudid' => $gTilbud->id,
                        'fieldid' => $k,
                        'lokalebetegnelse' => (isset($lokalebetegnelse)?$lokalebetegnelse:NULL),
                        'lokaletype' => isset($tilbudsData->lokaletype->$k)?$tilbudsData->lokaletype->$k:0,
                        'kvm' => !empty($tilbudsData->kvm->$k)?$tilbudsData->kvm->$k:'0,00',
                        'hverdag' => isset($tilbudsData->hverdag->$k)?$tilbudsData->hverdag->$k:NULL,
                        'procent' => isset($tilbudsData->procent->$k)?$tilbudsData->procent->$k:0,
                        'bemaerkning' => isset($tilbudsData->bemaerkning->$k)?$tilbudsData->bemaerkning->$k:NULL
                ));
}
        }
        echo '</ul';
        die('<br><br>!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!! Stop !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!');
    }
    
    public function getTilbudRecords(Request $request)
    {
        $fetchCompany = $this->fetchCompany();
        $data = $records= array();
        $tilbud = DB::table('tilbud')
                                    ->leftJoin('kunder','kunder.id', 'tilbud.kundeid')
                                    ->leftJoin('skabeloner',function ($join) {
                                        $join->on('skabeloner.titel', '=', 'tilbud.id')
                                            ->on('skabeloner.company_id', '=', 'tilbud.company_id');
                                    })
                                    ->where('tilbud.company_id','=',$fetchCompany->id)
                                    ->orderby('tilbud.id','DESC')
                                    ->get(array('tilbud.id',
                                                'tilbud.titel',
                                                'tilbud.tilbudOprettet',
                                                'tilbud.tilbudRettet',
                                                'tilbud.status',
                                                'tilbud.kundeid',
                                                'tilbud.offer_name',
                                                'kunder.navn',
                                                'skabeloner.type'
                                            )); 
        foreach($tilbud as $i=>$t)
        {
            $userid = Auth::user()->id;
            $records[$i][] = $t->titel;
            $records[$i][] = ($t->kundeid > 0)?"<a href='".secure_url('/kunder/vis/'.$t->kundeid)."'>".$t->navn."</a>":'Ingen tilknyttet';
            $records[$i][] = date("j/n - Y",$t->tilbudOprettet);
            $records[$i][] = date("j/n - Y H:i:s",$t->tilbudRettet);
            $records[$i][] = $t->tilbudOprettet;
            $records[$i][] = $t->tilbudRettet;
            $igangværende = '';
            $afsendt = '';
            $accept = '';
            $afslag = '';
            if($t->status == "Afsendt")
            {
                $afsendt = 'selected';
            }
            elseif($t->status == "Accept")
            {
                $accept = 'selected';
            }
            elseif($t->status == "Afslag")
            {
                $afslag = 'selected';
            }
            else
            {
                $igangværende = 'selected';
            }
            $records[$i][] = '<select class="form-control form-control-tilbud" id="'.$t->id.'" onchange="$.post(`'.secure_url('/status').'`, {id: this.id, status: $(this).val(), _token : `'.csrf_token().'`}).done( function( data ) { $( `#msg` ).append( data );$(`.alert`).fadeOut(5000); } );">
                                <option value="Igangværende" '.$igangværende.' >Igangværende</option>
                                <option value="Afsendt" '.$afsendt.'>Afsendt</option>
                                <option value="Accept" '.$accept.'>Accept</option>
                                <option value="Afslag" '.$afslag.'>Afslag</option>
                            </select>';
            $attributes_arr = array();
            // $records[$i][] = '<a href="'.url('/tilbud/ret/'.$t->id).'"> Beregning </a><br><a href="'.url('/tilbud/retnew/'.$t->id).'"> Beregning2 </a>';
           
            if($t->offer_name == 'vindues'){
                $records[$i][] = '<a href="'.secure_url('/tilbud/vinduespoleringretnew/'.$t->id).'"> Beregning </a>';
            }else if($t->offer_name == 'hoved'){
                $records[$i][] = '<a href="'.secure_url('/tilbud/hovedrengoringretnew/'.$t->id).'"> Beregning </a>';
            }
            else if($t->offer_name == 'gulv'){
                $records[$i][] = '<a href="'.secure_url('/tilbud/gulvretnew/'.$t->id).'"> Beregning </a>';
            }else{
                $records[$i][] = '<a href="'.secure_url('/tilbud/retnew/'.$t->id).'"> Beregning </a>';
            }
            
            // if($userid == 500 || $userid == 545 || $userid == 174)
            // {
                if($t->tilbudRettet < strtotime("2020-05-05 23:59:59"))
                {
                    $records[$i][] = '<a href="'.secure_url('/tilbud/tekstold/'.$t->id).'"> Dokument </a>';
                }
                else
                {
                    // $records[$i][] = '<a href="'.url('/tilbud/tekst/'.$t->id).'"> Dokument </a><br>'.
                    //                  '<a href="'.url('/tilbud/tekstnew/'.$t->id).'"> Dokument2 </a><br>'.
                    //                  '<a href="'.url('/tilbud/tekstnew2/'.$t->id).'"> Dokument3 </a><br>';   

                    $records[$i][] = '<a href="'.secure_url('/tilbud/tekstnew/'.$t->id).'"> Dokument </a><br>';   
                }

                $file_paths = glob(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$t->id.'/*'));    
                $str = '';
                $is_pdf = false;
                foreach($file_paths as $file_path)
                {
                    $path_parts = pathinfo($file_path);
                    if(!in_array($path_parts['basename'], array('gltest.txt','filer.txt')))
                        $str .= $path_parts['basename'].', ';
                    
                    if($path_parts['extension'] == 'pdf')
                    {
                        $is_pdf = true;
                    }

                }

                if($is_pdf) 
                {
                    $attributes_arr = array('title' => $str);
                } 
                else 
                {
                    $attributes_arr = array('style' => 'color: #cccccc');
                }
            // }
            // else
            // {
            //     $records[$i][] = '<a href="'.url('tilbud/tekst/'.$t->id).'"> Dokument </a>';
            // }
            $records[$i][] = '<a href="'.secure_url('tilbud/pdf/'.$t->id).'"> PDF </a>';
            if($t->offer_name == 'vindues'){
                $records[$i][] = '-';
                $records[$i][] = '<a href="'.secure_url('tilbud/kopi/'.$t->id.'/vindues').'"> Kopier </a>';
                
            }elseif($t->offer_name == 'hoved'){
                $records[$i][] = '-';
                $records[$i][] = '<a href="'.secure_url('tilbud/kopi/'.$t->id.'/hoved').'"> Kopier </a>';
            }
            elseif($t->offer_name == 'gulv'){
                $records[$i][] = '-';
                $records[$i][] = '<a href="'.secure_url('tilbud/kopi/'.$t->id.'/gulv').'"> Kopier </a>';
            }
            else{
                $records[$i][] = '<a href="'.secure_url('tilbud/stickernew/'.$t->id).'"> Dørmærkater </a>';
                $records[$i][] = '<a href="'.secure_url('tilbud/kopi/'.$t->id).'"> Kopier </a>';
                
            }
            
            $records[$i][] = '<a href="'.secure_url('tilbud/slet/'.$t->id).'" onclick="return confirm(`Er du sikker på tilbuddet skal slettes?`);"> Slet </a>';
        }
        $data['data'] = $records;
        return json_encode($data, JSON_HEX_QUOT | JSON_HEX_TAG);
    }
    
    public function importData(Request $request, $ids=0)
    {
        // echo $ids;
        $ids_arr = explode(',', $ids);
        $records = DB::table('tilbud')->whereIn('id', $ids_arr)->orderBy('id', 'ASC')->get();
        if(!empty($records) && count((array)$records) > 0)
        {
            foreach($records as $i=>$record)
            {
                $data = json_decode(@$record->tilbudsData);

                echo 'tilbud_id === '.$record->id.'<br>';
                DB::table('tilbud_details')->where('tilbud_id','=',$record->id)->delete();
                $index = 0;
                if(!empty($data->lokalebetegnelse))
                {
                    foreach($data->lokalebetegnelse as $r=>$lokalebetegnelse)
                    {




                        DB::table('tilbud_details')
                            ->insert(array(
                                            'tilbud_id'=>@$record->id,
                                            'row_index' =>@$index,
                                            'row_key'=>@$r,
                                            'lokalebetegnelse'=>!empty($lokalebetegnelse)?@$lokalebetegnelse:'',
                                            'lokalebetegnelse_trans'=>!empty($data->lokalebetegnelse_trans->$r)?@$data->lokalebetegnelse_trans->$r:'',
                                            'lokaletype'=>@$data->lokaletype->$r,
                                            'kvm'=>@$this->cnv($data->kvm->$r),
                                            'hverdag'=>@$data->hverdag->$r,
                                            'procent'=> (isset($data->procent) && isset($data->procent->$r) && stristr(@$data->procent->$r,',')) ? str_replace(',','.',str_replace('.','',@$data->procent->$r)) : @$data->procent->$r,
                                            'floortype'=>@$data->floortype->$r,
                                            'floorcode'=>@$data->floorcode->$r,
                                            'bemaerkning'=>!empty($data->bemaerkning->$r)?@$data->bemaerkning->$r:'',
                                            'bemaerkning_trans'=>!empty($data->bemaerkning_trans->$r)?@$data->bemaerkning_trans->$r:'',
                                            'sideskift_val'=>@$data->sideskift_val->$r,
                                            'sideskift'=>@$data->sideskift->$r
                                        ));	
                        // echo '&nbsp;tilbud_id === '.$record->id.'<br>';
                        $index++;
                    }
                }
                $update_record = array();
                
                
                if(isset($data->kundeNewOrOld))
                    $update_record['kundeNewOrOld'] = @$data->kundeNewOrOld;

                if(isset($data->ren_hverdag))
                    $update_record['ren_hverdag'] = @$data->ren_hverdag;

                if(isset($data->dato))
                    $update_record['dato'] = @$data->dato;

                if(isset($data->timeloen))
                    $update_record['timeloen'] = @$data->timeloen;

                if(isset($data->materiale))
                    $update_record['materiale'] = @$data->materiale;

                if(isset($data->loentillaeg))
                    $update_record['loentillaeg'] = @$data->loentillaeg;

                if(isset($data->medarbjeder))
                    $update_record['medarbjeder'] = @$data->medarbjeder;

                if(isset($data->aften))
                    $update_record['aften'] = @$data->aften;

                if(isset($data->nat))
                    $update_record['nat'] = @$data->nat;

                if(isset($data->weekend))
                    $update_record['weekend'] = @$data->weekend;

                if(isset($data->lokaletypeValue))
                    $update_record['lokaletypeValue'] = @$data->lokaletypeValue;
                
                /*if(!empty($data->extraAntalKvadratmeter))
                    $update_record['extraAntalKvadratmeter'] = @$data->extraAntalKvadratmeter;
                
                if(!empty($data->extraKvadratmeterPris))
                    $update_record['extraKvadratmeterPris'] = @$data->extraKvadratmeterPris;

                if(!empty($data->extraTidsforbrug))
                    $update_record['extraTidsforbrug'] = @$data->extraTidsforbrug;

                if(!empty($data->extraTimepris))
                    $update_record['extraTimepris'] = @$data->extraTimepris;*/

                if(isset($data->extraHoved))
                    $update_record['extraHoved'] = @$data->extraHoved;

                if(isset($data->extraHovedNote))
                    $update_record['extraHovedNote'] = @$data->extraHovedNote;

                if(isset($data->extraKoersel))
                    $update_record['extraKoersel'] = @$data->extraKoersel;
                else
                    $update_record['extraKoersel'] = '';

                if(isset($data->extraKoerselNote))
                    $update_record['extraKoerselNote'] = @$data->extraKoerselNote;
                else
                    $update_record['extraKoerselNote'] = '';

                if(isset($data->extraRent))
                    $update_record['extraRent'] = @$data->extraRent;
                else
                    $update_record['extraRent'] = '';

                if(isset($data->extraRentNote))
                    $update_record['extraRentNote'] = @$data->extraRentNote;
                else
                    $update_record['extraRentNote'] = '';

                if(isset($data->extraOevrige))
                    $update_record['extraOevrige'] = @$data->extraOevrige;
                else
                    $update_record['extraOevrige'] = '';

                if(isset($data->extraOevrigeNote))
                    $update_record['extraOevrigeNote'] = @$data->extraOevrigeNote;
                else
                    $update_record['extraOevrigeNote'] = '';

                if(isset($data->extraPeriod))
                    $update_record['extraPeriod'] = @$data->extraPeriod;
                else
                    $update_record['extraPeriod'] = '';

                if(isset($data->extraPeriodNote))
                    $update_record['extraPeriodNote'] = @$data->extraPeriodNote;
                else
                    $update_record['extraPeriodNote'] = '';

                if(isset($data->extraTime))
                    $update_record['extraTime'] = @$data->extraTime;
                else
                    $update_record['extraTime'] = '';
                
                if(isset($data->extraTimeNote))
                    $update_record['extraTimeNote'] = @$data->extraTimeNote;
                else
                    $update_record['extraTimeNote'] = '';

                if(isset($data->extraWalking))
                    $update_record['extraWalking'] = @$data->extraWalking;
                else
                    $update_record['extraWalking'] = '';

                if(isset($data->extraWalkingNote))
                    $update_record['extraWalkingNote'] = @$data->extraWalkingNote;
                else
                    $update_record['extraWalkingNote'] = '';

                if(isset($data->calculatedtimeHour))
                    $update_record['calculatedtimeHour'] = @$data->calculatedtimeHour;

                if(isset($data->calculatedtimeMin))
                    $update_record['calculatedtimeMin'] = @$data->calculatedtimeMin;

                if(isset($data->timeBonusAften))
                    $update_record['timeBonusAften'] = @$data->timeBonusAften;
                else
                    $update_record['timeBonusAften'] = '';

                if(isset($data->timeBonusNat))
                    $update_record['timeBonusNat'] = @$data->timeBonusNat;
                else
                    $update_record['timeBonusNat'] = '';

                if(isset($data->timeBonusWeekend))
                    $update_record['timeBonusWeekend'] = @$data->timeBonusWeekend;
                else
                    $update_record['timeBonusWeekend'] = '';

                if(isset($data->calculatedprice))
                    $update_record['calculatedprice'] = @$data->calculatedprice;

                if(isset($data->skabelon))
                    $update_record['skabelon'] = @$data->skabelon;

                if(isset($data->dokumenterSorted))
                    $update_record['dokumenterSorted'] = @$data->dokumenterSorted;

                if(isset($data->dokumenterSorted_cus))
                    $update_record['dokumenterSorted_cus'] = @$data->dokumenterSorted_cus;

                if(isset($data->old_template_selected))
                    $update_record['old_template_selected'] = @$data->old_template_selected;

                if(isset($data->new_template_selected))
                    $update_record['new_template_selected'] = @$data->new_template_selected;

                if(isset($data->dokumenterSorted_cus_smp_new))
                    $update_record['dokumenterSorted_cus_smp_new'] = @$data->dokumenterSorted_cus_smp_new;

                if(!empty($data->priceNormal))
                    $update_record['priceNormal'] = @$data->priceNormal;
                else
                    $update_record['priceNormal'] = 0.00;

                if(!empty($data->priceVindueIndvendige))
                    $update_record['priceVindueIndvendige'] = @$data->priceVindueIndvendige;
                else
                    $update_record['priceVindueIndvendige'] = 0.00;

                if(!empty($data->priceVindueUdvendige))
                    $update_record['priceVindueUdvendige'] = @$data->priceVindueUdvendige;
                else
                    $update_record['priceVindueUdvendige'] = 0.00;

                if(!empty($data->priceVindueInterne))
                    $update_record['priceVindueInterne'] = @$data->priceVindueInterne;
                else
                    $update_record['priceVindueInterne'] = 0.00;

                if(!empty($data->priceVindueAfrensning))
                    $update_record['priceVindueAfrensning'] = @$data->priceVindueAfrensning;
                else
                    $update_record['priceVindueAfrensning'] = 0.00;

                if(!empty($data->priceVindueAndet))
                    $update_record['priceVindueAndet'] = @$data->priceVindueAndet;
                else
                    $update_record['priceVindueAndet'] = 0.00;

                if(!empty($data->priceGulv))
                    $update_record['priceGulv'] = @$data->priceGulv;
                else
                    $update_record['priceGulv'] = 0.00;

                if(isset($data->submit))
                    $update_record['submit'] = @$data->submit;

                if(isset($data->extraVindueFortjeneste))
                    $update_record['extraVindueFortjeneste'] = @$data->extraVindueFortjeneste;

                if(isset($data->extraVindueIndvendige))
                    $update_record['extraVindueIndvendige'] = @$data->extraVindueIndvendige;

                if(isset($data->extraVindueIndvendigecalculatedprice))
                    $update_record['extraVindueIndvendigecalculatedprice'] = @$data->extraVindueIndvendigecalculatedprice;

                if(isset($data->extraVindueUdvendige))
                    $update_record['extraVindueUdvendige'] = @$data->extraVindueUdvendige;

                if(isset($data->extraVindueUdvendigecalculatedprice))
                    $update_record['extraVindueUdvendigecalculatedprice'] = @$data->extraVindueUdvendigecalculatedprice;

                if(isset($data->extraVindueInterne))
                    $update_record['extraVindueInterne'] = @$data->extraVindueInterne;

                if(isset($data->extraVindueInternecalculatedprice))
                    $update_record['extraVindueInternecalculatedprice'] = @$data->extraVindueInternecalculatedprice;

                if(isset($data->extraVindueAfrensning))
                    $update_record['extraVindueAfrensning'] = @$data->extraVindueAfrensning;

                if(isset($data->extraVindueAfrensningcalculatedprice))
                    $update_record['extraVindueAfrensningcalculatedprice'] = @$data->extraVindueAfrensningcalculatedprice;

                if(isset($data->extraVindueAndet))
                    $update_record['extraVindueAndet'] = @$data->extraVindueAndet;

                if(isset($data->extraVindueAndetcalculatedprice))
                    $update_record['extraVindueAndetcalculatedprice'] = @$data->extraVindueAndetcalculatedprice;

                if(isset($data->extraGulvPolish))
                    $update_record['extraGulvPolish'] = @$data->extraGulvPolish;

                if(isset($data->extraGulvOliering))
                    $update_record['extraGulvOliering'] = @$data->extraGulvOliering;

                if(isset($data->extraGulvOpskuring))
                    $update_record['extraGulvOpskuring'] = @$data->extraGulvOpskuring;

                if(isset($data->extraGulvPolering))
                    $update_record['extraGulvPolering'] = @$data->extraGulvPolering;

                if(isset($data->extraGulvAfrensning))
                    $update_record['extraGulvAfrensning'] = @$data->extraGulvAfrensning;

                if(isset($data->extraGulvFortjeneste))
                    $update_record['extraGulvFortjeneste'] = @$data->extraGulvFortjeneste;

                if(isset($data->calculatedpriceGulv))
                    $update_record['calculatedpriceGulv'] = @$data->calculatedpriceGulv;

                if(isset($data->txtLokalerId))
                    $update_record['txtLokalerId'] = @json_encode($data->txtLokalerId);

                if(isset($data->txtLokalerValue))
                    $update_record['txtLokalerValue'] = @json_encode($data->txtLokalerValue);

                if(isset($data->defaultLokaleProcent))
                    $update_record['defaultLokaleProcent'] = @json_encode($data->defaultLokaleProcent);
                if(count((array)$update_record) > 0 )
                {
                    DB::table('tilbud')
                        ->where('id','=',$record->id)
                        ->update($update_record);
                }
            }
            die('Done');
        }
        else 
        {
            die('No records found');    
        }
    }

    public function shiftData(Request $request, $start=0)
    {
        // 4129 4013 4243
        // 4623 4775 4774 4772 4756 4318 4374 4668
        // $records = DB::table('tilbud')->where('id', '=', 4243)->orderBy('id', 'ASC')->get();
        // $input = array();
        // if($start == 0)
        // {
        //     DB::table('tilbud_details')->delete();
        // }
        
        $records = DB::table('tilbud')->orderBy('id', 'ASC')->offset($start)->limit(100)->get();
        if(!empty($records) && count($records) > 0)
        {
            foreach($records as $i=>$record)
            {
                $data = json_decode(@$record->tilbudsData);

                echo 'tilbud_id === '.$record->id.'<br>';
                DB::table('tilbud_details')->where('tilbud_id','=',$record->id)->delete();
                $index = 0;
                if(!empty($data->lokalebetegnelse))
                {
                    foreach($data->lokalebetegnelse as $r=>$lokalebetegnelse)
                    {


                        DB::table('tilbud_details')
                            ->insert(array(
                                            'tilbud_id'=>@$record->id,
                                            'row_index' =>@$index,
                                            'row_key'=>@$r,
                                            'lokalebetegnelse'=>!empty($lokalebetegnelse)?@$lokalebetegnelse:'',
                                            'lokalebetegnelse_trans'=>!empty($data->lokalebetegnelse_trans->$r)?@$data->lokalebetegnelse_trans->$r:'',
                                            'lokaletype'=>@$data->lokaletype->$r,
                                            'kvm'=>@$this->cnv($data->kvm->$r),
                                            'hverdag'=>@$data->hverdag->$r,
                                            'procent'=> (isset($data->procent) && isset($data->procent->$r) && stristr(@$data->procent->$r,',')) ? str_replace(',','.',str_replace('.','',@$data->procent->$r)) : @$data->procent->$r,
                                            'floortype'=>@$data->floortype->$r,
                                            'floorcode'=>@$data->floorcode->$r,
                                            'bemaerkning'=>!empty($data->bemaerkning->$r)?@$data->bemaerkning->$r:'',
                                            'bemaerkning_trans'=>!empty($data->bemaerkning_trans->$r)?@$data->bemaerkning_trans->$r:'',
                                            'sideskift_val'=>@$data->sideskift_val->$r,
                                            'sideskift'=>@$data->sideskift->$r
                                        ));	
                        // echo '&nbsp;tilbud_id === '.$record->id.'<br>';
                        $index++;
                    }
                }
                $update_record = array();
                
                
                if(isset($data->kundeNewOrOld))
                    $update_record['kundeNewOrOld'] = @$data->kundeNewOrOld;

                if(isset($data->ren_hverdag))
                    $update_record['ren_hverdag'] = @$data->ren_hverdag;

                if(isset($data->dato))
                    $update_record['dato'] = @$data->dato;

                if(isset($data->timeloen))
                    $update_record['timeloen'] = @$data->timeloen;

                if(isset($data->materiale))
                    $update_record['materiale'] = @$data->materiale;

                if(isset($data->loentillaeg))
                    $update_record['loentillaeg'] = @$data->loentillaeg;

                if(isset($data->medarbjeder))
                    $update_record['medarbjeder'] = @$data->medarbjeder;

                if(isset($data->aften))
                    $update_record['aften'] = @$data->aften;

                if(isset($data->nat))
                    $update_record['nat'] = @$data->nat;

                if(isset($data->weekend))
                    $update_record['weekend'] = @$data->weekend;

                if(isset($data->lokaletypeValue))
                    $update_record['lokaletypeValue'] = @$data->lokaletypeValue;
                
                /*if(!empty($data->extraAntalKvadratmeter))
                    $update_record['extraAntalKvadratmeter'] = @$data->extraAntalKvadratmeter;
                
                if(!empty($data->extraKvadratmeterPris))
                    $update_record['extraKvadratmeterPris'] = @$data->extraKvadratmeterPris;

                if(!empty($data->extraTidsforbrug))
                    $update_record['extraTidsforbrug'] = @$data->extraTidsforbrug;

                if(!empty($data->extraTimepris))
                    $update_record['extraTimepris'] = @$data->extraTimepris;*/

                if(isset($data->extraHoved))
                    $update_record['extraHoved'] = @$data->extraHoved;

                if(isset($data->extraHovedNote))
                    $update_record['extraHovedNote'] = @$data->extraHovedNote;

                if(isset($data->extraKoersel))
                    $update_record['extraKoersel'] = @$data->extraKoersel;
                else
                    $update_record['extraKoersel'] = '';

                if(isset($data->extraKoerselNote))
                    $update_record['extraKoerselNote'] = @$data->extraKoerselNote;
                else
                    $update_record['extraKoerselNote'] = '';

                if(isset($data->extraRent))
                    $update_record['extraRent'] = @$data->extraRent;
                else
                    $update_record['extraRent'] = '';

                if(isset($data->extraRentNote))
                    $update_record['extraRentNote'] = @$data->extraRentNote;
                else
                    $update_record['extraRentNote'] = '';

                if(isset($data->extraOevrige))
                    $update_record['extraOevrige'] = @$data->extraOevrige;
                else
                    $update_record['extraOevrige'] = '';

                if(isset($data->extraOevrigeNote))
                    $update_record['extraOevrigeNote'] = @$data->extraOevrigeNote;
                else
                    $update_record['extraOevrigeNote'] = '';

                if(isset($data->extraPeriod))
                    $update_record['extraPeriod'] = @$data->extraPeriod;
                else
                    $update_record['extraPeriod'] = '';

                if(isset($data->extraPeriodNote))
                    $update_record['extraPeriodNote'] = @$data->extraPeriodNote;
                else
                    $update_record['extraPeriodNote'] = '';

                if(isset($data->extraTime))
                    $update_record['extraTime'] = @$data->extraTime;
                else
                    $update_record['extraTime'] = '';
                
                if(isset($data->extraTimeNote))
                    $update_record['extraTimeNote'] = @$data->extraTimeNote;
                else
                    $update_record['extraTimeNote'] = '';

                if(isset($data->extraWalking))
                    $update_record['extraWalking'] = @$data->extraWalking;
                else
                    $update_record['extraWalking'] = '';

                if(isset($data->extraWalkingNote))
                    $update_record['extraWalkingNote'] = @$data->extraWalkingNote;
                else
                    $update_record['extraWalkingNote'] = '';

                if(isset($data->calculatedtimeHour))
                    $update_record['calculatedtimeHour'] = @$data->calculatedtimeHour;

                if(isset($data->calculatedtimeMin))
                    $update_record['calculatedtimeMin'] = @$data->calculatedtimeMin;

                if(isset($data->timeBonusAften))
                    $update_record['timeBonusAften'] = @$data->timeBonusAften;
                else
                    $update_record['timeBonusAften'] = '';

                if(isset($data->timeBonusNat))
                    $update_record['timeBonusNat'] = @$data->timeBonusNat;
                else
                    $update_record['timeBonusNat'] = '';

                if(isset($data->timeBonusWeekend))
                    $update_record['timeBonusWeekend'] = @$data->timeBonusWeekend;
                else
                    $update_record['timeBonusWeekend'] = '';

                if(isset($data->calculatedprice))
                    $update_record['calculatedprice'] = @$data->calculatedprice;

                if(isset($data->skabelon))
                    $update_record['skabelon'] = @$data->skabelon;

                if(isset($data->dokumenterSorted))
                    $update_record['dokumenterSorted'] = @$data->dokumenterSorted;

                if(isset($data->dokumenterSorted_cus))
                    $update_record['dokumenterSorted_cus'] = @$data->dokumenterSorted_cus;

                if(isset($data->old_template_selected))
                    $update_record['old_template_selected'] = @$data->old_template_selected;

                if(isset($data->new_template_selected))
                    $update_record['new_template_selected'] = @$data->new_template_selected;

                if(isset($data->dokumenterSorted_cus_smp_new))
                    $update_record['dokumenterSorted_cus_smp_new'] = @$data->dokumenterSorted_cus_smp_new;

                if(!empty($data->priceNormal))
                    $update_record['priceNormal'] = @$data->priceNormal;
                else
                    $update_record['priceNormal'] = 0.00;

                if(!empty($data->priceVindueIndvendige))
                    $update_record['priceVindueIndvendige'] = @$data->priceVindueIndvendige;
                else
                    $update_record['priceVindueIndvendige'] = 0.00;

                if(!empty($data->priceVindueUdvendige))
                    $update_record['priceVindueUdvendige'] = @$data->priceVindueUdvendige;
                else
                    $update_record['priceVindueUdvendige'] = 0.00;

                if(!empty($data->priceVindueInterne))
                    $update_record['priceVindueInterne'] = @$data->priceVindueInterne;
                else
                    $update_record['priceVindueInterne'] = 0.00;

                if(!empty($data->priceVindueAfrensning))
                    $update_record['priceVindueAfrensning'] = @$data->priceVindueAfrensning;
                else
                    $update_record['priceVindueAfrensning'] = 0.00;

                if(!empty($data->priceVindueAndet))
                    $update_record['priceVindueAndet'] = @$data->priceVindueAndet;
                else
                    $update_record['priceVindueAndet'] = 0.00;

                if(!empty($data->priceGulv))
                    $update_record['priceGulv'] = @$data->priceGulv;
                else
                    $update_record['priceGulv'] = 0.00;

                if(isset($data->submit))
                    $update_record['submit'] = @$data->submit;

                if(isset($data->extraVindueFortjeneste))
                    $update_record['extraVindueFortjeneste'] = @$data->extraVindueFortjeneste;

                if(isset($data->extraVindueIndvendige))
                    $update_record['extraVindueIndvendige'] = @$data->extraVindueIndvendige;

                if(isset($data->extraVindueIndvendigecalculatedprice))
                    $update_record['extraVindueIndvendigecalculatedprice'] = @$data->extraVindueIndvendigecalculatedprice;

                if(isset($data->extraVindueUdvendige))
                    $update_record['extraVindueUdvendige'] = @$data->extraVindueUdvendige;

                if(isset($data->extraVindueUdvendigecalculatedprice))
                    $update_record['extraVindueUdvendigecalculatedprice'] = @$data->extraVindueUdvendigecalculatedprice;

                if(isset($data->extraVindueInterne))
                    $update_record['extraVindueInterne'] = @$data->extraVindueInterne;

                if(isset($data->extraVindueInternecalculatedprice))
                    $update_record['extraVindueInternecalculatedprice'] = @$data->extraVindueInternecalculatedprice;

                if(isset($data->extraVindueAfrensning))
                    $update_record['extraVindueAfrensning'] = @$data->extraVindueAfrensning;

                if(isset($data->extraVindueAfrensningcalculatedprice))
                    $update_record['extraVindueAfrensningcalculatedprice'] = @$data->extraVindueAfrensningcalculatedprice;

                if(isset($data->extraVindueAndet))
                    $update_record['extraVindueAndet'] = @$data->extraVindueAndet;

                if(isset($data->extraVindueAndetcalculatedprice))
                    $update_record['extraVindueAndetcalculatedprice'] = @$data->extraVindueAndetcalculatedprice;

                if(isset($data->extraGulvPolish))
                    $update_record['extraGulvPolish'] = @$data->extraGulvPolish;

                if(isset($data->extraGulvOliering))
                    $update_record['extraGulvOliering'] = @$data->extraGulvOliering;

                if(isset($data->extraGulvOpskuring))
                    $update_record['extraGulvOpskuring'] = @$data->extraGulvOpskuring;

                if(isset($data->extraGulvPolering))
                    $update_record['extraGulvPolering'] = @$data->extraGulvPolering;

                if(isset($data->extraGulvAfrensning))
                    $update_record['extraGulvAfrensning'] = @$data->extraGulvAfrensning;

                if(isset($data->extraGulvFortjeneste))
                    $update_record['extraGulvFortjeneste'] = @$data->extraGulvFortjeneste;

                if(isset($data->calculatedpriceGulv))
                    $update_record['calculatedpriceGulv'] = @$data->calculatedpriceGulv;

                if(isset($data->txtLokalerId))
                    $update_record['txtLokalerId'] = @json_encode($data->txtLokalerId);

                if(isset($data->txtLokalerValue))
                    $update_record['txtLokalerValue'] = @json_encode($data->txtLokalerValue);

                if(isset($data->defaultLokaleProcent))
                    $update_record['defaultLokaleProcent'] = @json_encode($data->defaultLokaleProcent);
                if(count((array)$update_record) > 0 )
                {
                    DB::table('tilbud')
                        ->where('id','=',$record->id)
                        ->update($update_record);
                }
            }
            return "<a href='".secure_url('getShiftData/'.($start+100))."'>Again Call</a>";
        }
        else 
        {
            die('Done');    
        }
    }

    public function shiftDataLimit(Request $request, $start_id, $end_id)
    {
        // 4129 4013 4243
        // $records = DB::table('tilbud')->where('id', '=', 4243)->orderBy('id', 'ASC')->get();
        // $input = array();
        // $records = DB::table('tilbud')->orderBy('id', 'ASC')->offset($start)->limit(100)->get();
        try 
        {
            $temp = 0;
            if($start_id > $end_id)
            {
                $temp = $start_id;
                $start_id = $end_id;
                $end_id = $temp;
            }
            elseif($start_id < $end_id)
            {
                
            }
            $records = DB::table('tilbud')->whereBetween('id', [$start_id, $end_id])->orderBy('id', 'ASC')->get();
            if(!empty($records) && count($records) > 0)
            {
                foreach($records as $i=>$record)
                {
                    $data = [];
                    $data = json_decode($record->tilbudsData);

                    echo 'tilbud_id === '.$record->id.'<br>';
                    DB::table('tilbud_details')->where('tilbud_id','=',$record->id)->delete();
                    $index = 0;
                    // echo "<pre>";
                    // print_r($record->tilbudsData);
                    // echo "</pre>";
                    if(!empty($data->lokalebetegnelse))
                    {
                        foreach($data->lokalebetegnelse as $r=>$lokalebetegnelse)
                        {


                            DB::table('tilbud_details')
                                ->insert(array(
                                                'tilbud_id'=>@$record->id,
                                                'row_index' =>@$index,
                                                'row_key'=>@$r,
                                                'lokalebetegnelse'=>!empty($lokalebetegnelse)?@$lokalebetegnelse:'',
                                                'lokalebetegnelse_trans'=>!empty($data->lokalebetegnelse_trans->$r)?@$data->lokalebetegnelse_trans->$r:'',
                                                'lokaletype'=>@$data->lokaletype->$r,
                                                'kvm'=>@$this->cnv($data->kvm->$r),
                                                'hverdag'=>@$data->hverdag->$r,
                                                'procent'=> (isset($data->procent) && isset($data->procent->$r) && stristr(@$data->procent->$r,',')) ? str_replace(',','.',str_replace('.','',@$data->procent->$r)) : @$data->procent->$r,
                                                'floortype'=>@$data->floortype->$r,
                                                'floorcode'=>@$data->floorcode->$r,
                                                'bemaerkning'=>!empty($data->bemaerkning->$r)?@$data->bemaerkning->$r:'',
                                                'bemaerkning_trans'=>!empty($data->bemaerkning_trans->$r)?@$data->bemaerkning_trans->$r:'',
                                                'sideskift_val'=>@$data->sideskift_val->$r,
                                                'sideskift'=>@$data->sideskift->$r
                                            ));	
                            echo '$nbsp; tilbud_id === '.$r.' ==== '.$record->id.'<br>';
                            $index++;
                        }
                    }
                    $update_record = array();
                
                
                if(isset($data->kundeNewOrOld))
                    $update_record['kundeNewOrOld'] = @$data->kundeNewOrOld;

                if(isset($data->ren_hverdag))
                    $update_record['ren_hverdag'] = @$data->ren_hverdag;

                if(isset($data->dato))
                    $update_record['dato'] = @$data->dato;

                if(isset($data->timeloen))
                    $update_record['timeloen'] = @$data->timeloen;

                if(isset($data->materiale))
                    $update_record['materiale'] = @$data->materiale;

                if(isset($data->loentillaeg))
                    $update_record['loentillaeg'] = @$data->loentillaeg;

                if(isset($data->medarbjeder))
                    $update_record['medarbjeder'] = @$data->medarbjeder;

                if(isset($data->aften))
                    $update_record['aften'] = @$data->aften;

                if(isset($data->nat))
                    $update_record['nat'] = @$data->nat;

                if(isset($data->weekend))
                    $update_record['weekend'] = @$data->weekend;

                if(isset($data->lokaletypeValue))
                    $update_record['lokaletypeValue'] = @$data->lokaletypeValue;
                
                /*if(!empty($data->extraAntalKvadratmeter))
                    $update_record['extraAntalKvadratmeter'] = @$data->extraAntalKvadratmeter;
                
                if(!empty($data->extraKvadratmeterPris))
                    $update_record['extraKvadratmeterPris'] = @$data->extraKvadratmeterPris;

                if(!empty($data->extraTidsforbrug))
                    $update_record['extraTidsforbrug'] = @$data->extraTidsforbrug;

                if(!empty($data->extraTimepris))
                    $update_record['extraTimepris'] = @$data->extraTimepris;*/

                if(isset($data->extraHoved))
                    $update_record['extraHoved'] = @$data->extraHoved;

                if(isset($data->extraHovedNote))
                    $update_record['extraHovedNote'] = @$data->extraHovedNote;

                if(isset($data->extraKoersel))
                    $update_record['extraKoersel'] = @$data->extraKoersel;
                else
                    $update_record['extraKoersel'] = '';

                if(isset($data->extraKoerselNote))
                    $update_record['extraKoerselNote'] = @$data->extraKoerselNote;
                else
                    $update_record['extraKoerselNote'] = '';

                if(isset($data->extraRent))
                    $update_record['extraRent'] = @$data->extraRent;
                else
                    $update_record['extraRent'] = '';

                if(isset($data->extraRentNote))
                    $update_record['extraRentNote'] = @$data->extraRentNote;
                else
                    $update_record['extraRentNote'] = '';

                if(isset($data->extraOevrige))
                    $update_record['extraOevrige'] = @$data->extraOevrige;
                else
                    $update_record['extraOevrige'] = '';

                if(isset($data->extraOevrigeNote))
                    $update_record['extraOevrigeNote'] = @$data->extraOevrigeNote;
                else
                    $update_record['extraOevrigeNote'] = '';

                if(isset($data->extraPeriod))
                    $update_record['extraPeriod'] = @$data->extraPeriod;
                else
                    $update_record['extraPeriod'] = '';

                if(isset($data->extraPeriodNote))
                    $update_record['extraPeriodNote'] = @$data->extraPeriodNote;
                else
                    $update_record['extraPeriodNote'] = '';

                if(isset($data->extraTime))
                    $update_record['extraTime'] = @$data->extraTime;
                else
                    $update_record['extraTime'] = '';
                
                if(isset($data->extraTimeNote))
                    $update_record['extraTimeNote'] = @$data->extraTimeNote;
                else
                    $update_record['extraTimeNote'] = '';

                if(isset($data->extraWalking))
                    $update_record['extraWalking'] = @$data->extraWalking;
                else
                    $update_record['extraWalking'] = '';

                if(isset($data->extraWalkingNote))
                    $update_record['extraWalkingNote'] = @$data->extraWalkingNote;
                else
                    $update_record['extraWalkingNote'] = '';

                if(isset($data->calculatedtimeHour))
                    $update_record['calculatedtimeHour'] = @$data->calculatedtimeHour;

                if(isset($data->calculatedtimeMin))
                    $update_record['calculatedtimeMin'] = @$data->calculatedtimeMin;

                if(isset($data->timeBonusAften))
                    $update_record['timeBonusAften'] = @$data->timeBonusAften;
                else
                    $update_record['timeBonusAften'] = '';

                if(isset($data->timeBonusNat))
                    $update_record['timeBonusNat'] = @$data->timeBonusNat;
                else
                    $update_record['timeBonusNat'] = '';

                if(isset($data->timeBonusWeekend))
                    $update_record['timeBonusWeekend'] = @$data->timeBonusWeekend;
                else
                    $update_record['timeBonusWeekend'] = '';

                if(isset($data->calculatedprice))
                    $update_record['calculatedprice'] = @$data->calculatedprice;

                if(isset($data->skabelon))
                    $update_record['skabelon'] = @$data->skabelon;

                if(isset($data->dokumenterSorted))
                    $update_record['dokumenterSorted'] = @$data->dokumenterSorted;

                if(isset($data->dokumenterSorted_cus))
                    $update_record['dokumenterSorted_cus'] = @$data->dokumenterSorted_cus;

                if(isset($data->old_template_selected))
                    $update_record['old_template_selected'] = @$data->old_template_selected;

                if(isset($data->new_template_selected))
                    $update_record['new_template_selected'] = @$data->new_template_selected;

                if(isset($data->dokumenterSorted_cus_smp_new))
                    $update_record['dokumenterSorted_cus_smp_new'] = @$data->dokumenterSorted_cus_smp_new;

                if(!empty($data->priceNormal))
                    $update_record['priceNormal'] = @$data->priceNormal;
                else
                    $update_record['priceNormal'] = 0.00;

                if(!empty($data->priceVindueIndvendige))
                    $update_record['priceVindueIndvendige'] = @$data->priceVindueIndvendige;
                else
                    $update_record['priceVindueIndvendige'] = 0.00;

                if(!empty($data->priceVindueUdvendige))
                    $update_record['priceVindueUdvendige'] = @$data->priceVindueUdvendige;
                else
                    $update_record['priceVindueUdvendige'] = 0.00;

                if(!empty($data->priceVindueInterne))
                    $update_record['priceVindueInterne'] = @$data->priceVindueInterne;
                else
                    $update_record['priceVindueInterne'] = 0.00;

                if(!empty($data->priceVindueAfrensning))
                    $update_record['priceVindueAfrensning'] = @$data->priceVindueAfrensning;
                else
                    $update_record['priceVindueAfrensning'] = 0.00;

                if(!empty($data->priceVindueAndet))
                    $update_record['priceVindueAndet'] = @$data->priceVindueAndet;
                else
                    $update_record['priceVindueAndet'] = 0.00;

                if(!empty($data->priceGulv))
                    $update_record['priceGulv'] = @$data->priceGulv;
                else
                    $update_record['priceGulv'] = 0.00;

                if(isset($data->submit))
                    $update_record['submit'] = @$data->submit;

                if(isset($data->extraVindueFortjeneste))
                    $update_record['extraVindueFortjeneste'] = @$data->extraVindueFortjeneste;

                if(isset($data->extraVindueIndvendige))
                    $update_record['extraVindueIndvendige'] = @$data->extraVindueIndvendige;

                if(isset($data->extraVindueIndvendigecalculatedprice))
                    $update_record['extraVindueIndvendigecalculatedprice'] = @$data->extraVindueIndvendigecalculatedprice;

                if(isset($data->extraVindueUdvendige))
                    $update_record['extraVindueUdvendige'] = @$data->extraVindueUdvendige;

                if(isset($data->extraVindueUdvendigecalculatedprice))
                    $update_record['extraVindueUdvendigecalculatedprice'] = @$data->extraVindueUdvendigecalculatedprice;

                if(isset($data->extraVindueInterne))
                    $update_record['extraVindueInterne'] = @$data->extraVindueInterne;

                if(isset($data->extraVindueInternecalculatedprice))
                    $update_record['extraVindueInternecalculatedprice'] = @$data->extraVindueInternecalculatedprice;

                if(isset($data->extraVindueAfrensning))
                    $update_record['extraVindueAfrensning'] = @$data->extraVindueAfrensning;

                if(isset($data->extraVindueAfrensningcalculatedprice))
                    $update_record['extraVindueAfrensningcalculatedprice'] = @$data->extraVindueAfrensningcalculatedprice;

                if(isset($data->extraVindueAndet))
                    $update_record['extraVindueAndet'] = @$data->extraVindueAndet;

                if(isset($data->extraVindueAndetcalculatedprice))
                    $update_record['extraVindueAndetcalculatedprice'] = @$data->extraVindueAndetcalculatedprice;

                if(isset($data->extraGulvPolish))
                    $update_record['extraGulvPolish'] = @$data->extraGulvPolish;

                if(isset($data->extraGulvOliering))
                    $update_record['extraGulvOliering'] = @$data->extraGulvOliering;

                if(isset($data->extraGulvOpskuring))
                    $update_record['extraGulvOpskuring'] = @$data->extraGulvOpskuring;

                if(isset($data->extraGulvPolering))
                    $update_record['extraGulvPolering'] = @$data->extraGulvPolering;

                if(isset($data->extraGulvAfrensning))
                    $update_record['extraGulvAfrensning'] = @$data->extraGulvAfrensning;

                if(isset($data->extraGulvFortjeneste))
                    $update_record['extraGulvFortjeneste'] = @$data->extraGulvFortjeneste;

                if(isset($data->calculatedpriceGulv))
                    $update_record['calculatedpriceGulv'] = @$data->calculatedpriceGulv;

                if(isset($data->txtLokalerId))
                    $update_record['txtLokalerId'] = @json_encode($data->txtLokalerId);

                if(isset($data->txtLokalerValue))
                    $update_record['txtLokalerValue'] = @json_encode($data->txtLokalerValue);

                if(isset($data->defaultLokaleProcent))
                    $update_record['defaultLokaleProcent'] = @json_encode($data->defaultLokaleProcent);
                if(count((array)$update_record) > 0 )
                {
                        DB::table('tilbud')
                            ->where('id','=',$record->id)
                            ->update($update_record);
                    }
                }
                // die();
                return "Done";
            }
            else 
            {
                
                die('No more record available');    
            }
        } 
        catch(\Exception $e)
        {
            Log::channel('custom')->critical('Please check the url__'.$e->getMessage());
            die('Please check the url');
        }      
    }

    public function savedLine(Request $request)
    {
        $input = array();
        $input = @$request->post();
        $input['kvm'] = $this->cnv($input['kvm']);
        if(isset($input['tdid']) && $input['tdid'] > 0 )
        {
            try 
            {
                DB::table('tilbud_details')
                    ->where('id','=',@$input['tdid'])
                    ->update(array(
                        'row_key' => @$input['row_key'],
                        'lokalebetegnelse' => @$input['lokalebetegnelse'],
                        'lokalebetegnelse_trans'	=> @$input['lokalebetegnelse_trans'],
                        'lokaletype' => @$input['lokaletype'],
                        'kvm' => @$input['kvm'],
                        'hverdag' => @$input['hverdag'],
                        'procent' => @$input['procent'],
                        'floortype' => @$input['floortype'],
                        'floorcode' => @$input['floorcode'],
                        'bemaerkning' => @$input['bemaerkning'],
                        'bemaerkning_trans' => @$input['bemaerkning_trans'],
                        'sideskift_val' => @$input['sideskift_val'],
                        'sideskift' => @$input['sideskift']
                    ));
                return 1;
            } 
            catch(\Exception $e)
            {
                $myretval = "0__E__2__TC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                return $myretval;
                // Log::channel('custom')->critical('0__E__2__TilbudController__'.$e->getMessage());
                // return "0__E";
            }
            
        }
        else 
        {
            try 
            {
                
                return 1;
            } 
            catch(\Exception $e)
            {
                $myretval = "0__E__3__TC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                return $myretval;
                // Log::channel('custom')->critical('0__E__3__TilbudController__'.$e->getMessage());
                // return "0__E";
            } 
        }
        
    }
}

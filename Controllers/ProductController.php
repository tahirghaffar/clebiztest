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

class ProductController extends Controller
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

    public function getProductSubscription($mode, $mode_type)
    {
        try{
                $userid = Auth::user()->id;
                $fetchCompany = $this->fetchCompany();
                // $currentDate = strtotime(date('Y-m-d H:i:s'));
                $result = [];
                $checkDate = date('Y-m-d H:i:s');
                $usubs_data_count = 0;
                $result = DB::table('users_subscription')
                    ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
                    ->where("users_subscription.usubs_user_id", '=', $userid)
                    ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
                    ->orderBy('users_subscription.id', 'desc')
                    ->orderBy('users_subscription.usubs_active', 'desc')
                    ->orderBy('date_created', 'desc')
                    ->where("users_subscription.usubs_end_date", '>=',$checkDate)
                    ->where('users_subscription.usubs_mode', '=', $mode)
                    ->Where('users_subscription.usubs_mode_type', '=', $mode_type)
                    ->groupBy('users_subscription.id')
                    ->select(array('users_subscription.id',
                        "users_payments.charge_id",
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
                        'users_subscription.usubs_cancel_date',
                        'users_subscription.usubs_user_id',
                        'users_subscription.usubs_user_email',
                        'users_subscription.usubs_mode_type'
                    ))->first();
                return (array)$result;
        }
        catch(\Exception $e)
        {
            return 'Error';
        }
    }

    public function index()
    {
        // die('423333333333333333');
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {

            $checkout_session_p1 = $this->stripeCheckout(Config::get('stripe.stripe_products.translation_product'), 'prod1', 'subscription');
            $checkout_session_p2 = $this->stripeCheckout(Config::get('stripe.stripe_products.updated_features_product'), 'prod2', 'subscription');
            $checkout_session_p3 = $this->stripeCheckout(Config::get('stripe.stripe_products.basisydelse_product'), 'prod3', 'subscription');

            $requestProduct1 = $this->getProductSubscription('subscription', 'prod_translation');
            $requestProduct2 = $this->getProductSubscription('subscription', 'prod_updated_feature');
            $requestProduct3 = $this->getProductSubscription('subscription', 'prod_basisydelse');
            /*echo "<pre>";
            print_r($requestProduct1);
            print_r($requestProduct2);
            print_r($requestProduct3);
            // print_r($checkout_session_p2);
            // print_r($checkout_session_p3);
            echo "</pre>";
            die();*/
        
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $mainheading = 'Abonnement';
            $has_admin = $this->has_access('is_admin');
            $menu = 'abonnement';
            $userid = Auth::user()->id;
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
                                            'companies.setting_payment', 
                                            'companies.c_modul_translate',
                                            'companies.c_modul_new_feature',
                                            'companies.c_modul_basisydelse'
                                        ));
            // echo "<pre>";
            // print_r($fetchCompany);
            // echo "</pre>";
            // die();
            $subs_paid = 0;
            if($fetchCompany->member_ship == "pro")
            {
                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                if($subs)
                {
                    $subs_paid = 1;
                }
            }

            // echo $checkout_session_p1->url.'<br>';
            // echo $checkout_session_p1->status.'<br>';
            // echo $checkout_session_p2->url.'<br>';
            // echo $checkout_session_p3->url.'<br>';
            // die();                                             

            if(isset($id) && $id == 1 )
            {

                return view('abonnement/product', [
                                                    'mainheading' => @$mainheading, 
                                                    'fetchCompany' => @$fetchCompany,
                                                    'has_admin' => @$has_admin,
                                                    'menu' => @$menu,
                                                    'user_email' => Auth::user()->email,
                                                    'subs_paid' => $subs_paid,
                                                    'warning' => 'You do not have any Subscription or Quota',
                                                    'checkout_session_p1' => $checkout_session_p1->url,
                                                    'checkout_session_p1_status' => $checkout_session_p1->status,
                                                    'checkout_session_p1_amount_subtotal' => $checkout_session_p1->amount_subtotal,
                                                    'checkout_session_p1_error_msg' => $checkout_session_p1->checkerror_msg,
                                                    'checkout_session_p2' => $checkout_session_p2->url,
                                                    'checkout_session_p2_status' => $checkout_session_p2->status,
                                                    'checkout_session_p2_amount_subtotal' => $checkout_session_p2->amount_subtotal,
                                                    'checkout_session_p2_error_msg' => $checkout_session_p2->checkerror_msg,
                                                    'checkout_session_p3' => $checkout_session_p3->url,
                                                    'checkout_session_p3_status' => $checkout_session_p3->status,
                                                    'checkout_session_p3_amount_subtotal' => $checkout_session_p3->amount_subtotal,
                                                    'checkout_session_p3_error_msg' => $checkout_session_p3->checkerror_msg,
                                                    'requestProduct1' => $requestProduct1,
                                                    'requestProduct2' => $requestProduct2,
                                                    'requestProduct3' => $requestProduct3
                                                ]);



            }
            else 
            {
                return view('abonnement/product', [
                                                    'mainheading' => @$mainheading, 
                                                    'fetchCompany' => @$fetchCompany,
                                                    'has_admin' => @$has_admin,
                                                    'menu' => @$menu,
                                                    'user_email' => Auth::user()->email,
                                                    'subs_paid' => $subs_paid,
                                                    'checkout_session_p1' => $checkout_session_p1->url,
                                                    'checkout_session_p1_status' => $checkout_session_p1->status,
                                                    'checkout_session_p1_amount_subtotal' => $checkout_session_p1->amount_subtotal,
                                                    'checkout_session_p1_error_msg' => $checkout_session_p1->checkerror_msg,
                                                    'checkout_session_p2' => $checkout_session_p2->url,
                                                    'checkout_session_p2_status' => $checkout_session_p2->status,
                                                    'checkout_session_p2_amount_subtotal' => $checkout_session_p2->amount_subtotal,
                                                    'checkout_session_p2_error_msg' => $checkout_session_p2->checkerror_msg,
                                                    'checkout_session_p3' => $checkout_session_p3->url,
                                                    'checkout_session_p3_status' => $checkout_session_p3->status,
                                                    'checkout_session_p3_amount_subtotal' => $checkout_session_p3->amount_subtotal,
                                                    'checkout_session_p3_error_msg' => $checkout_session_p3->checkerror_msg,
                                                    'requestProduct1' => $requestProduct1,
                                                    'requestProduct2' => $requestProduct2,
                                                    'requestProduct3' => $requestProduct3
                                                ]);
            }
           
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
                                    ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment'));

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
                                    ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment'));
                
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
                                    ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment'));
                if($fetchCompany->member_ship == 'basis')
                {
                    return Redirect::to('kunder/subscribe?e=1')->with( 'company', $fetchCompany )
                                                            ->with( 'user_email', Auth::user()->email )
                                                            ->with( 'warning', 'You do not have Subscription to continue for this operation' );
                }
                DB::table('tilbud')->where('id','=',$id)->delete();
                return Redirect::to('tilbud')->with('message','Dit tilbud er nu slettet.');
            }
        }
    }
    public function saveTekstTilbud(Request $request, $id)
    {
        $input = array();
        $input = $request->input();

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment'));
        
        //  echo "<pre>";
        //     print_r($input);
        //     echo "</pre>";
        //     die('dsadasdasd');
        
            $files = glob(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/*'));
            if(count($files)>0){
                foreach($files as $file){
                    if(is_file($file))
                        @unlink($file);
                }
            }

            DB::table('skabeloner')
                ->where('company_id','=',$fetchCompany->id)
                ->where('titel','=',$id)
                ->update(array(
                                'indhold' => json_encode(str_replace("\\\"", "\"", $input))
                        ));
            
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
                    <div>" . str_replace($searchList,$replaceList,$input["contentForside"]) . "</div>
                  </div>
                  ".$footer_forside."<span>" . str_replace($searchList,$replaceList,$input["contentCFooter"]) . "</span></footer></body></html>");

            $getSkabelon = DB::table('skabeloner')
                                ->where('titel','=',$id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->first('custom_template');

            $tester = array();
            if($getSkabelon->custom_template!=3)
            {
                if($getSkabelon->custom_template==1)
                {
                    // echo "<pre>";
                    // print_r($input['contentNservice']);
                    // echo "</pre>";
                    // die();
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
            if($getSkabelon->custom_template==1) {
                $page_comt="<style> @page { margin: 120px 0px 64px 64px; position: fixed; right: 0px; } #header { position: fixed; left: 0px; top: -100px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } .pagebreak{page-break-before: always;}</style>";
            }
            elseif($getSkabelon->custom_template==3)
            {
                foreach($tester as $t)
                {
                    $content =  $input["content".$t["Stor"]];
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
                //Parse content =
                $content =  $input["content".$t["Stor"]];

                //$content = str_replace('&oslash;','<span style="font-family:Verdana">&oslash;</span>',$content);
                //$content = str_replace('&Oslash;','<span style="font-family:Verdana">&Oslash;</span>',$content);
                //$content = str_replace('&aelig;','<span style="font-family:Verdana">&aelig;</span>',$content);
                //$content = str_replace('&Aelig;','<span style="font-family:Verdana">&Aelig;</span>',$content);
                //$content = str_replace('&eacute;','<span style="font-family:Verdana">&eacute;</span>',$content);
                //$content = str_replace('&Eacute;','<span style="font-family:Verdana">&Eacute;</span>',$content);
                //$content = str_replace('&aring;','<span style="font-family:Verdana">&aring;</span>',$content);
                //$content = str_replace('&Aring;','<span style="font-family:Verdana">&Aring;</span>',$content);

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

//            if($fetchCompany->id == 346){
//                echo "<pre>";
//                print_r($html);
//                echo "</pre>";
//                exit('dddddddddd');
//            }
            // print_r($html);
            // exit;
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

            if($getSkabelon->custom_template!=3) {

                if($getSkabelon->custom_template==1) {

                    foreach(explode(",",$data->dokumenterSorted_cus) as $d)
                    {

                        if($d[0] == "s")
                        {

                            if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                            if(substr($d, 5) == 'intro') { $n   = 'Index'; }
                            if(substr($d, 5) == 'tilbud') { $n  = 'Intro'; }
                            if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                            if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                            // if(substr($d, 5) == 'nservice') { $n = 'Service'; }
                            if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService'  || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                            if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
                            // if(substr($d, 5) == 'eservice') { $n = 'Serviceaftale'; }
                            // if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                            // if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                            // if(substr($d, 5) == 'personal') { $n = 'Personale'; }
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
                foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
                {

                    if($d[0] == "s")
                    {

                        if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                        if(substr($d, 5) == 'intro') { $n = 'Index'; }
                        if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                        if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
                        if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                        if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                        /* if(substr($d, 5) == 'nservice') { $n = 'Service'; }
                        if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
                        if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                        if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                        if(substr($d, 5) == 'personal') { $n = 'Personale'; }
                        if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; } */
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
            $filesToMerge = array();

            foreach($sider as $s)
            {
                if($s["type"] == "s")
                {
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
            //if(in_array($userid, array(545,565,566,567))){

            //return Redirect::to('member/tilbud')->with('iframe', URL::base().'/pdf-gen/dompdf/GeneratePDF2.php?X='.md5($fetchCompany->id).'&I='.$id.'')->with('message','PDF Generating...');
            //echo "<pre>";
            //print_r(URL::base().'/pdf-gen/dompdf/GeneratePDF2.php?X='.md5($fetchCompany->id).'&I='.$id.'');
            //exit();
            //} else {
            file_put_contents(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/filer.txt'), json_encode($filesToMerge));
            // return Redirect::to('tilbud')->with('iframe',url('/pdf-gen/dompdf/GeneratePDF2.php?X='.md5($fetchCompany->id).'&I='.$id))->with('message','Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.');
            return Redirect::to('tilbud')->with('iframe',secure_url('/generate-pdf?X='.md5($fetchCompany->id).'&I='.$id))->with('message','Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.');
            
            //return Redirect::to('member/tilbud')->with(array(
            //    'iframe' => URL::base().'/pdf-gen/dompdf/GeneratePDF2.php?X='.md5($fetchCompany->id).'&I='.$id.'',
            //    'message'=>'Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.',
            //    'tgh' => 'testing'
            //    )
            //);


            //}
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
                                    'companies.member_ship','companies.setting_offers','companies.setting_payment','companies.setting_lokaletypes','companies.c_modul_translate'));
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
                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //  CHECKING BY TABLE COUNT
                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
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
                                                    'dokumenter'   => $dokumenter
                                                    
                                                ]);
            }
            //  IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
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
                                                'companies.c_modul_translate'
                                            ));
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
                                                    'dokumenter'         => $dokumenter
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
            if($this->isTilbud($id) && isset($id))
            {

                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = $this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany =DB::table('companies')
                ->join('users_companies','users_companies.company_id','=','companies.id')
                ->where('users_companies.user_id','=',Auth::user()->id)
                ->first(array('companies.*'));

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
            echo 'Y__<input type="hidden" name="txtLokalerId['.@$input['lokaletype'].']" id="txtLokalerId_'.@$input['lokaletype'].'" class="form-control" value="'.@$input['lokaletype'].'"><input type="hidden" name="txtLokalerValue['.@$input['lokaletype'].']" id="txtLokalerValue_'.$input['lokaletype'].'" class="form-control" value="'.$input['lokaletypeValue'].'">';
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
            $custom_template    =   0;
            $selected_template=@$input["skabelon"];
            $relation   =   0;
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
                    $relation           =   1;
                    $custom_template    =   1;
                }
                else
                {
                    $relation           =   0;
                    $custom_template    =   0;
                }
            }
            else
            {
                $relation           =   3;
                $custom_template    =   3;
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
                    'custom_template'   => @$custom_template,
                    'type' => @$skabelon->type
                ));
        }
        else
        {
            DB::table('skabeloner')
                ->where('company_id','=',@$fetchCompany->id)
                ->where('titel','=',@$id)
                ->update(array(
                    'template'  => @$selected_template,
                    'indhold'   => @$skabelon->indhold,
                    'relation'  => @$relation,
                    'custom_template'   => @$custom_template,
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
    public function opretTilbud(Request $request)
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
                    //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                    if($fetchCompany->member_ship == "pro")
                    {
                        $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                        
                        if(!empty($subs))
                            $verify_kunder = 1;
                    }
                    else
                    {
                        //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                        //  CHECKING BY TABLE COUNT
                        //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                        $kunder_count = DB::table('kunder')
                                            ->where('company_id', '=', $fetchCompany->id)
                                            ->count();
                        
                        if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            
                            //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
            //  IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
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
                            //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //  CHECKING BY TABLE COUNT
                                //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
                //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                //  CHECKING BY TABLE COUNT
                //  IF COMPANY CREATE ANY TILBUD AS PER REQUIREMENTS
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
                            //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //  CHECKING BY TABLE COUNT
                                //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
                    //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');   
                    
                    //  IF PAYMENT EXIST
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
                                //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                                if($fetchCompany->member_ship == "pro")
                                {
                                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                    
                                    if(!empty($subs))
                                        $verify_kunder = 1;
                                }
                                else
                                {
                                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                    //  CHECKING BY TABLE COUNT
                                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                    $kunder_count = DB::table('kunder')
                                                        ->where('company_id', '=', $fetchCompany->id)
                                                        ->count();
                                    
                                    if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                    {
                                        $verify_kunder = 1;
                                    }
                                    else
                                    {
                                        
                                        //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
            $skabelon = DB::table('skabeloner')->where('titel','=',$id)->orderby('id','DESC')->first('relation');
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


}

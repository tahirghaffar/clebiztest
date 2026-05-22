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

class AbonnementController extends Controller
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

            $mainheading = 'Abonnement';
            $has_admin = $this->has_access('is_admin');
            $menu = 'abonnement';
            $userid = Auth::user()->id;
            $fetchCompany = array();

            //	GET USER COMPANY
            $fetchCompany = $this->fetchCompany();

            
        
            //	GET USER LAST SUBSCRIPTION THROUGH MOST RECENT START DATE
            $usubs_data = DB::table('users_subscription')
                            ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
                            ->where("users_subscription.usubs_user_id", '=', $userid)
                            ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
                            // ->whereIn( 'users_subscription.usubs_mode_type', array('single_payment', 'dual_payment', 'subscription'))
                            // ->where("users_subscription.usubs_mode_type", "=", NULL)
                            ->where(function($query)
                                    {
                                        $query->where('users_subscription.usubs_mode_type', '=', NULL);
                                        $query->orWhere('users_subscription.usubs_mode_type', '=', 'subscription');
                                        $query->orWhere('users_subscription.usubs_mode_type', '=', 'dual_payment');
                                        $query->orWhere('users_subscription.usubs_mode_type', '=', 'single_payment');
                                        $query->orWhere('users_subscription.usubs_mode_type', '=', 'prod_translation');
                                        $query->orWhere('users_subscription.usubs_mode_type', '=', 'prod_updated_feature');
                                        $query->orWhere('users_subscription.usubs_mode_type', '=', 'prod_basisydelse');
                                    })
                            ->orderBy('users_subscription.usubs_active', 'desc')
                            ->orderBy('users_subscription.date_created', 'desc')
                            ->groupBy('users_subscription.id')
                            ->get(array('users_subscription.id',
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
                                    ));
            // echo "<pre>";
            // // echo $userid;
            // // echo $fetchCompany->id;
            // print_r($usubs_data);
            // echo "</pre>";
            // die();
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
            // echo "<pre>";
            // print_r($tilbud);
            // echo "</pre>";
            // die();
            return view('abonnement/subscriptioninfo', [
                                            'mainheading' => $mainheading, 
                                            'fetchCompany' => $fetchCompany,
                                            'has_admin' => $has_admin,
                                            'menu' => $menu,
                                            'userid' => $userid,
                                            'usubs_data' => $usubs_data,
                                            'kota' => $kota
                                        ]);
            // die('333333333333333333');
        }
    }

    public function postCancel(Request $request)
    {
        $input = [];
        $input = @$request->post();
        if(empty($input['cancel_reason']))
        {
            $input['cancel_reason'] = 1;
        }

        $company_info =DB::table('companies')
							->join('users_companies','users_companies.company_id','=','companies.id')
							->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id', 
                                        'companies.c_name', 
                                        'companies.c_email', 
                                        'companies.member_ship'));
        
        //	GET USER LAST SUBSCRIPTION THROUGH MOST RECENT START DATE
		if($company_info->member_ship == "pro")
		{
            $usubs = $this->verifyKunderSubscription($company_info->id, 'pro');
            if(!empty($usubs))
            {
                $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
                $name = @$userMetaData->first_name.' '.@$userMetaData->last_name;
                $msg = Config::get('mail_templates.kunder_cancel_subscription');
                $start_date = date('d, M - Y | H:i:s', strtotime($usubs->usubs_start_date));
				$end_date = date('d, M - Y | H:i:s', strtotime($usubs->usubs_end_date));
				$today = date('d, M - Y | H:i:s');

                $update = DB::table('users_subscription')
                                    ->where('usubs_customer_subsid', '=', $usubs->usubs_customer_subsid)
                                    ->where('usubs_customer', '=', $usubs->usubs_customer)
                                    ->where('usubs_user_email', '=', $usubs->usubs_user_email)
                                    ->where('usubs_start_date', '=', $usubs->usubs_start_date)
                                    ->where('usubs_end_date', '=', $usubs->usubs_end_date)
                                    ->update(array(
                                                    'usubs_cancel_reason' => @$input['cancel_reason'],
                                                    'request_email' => @$input['email'],
                                                    'usubs_cancel_status' => 1,
                                                    'date_updated' => date('Y-m-d H:i:s'),
                                                ));
                //	SEND MAIL TO ADMIN
                $mail_body = str_replace(
                    array("@COMPANY@", "@USER_NAME@", "@EMAIL@", "@SUBSCRIPTION@", "@CUSTOMER_ID@", "@SUBSEMAIL@", "@START_DATE@", "@END_DATE@", "@TODAY@" ),
                    array($company_info->c_name, $name, $company_info->c_email, $usubs->usubs_customer_subsid, $usubs->usubs_customer, $usubs->usubs_user_email, $start_date, $end_date, $today ),
                    $msg
                );
                // $mail['email'] = 'ia@wayio.dk';
				// $mail['subject'] = 'Anmodning om annullering af abonnement';
				// $mail['body'] = $mail_body;

				// Message::send(function($message) use ($mail)
				// {
                //     $message->to($mail['email']);
                //     $message->from('no-reply@dev.clebiz.dk', 'Clebiz.dk');
                
                //     $message->subject($mail['subject']);
                //     $message->body($mail['body']);
                //     $message->html(true);
                // });

                //	SEND MAIL TO USER WITH SUBSCRIPTION ENDED DATE
                if(isset($usubs->usubs_end_date) && !empty($usubs->usubs_end_date))
                {
                    if(date('Y-m-d H:i:s') <= date('Y-m-d H:i:s', strtotime('-3 hours', strtotime($usubs->usubs_end_date)) ) )
                    {
                        $service_end = date('d, M - Y | H:i:s', strtotime($usubs->usubs_end_date));
                    }
                    elseif(date('Y-m-d H:i:s') > date('Y-m-d H:i:s', strtotime('-3 hours', strtotime($usubs->usubs_end_date)) ) )
                    {
                        $service_end = date('d, M - Y | H:i:s', strtotime('+1 days', strtotime($usubs->usubs_end_date)) );
                    }
                }
                $msg = Config::get('mail_templates.kunder_cancel_subscription_tokunde');
                $mail_body = str_replace(
                                array("@COMPANY@", "@USER_NAME@", "@EMAIL@","@SERVICE_END_DATE@" , "@TODAY@" ),
                                array($company_info->c_name, $name, $company_info->c_email, $service_end, $today ),
                                $msg
                            );

                // $mail['email'] = $company_info->c_email;
                // $mail['subject'] = 'Anmodning om annullering af abonnement';
                // $mail['body'] = $mail_body;

                // Message::send(function($message) use ($mail)
                // {
                //     $message->to($mail['email']);
                //     $message->from('no-reply@dev.clebiz.dk', 'Clebiz.dk');
                
                //     $message->subject($mail['subject']);
                //     $message->body($mail['body']);
                //     $message->html(true);
                // });

                if(@$input['ret_url'] == 'subscribe')
                {
                    $ret_url = 'kunder/subscribe';
                }
                elseif(@$input['ret_url'] == 'profil')
                {
                    $ret_url = 'profil';
                }
                else
                {
                    $ret_url = 'abonnement';
                }
                return Redirect::to($ret_url)->with('message', 'Der er sendt e-mail til admin');
            }

            if(@$input['ret_url'] == 'subscribe')
            {
                $ret_url = 'kunder/subscribe';
            }
            elseif(@$input['ret_url'] == 'profil')
            {
                $ret_url = 'profil';
            }
            else
            {
                $ret_url = 'abonnement';
            }
            // else
            // {
            //     $ret_url = 'login';
            // }
            return Redirect::to(@$ret_url)->with('warning', 'Noget gik galt');
        }
        return Redirect::to('abonnement');
    }
    public function getUserSubscribe(Request $request, $id='')
    {
        // echo  Auth::user()->email;
        // die();
        $input = [];
        $input = @$request->input();
        $e = '';
        $e = @$input['e'];
        $subs_paid = 0;
        $fetchCompany = [];

        $mainheading = 'Abonnement';

        $has_admin = $this->has_access('is_admin');
        $menu = 'abonnement';

        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;
        // $company_info =DB::table('companies')
		// 						->join('users_companies','users_companies.company_id','=','companies.id')
		// 						->where('users_companies.user_id','=',Auth::user()->id)
        //                         ->first(array('companies.id','companies.c_name','companies.member_ship'));

        $checkout_session_s1 = $this->stripeCheckout(Config::get('stripe.stripe_products.auto_subscription_1'), 's1', 'subscription');
        $checkout_session_sp1 = $this->stripeCheckout(Config::get('stripe.stripe_products.single_cust'), 'p1', 'payment');
        $checkout_session_sp2 = $this->stripeCheckout(Config::get("stripe.stripe_products.dual_cust"), 'p2', 'payment');
        

        $fetchCompany = $this->fetchCompany();
        // echo "<pre>";
        // print_r($company_info);
        // print_r($fetchCompany);
        // echo "</pre>";
        // die();
        $currentDate = strtotime(date('Y-m-d H:i:s'));
        $checkDate = date('Y-m-d H:i:s',strtotime('+30 days', $currentDate));
        // echo $checkDate;
        // die();
        $userid = Auth::user()->id;
        // echo $userid;
        $usubs_data_count = 0;
        $usubs_data_count = DB::table('users_subscription')
        ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
        ->where("users_subscription.usubs_user_id", '=', $userid)
        ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
        ->where("users_subscription.usubs_mode_type", "!=", 'prod_updated_feature')
        ->where("users_subscription.usubs_mode_type", "!=", 'prod_translation')
        ->where("users_subscription.usubs_mode_type", "!=", 'prod_basisydelse')
        ->orderBy('users_subscription.id', 'desc')
        ->orderBy('users_subscription.usubs_active', 'desc')
        ->orderBy('date_created', 'desc')
        ->where("users_subscription.usubs_end_date", '>=',$checkDate)
        // ->skip(0)
        // ->take(2)
        ->count(); 
        
        $usubs_data = DB::table('users_subscription')
        ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
        ->where("users_subscription.usubs_user_id", '=', $userid)
        ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
        ->where("users_subscription.usubs_end_date", '>=',date('Y-m-d H:i:s'))
        ->where("users_subscription.usubs_mode_type", "!=", 'prod_updated_feature')
        ->where("users_subscription.usubs_mode_type", "!=", 'prod_translation')
        ->where("users_subscription.usubs_mode_type", "!=", 'prod_basisydelse')
        ->orderBy('users_subscription.id', 'desc')
        ->orderBy('users_subscription.usubs_active', 'desc')
        ->orderBy('date_created', 'desc')
        ->groupBy('users_subscription.id')
        // ->skip(0)
        // ->take(2)
        ->first('users_subscription.*');

        if($fetchCompany->member_ship == "pro")
        {
            $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
            
            if(!empty($subs))
				$subs_paid = 1;
        }
        if(!empty($id))
	    {
            if($id == 1)
            {
                $msg = "I basisabonnement er upload af csv-fil ikke tilladt.";
            }
            elseif($id == 2)
            {
                $msg = "I basisabonnement er redigeringstilbudet ikke tilladt.";
            }
            elseif($id == 3)
            {
                $msg = "I basisabonnement er produktet ikke tilladt.";
            }
            // die('11111');
            return view('abonnement/subscription', [
                                                            'mainheading' => $mainheading, 
                                                            'fetchCompany' => $fetchCompany,
                                                            'has_admin' => $has_admin,
                                                            'menu' => $menu,
                                                            'user_email' => Auth::user()->email,
                                                            'subs_paid' => $subs_paid,
                                                            'warning' => $msg,
                                                            'usubs_data_count' => $usubs_data_count,
                                                            'e' => $e,
                                                            'usubs_data' => $usubs_data,
                                                            'checkout_session_s1' => $checkout_session_s1->url,
                                                            'checkout_session_s1_status' => $checkout_session_s1->status,
                                                            'checkout_session_sp1' => $checkout_session_sp1->url,
                                                            'checkout_session_sp2' => $checkout_session_sp2->url
                                                        ]);
            // return View::make('member.subscription')->with( 'company', $company_info )
			// 												->with( 'user_email', Sentry::user()->email )
			// 												->with( 'subs_paid', $subs_paid )
			// 												->with( 'warning', $msg );
        }
        else
        {
    
            return view('abonnement/subscription', [
                                                        'mainheading' => $mainheading, 
                                                        'fetchCompany' => $fetchCompany,
                                                        'has_admin' => $has_admin,
                                                        'menu' => $menu,
                                                        'user_email' => Auth::user()->email,
                                                        'subs_paid' => $subs_paid,
                                                        'usubs_data_count' => $usubs_data_count,
                                                        'e' => $e,
                                                        'usubs_data' => $usubs_data,
                                                        'checkout_session_s1' => $checkout_session_s1->url,
                                                        'checkout_session_s1_status' => $checkout_session_s1->status,
                                                        'checkout_session_sp1' => $checkout_session_sp1->url,
                                                        'checkout_session_sp2' => $checkout_session_sp2->url
                                                    ]);
        }
    }

    public function getProduct($id ='')
    {

		\Stripe\Stripe::setApiKey( Config::get('stripe.stripe_skey'));
        $checkout_session_p1 = "https://dev.clebiz.dk";
        try {
            $checkout_session_p1 = \Stripe\Checkout\Session::create([
                'line_items' => [[
                    # Provide the exact Price ID (e.g. pr_1234) of the product you want to sell
                    'price' => Config::get('stripe.stripe_products.translation_product'),
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => secure_url(Config::get('stripe.stripe_url')) . '?status=success&p_id=prod1',
                'cancel_url' => secure_url(Config::get('stripe.stripe_url')) . '?status=cancel',
                'automatic_tax' => [
                    'enabled' => true,
                ],
                'customerEmail' => Auth::user()->email
            ]);

        } catch (\Stripe\Exception\ApiErrorException $e){
            print_r($e);
        }

        $fetchCompany = [];
        $mainheading = 'Abonnement';
        $has_admin = $this->has_access('is_admin');
        $menu = 'abonnement';
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;
        $fetchCompany =DB::table('companies')
								->join('users_companies','users_companies.company_id','=','companies.id')
								->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(); 
        $subs_paid = 0;
        if($fetchCompany->member_ship == "pro")
        {
            $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
            if(!empty($subs))
				$subs_paid = 1;
        }
        if($id == 1)
		{
            return view('abonnement/product', [
                                                'mainheading' => $mainheading, 
                                                'fetchCompany' => $fetchCompany,
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'user_email' => Auth::user()->email,
                                                'subs_paid' => $subs_paid,
                                                'checkout_session_p1' => $checkout_session_p1,
                                                'warning' => 'You do not have any Subscription or Quota'
                                            ]);
        }
        else
        {
            return view('abonnement/product', [
                                                'mainheading' => $mainheading, 
                                                'fetchCompany' => $fetchCompany,
                                                'has_admin' => $has_admin,
                                                'menu' => $menu,
                                                'user_email' => Auth::user()->email,
                                                'checkout_session_p1' => $checkout_session_p1,
                                                'subs_paid' => $subs_paid
                                            ]);
        }
    }


    public function getThankYou(Request $request)
    {
        $input = [];
        $input = @$request->input();
        $p_id = @$input['p_id'];
        $prodtype = @$input['prodtype'];
        if(!empty($input['canceldate']))
        {
            $canceldate = date('d-m-Y H:i:s',@$input['canceldate']);
        }
        else
        {
            $canceldate = '';   
        }
        $fetchCompany = [];
        if($p_id == 'us1')
            $mainheading = 'Unsubscribe kunder';
        else
            $mainheading = 'TAK SKAL DU HAVE';
        $has_admin = $this->has_access('is_admin');
        $menu = '';
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;
        $fetchCompany =DB::table('companies')
								->join('users_companies','users_companies.company_id','=','companies.id')
								->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(); 
        return view('abonnement/thank_you', [
                                            'mainheading' => $mainheading, 
                                            'fetchCompany' => $fetchCompany,
                                            'has_admin' => $has_admin,
                                            'menu' => $menu,
                                            'p_id' => $p_id,
                                            'prodtype' => @$prodtype,
                                            'canceldate' => @$canceldate
                                        ]);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Config;
use Redirect;
use Session;
use DateTime;
use stdClass;
use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    //public $fetchCompany;

    public function fetchCompany()
    {
        if(isset(Auth::user()->id))
        {
            return DB::table('companies')
                ->join('users_companies','users_companies.company_id','=','companies.id')
                ->where('users_companies.user_id','=', Auth::user()->id)
                ->first(array('companies.*'));
        }

    }
    public function verifyProductModule($company_id, $subs_type="")
    {
        
        $verify = [];
        $select = '';
        $verify = DB::table('users_subscription')
						->join('users_payments', 'users_payments.upay_subs_id','=','users_subscription.id')
						->where('users_subscription.usubs_company_id','=',$company_id)
						->where('users_payments.upay_company_id','=', $company_id)
						->whereIn('users_subscription.usubs_status', array('paid', 'succeeded'))
						->where('users_payments.upay_status','=', "succeeded")
						->where('users_subscription.usubs_active','=', 1)
                        ->where('users_subscription.usubs_mode','=', 'payment')
                        ->where( 'users_subscription.usubs_mode_type', '=', $subs_type)
						->select(array(
										'usubs_user_id', 'usubs_company_id', 'usubs_status', 'usubs_mode', 'usubs_kunde_create', 'usubs_tilbud_create','usubs_dokument_create','usubs_skabelon_create', 'users_subscription.id'
                                        ))
                        ->first();
        return $verify;

    }

    public function verifyKunderSubscription($company_id, $subs_type="", $single_verify_type="")
	{
        $verify = [];
        $select = '';
        if($subs_type == 'pro')
        {
            $q_verify = DB::table('companies')
                        ->where('companies.id','=', $company_id)
                        ->where('companies.member_ship','=', 'pro')
                        ->count();
            if($q_verify > 0)
            {
                $verify = true;
            }
            /*$q_verify = DB::table('companies')
                        ->where('companies.id','=', $company_id)
                        ->first(
                            array( "companies.c_modul_forcefully_pro" )
                        );
            if(isset($q_verify->c_modul_forcefully_pro) && $q_verify->c_modul_forcefully_pro == 1)
            {
                $verify = true;
            }
            else 
            {
            
                $today = time();
                $check1hr = date('Y-m-d H:i:s',strtotime('-1 hour -20 minutes',$today));	//	WEBHOOK COMES AFTER 1 Hour

                $verify = DB::table('users_subscription')
                            ->join('users_payments', 'users_payments.upay_subs_id','=','users_subscription.id')
                            ->where('users_subscription.usubs_company_id','=', $company_id)
                            ->where('users_payments.upay_company_id','=', $company_id)
                            ->where('users_payments.upay_status','=', "succeeded")
                            ->whereNotNull( 'usubs_customer_subsid' )
                            ->whereIn( 'usubs_status', array('paid', 'succeeded') ) //	IF WEBHOOK OF INOVICE CAME FIRST
                            // ->where('usubs_end_date', '>', $check1hr)	// CURRENT DATE IS NOT GREATER THEN EXPIRED DATE + 1 Hour & 30 Min
                            ->where( 'usubs_active', '=', 1 )
                            ->where('users_subscription.usubs_user_id', "=", Auth::user()->id)
                            ->where( 'users_subscription.usubs_mode_type', '=', 'subscription')
                            ->first(
                                    array( "users_subscription.id", "usubs_user_id", "usubs_user_email", "usubs_company_id", "usubs_customer", "usubs_customer_subsid", "usubs_status", "usubs_kunde_create", "usubs_tilbud_create", "usubs_start_date", "usubs_end_date", "usubs_active", )
                                );    
            }*/
        }
        else
        {
			$query = DB::table('users_subscription')
						->join('users_payments', 'users_payments.upay_subs_id','=','users_subscription.id')
						->where('users_subscription.usubs_company_id','=',$company_id)
						->where('users_payments.upay_company_id','=', $company_id)
						->where('users_subscription.usubs_status','=', 'succeeded')
						->where('users_payments.upay_status','=', "succeeded")
						->where('users_subscription.usubs_active','=', 1)
                        ->where('users_subscription.usubs_mode','=', 'payment')
                        ->where('users_subscription.usubs_user_id', "=", Auth::user()->id)
                        ->whereIn( 'users_subscription.usubs_mode_type', array('single_payment', 'dual_payment') )
						->select(array(
										'usubs_user_id', 'usubs_company_id', 'usubs_status', 'usubs_mode', 'usubs_kunde_create', 'usubs_tilbud_create','usubs_dokument_create','usubs_skabelon_create', 'users_subscription.id'
										));

            if($single_verify_type == 'kunder')
            {
				$verify = $query->where('users_subscription.usubs_kunde_create', '>', 0)->first();
				$select .= " AND `users_subscription`.`usubs_kunde_create` > 0";	
			}
            else if($single_verify_type == 'tilbud')
            {
				$verify = $query->where('users_subscription.usubs_tilbud_create', '>', 0)->first();
				$select .= " AND `users_subscription`.`usubs_tilbud_create` > 0";
			}
            else if($single_verify_type == 'dokument')
            {
				$verify = $query->where('users_subscription.usubs_dokument_create', '>', 0)->first();
				$select .= " AND `users_subscription`.`usubs_dokument_create` > 0";
			}
            else if($single_verify_type == 'skabelon')
            {
				$verify = $query->where('users_subscription.usubs_skabelon_create', '>', 0)->first();
				$select .= " AND `users_subscription`.`usubs_skabelon_create` > 0";
			}
        }
        // echo "<pre>";
        // print_r($verify);
        // echo "</pre>";
        // if(is_array($verify) && count($verify) > 0)
        //     echo 1;// return true;
        // else
        //     echo 0;// return false;
        // die();
        return $verify;
    }

    public function isActive()
	{
        if(!isset(Auth::user()->id) && empty(Auth::user()->id))
        {
            return Redirect::to('login');

        }
        
        $fetchCompany = $this->fetchCompany();

        if($fetchCompany->member_ship != "pro" && $fetchCompany->member_ship != "basis")
		{
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;
            $mainheading = 'Din konto er deaktiveret'; 
            $has_admin = $this->has_access('is_admin');
            $menu = '';
			return view('abonnement.deaktiveret', [
                'mainheading' => $mainheading, 
                'fetchCompany' => $fetchCompany,
                'has_admin' => $has_admin,
                'menu' => $menu
            ]);
		}
    }

    public function isKunde($id)
	{
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.member_ship'));
        $testKunde = DB::table('kunder')
                        ->where('id','=',$id)
                        ->where('company_id','=',$fetchCompany->id)
                        ->count();
		if($testKunde != 0)
		{
			return true;
		}	
		else
		{
			return "Hov hov - hold dig til dine egne kunder!";
        }
    }
    
    public function isSkabelon($id,$strict = null)
    {
        $fetchCompany = DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.member_ship'));
        $testKunde = DB::table('skabeloner')
                                ->where('id','=',$id)
                                ->first();
        if($testKunde->company_id == $fetchCompany->id || ($testKunde->company_id == 0 && $strict != 'strict'))
        {
            return true;
        }	
        else
        {
            return "Hov hov - hold dig til dine egne skabeloner!";
        }
        
    }

    public function isTilbud($id)
	{
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.member_ship'));
        $testKunde = DB::table('tilbud')
                        ->where('id','=',$id)
                        ->where('company_id','=',$fetchCompany->id)
                        ->count();

		if($testKunde != 0)
		{
			return true;
		}	
		else
		{
			return "Hov hov - hold dig til dine egne kunder!";
		}
		
    }
    
    public function has_access($type)
    {
        $users =DB::table('users')
                            ->where('id','=',Auth::user()->id)
                            ->first();
        $permissions = trim($users->permissions, '"');
        $permissions = trim($permissions, "'");
        $permissions_arr = array();
        $permissions_arr = json_decode($permissions);
        if(!empty($permissions_arr))
        {
            foreach($permissions_arr as $i=>$p_arr)
            {
                if($i == $type)
                {
                    return true;
                    break;
                }
            }
        }
        return false;

    }

    public function Company($id)
    {
        $comp=DB::table('companies')
                    ->where('id','=',$id)
                    ->first(array('c_name'));
        return isset($comp->c_name)?$comp->c_name:'';
    }

    public function extention($value)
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

    public function convert_number_to_words($number)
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
            return $negative . $this->convert_number_to_words(abs($number));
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
                    $string .= $conjunction . $this->convert_number_to_words($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->convert_number_to_words($numBaseUnits) . '' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->convert_number_to_words($remainder);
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

    public function get_client_ip() 
    {
		$ipaddress = '';
		if (isset($_SERVER['HTTP_CLIENT_IP']))
			$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
		else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
		else if(isset($_SERVER['HTTP_X_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
		else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
			$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
		else if(isset($_SERVER['HTTP_FORWARDED']))
			$ipaddress = $_SERVER['HTTP_FORWARDED'];
		else if(isset($_SERVER['REMOTE_ADDR']))
			$ipaddress = $_SERVER['REMOTE_ADDR'];
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
    }
    
    public function generateRandomString($length = 64) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ=@%#^&()';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function cnv($str) {
        $str = str_replace(".", "", $str);
        $str = str_replace(",", ".", $str);
        return (float) $str;
    }

    public function stripeCheckout($price_id, $p_id, $mode){
        // Config::get('stripe.stripe_products.translation_product')
        // prod1
        $checkout_session_p1 = new stdClass;
        \Stripe\Stripe::setApiKey( Config::get('stripe.stripe_skey'));
        try {
            $checkout_session_p1 = \Stripe\Checkout\Session::create([
                'line_items' => [[
                    # Provide the exact Price ID (e.g. pr_1234) of the product you want to sell
                    'price' => $price_id,
                    'quantity' => 1,
                ]],
                'mode' => $mode,
                'success_url' => secure_url(Config::get('stripe.stripe_url')) . '?status=success&p_id='.$p_id,
                'cancel_url' => secure_url(Config::get('stripe.stripe_url')) . '?status=cancel',
                'automatic_tax' => [
                    'enabled' => true,
                ],
                'customer_email' => Auth::user()->email
            ]);
            $checkout_session_p1->amount_subtotal = ($checkout_session_p1->amount_subtotal/100);
            $checkout_session_p1->checkerror_msg = NULL;
            $checkout_session_p1->status = 1; 

        } catch (\Stripe\Exception\ApiErrorException $e){
            $return_array = [
                "status" => $e->getHttpStatus(),
                "type" => $e->getError()->type,
                "code" => $e->getError()->code,
                "param" => $e->getError()->param,
                "message" => $e->getError()->message,
            ];
            $checkout_session_p1->url = '';
            $checkout_session_p1->checkerror_msg = @$e->getError()->message;
            $checkout_session_p1->amount_subtotal = 0;
            $checkout_session_p1->status = 0;
            /*echo '<pre>';
            print_r($return_array);
            echo '</pre>';*/
        }
        return $checkout_session_p1;
    }
}

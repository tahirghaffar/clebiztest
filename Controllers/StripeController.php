<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;

// use Stripe;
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
use App\Mailchimpcustom\MyMailChimp;
use Illuminate\Support\Facades\Validator;

class StripeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function checkStripeKey()
    {
        $stripe = new \Stripe\StripeClient(Config::get('stripe.stripe_skey'));
        // $result = $stripe->events->all(['type' => '*']);
        $result = $stripe->events->all(['types' => [
            'charge.expired',
            'charge.failed',
            'charge.pending',
            'charge.succeeded',
            'checkout.session.completed',
            'customer.created',
            'customer.deleted',
            'customer.subscription.created',
            'customer.subscription.deleted',
            'customer.subscription.updated',
            'customer.updated',
            'invoice.created',
            'invoice.deleted',
            'invoice.finalized',
            'invoice.payment_failed',
            'invoice.payment_succeeded',
            'invoice.updated'
        ]
        ]);
        // $result = $stripe->events->all();
        echo "<pre>";
        print_r($result);
        echo "</pre>";
        die('<br>Stop');
    }

    public function getStripeCheckout(Request $request, $function="")
    {
        switch ($function) {
            case 'verify_url':
                $data = [];
                $data = $request->input();
                $p_id = @$data['p_id'];
                if(@$data['status'] == 'success')
                {
                    $msg = 'Betalt med succes og venter på, at transaktionen blev behandlet';
                    $alert = 'message';
                    return Redirect::to('thank_you?p_id='.$p_id)->with($alert, $msg);
                }
                else if(@$data['status'] == 'cancel')
                {
                    $msg = 'Noget gik galt med betaling';
                    $alert = 'warning';
                    return Redirect::to('/kunder/subscribe')->with($alert, $msg);
                }
                else
                {
                    echo "Please pass the status value";
                }
                break;

            default:
                # code...
                break;
        }
    }
    public function getSubscription(){
        $stripe = new \Stripe\StripeClient(Config::get('stripe.stripe_skey'));
        echo "<pre>";
        echo $stripe->subscriptions->retrieve('sub_1K46FEAB8lETeb63zpyqSuOb',[]);
        echo "</pre>";
    }
    public function cancelSubscription()
    {
        $userid = Auth::user()->id;
        $fetchCompany = $this->fetchCompany();
        $currentDate = strtotime(date('Y-m-d H:i:s'));
        $checkDate = date('Y-m-d H:i:s',strtotime('+30 days', $currentDate));
        $usubs_data_count = 0;
        $query = DB::table('users_subscription')
            ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
            ->where("users_subscription.usubs_user_id", '=', $userid)
            ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
            ->orderBy('users_subscription.id', 'desc')
            ->orderBy('users_subscription.usubs_active', 'desc')
            ->orderBy('date_created', 'desc')
            ->where("users_subscription.usubs_end_date", '>=',$checkDate)
            ->where(function($query)
            {
                $query->where('users_subscription.usubs_mode_type', '=', NULL);
                $query->orWhere('users_subscription.usubs_mode_type', '=', 'subscription');
                // $query->orWhere('users_subscription.usubs_mode_type', '=', 'dual_payment');
                // $query->orWhere('users_subscription.usubs_mode_type', '=', 'single_payment');
            })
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
            ));
        // $usubs_data_count = $query->count();
        $usubs_data_count = count($query->get());
        // echo "<pre>";
        // echo $usubs_data_count;
        // echo "</pre>";
        // die();
        if($usubs_data_count > 0)
        {
            try
            {
                $error = 0;
                $result = $query->first();
                $subId = $result->id;

                $cancelDate = $result->usubs_end_date;
                $str_cancelDate = strtotime($cancelDate);
                \Stripe\Stripe::setApiKey(Config::get('stripe.stripe_skey'));
                \Stripe\Subscription::update($result->usubs_customer_subsid, ['cancel_at' => $str_cancelDate, 'proration_behavior'=> 'none']);
            }
            catch(\Exception $e)
            {
                $error = 1;
            }
        }
        else
        {

            try
            {
                $error = 0;
                $query2 = DB::table('users_subscription')
                    ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
                    ->where("users_subscription.usubs_user_id", '=', $userid)
                    ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
                    ->where(function($query)
                    {
                        $query->where('users_subscription.usubs_mode_type', '=', NULL);
                        $query->orWhere('users_subscription.usubs_mode_type', '=', 'subscription');
                        // $query->orWhere('users_subscription.usubs_mode_type', '=', 'dual_payment');
                        // $query->orWhere('users_subscription.usubs_mode_type', '=', 'single_payment');
                    })
                    ->orderBy('users_subscription.id', 'desc')
                    ->orderBy('users_subscription.usubs_active', 'desc')
                    ->orderBy('date_created', 'desc')
                    ->where("users_subscription.usubs_end_date", '>=',date('Y-m-d H:i:s'))
                    ->groupBy('users_subscription.id')
                    ->select(array("charge_id",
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
                        'users_subscription.id',
                        'users_subscription.usubs_mode_type',
                        'users_payments.id as pay_id'
                    ));

                // $result2 = $query2->toSql();
                $result2 = $query2->first();
                // echo "<pre>";
                // print_r($result2);
                // // echo $result2;
                // echo "</pre>";
                // echo "<br>".$userid;
                // echo "<br>". $fetchCompany->id;
                // echo "<br>".date('Y-m-d H:i:s');
                // die();

                $subId = $result2->id;
                // echo "<pre>";
                // print_r($result2);
                // echo "</pre>";
                // echo $subId;
                // die();
                if(!empty($subId))
                {
                    $usubsEndDate = strtotime($result2->usubs_end_date);
                    $cancelDate = date('Y-m-d H:i:s',strtotime('+80 days', $usubsEndDate));
                    // die('$cancelDate ==== '.$cancelDate);
                    $str_cancelDate = strtotime($cancelDate);
                    \Stripe\Stripe::setApiKey(Config::get('stripe.stripe_skey'));
                    \Stripe\Subscription::update($result2->usubs_customer_subsid, ['cancel_at' => $str_cancelDate, 'proration_behavior'=> 'none'
                        ]);
                }
            }
            catch(\Exception $e)
            {
                $error = 1;
            }

        }
        if($error == 1)
        {
            $msg = 'Some error in it. Kindly try once again.';
            $alert = 'warning';
            return Redirect::to('/kunder/subscribe')->with($alert, $msg);
        }
        else
        {
            $userMetaData = DB::table('users_metadata')
                ->where('user_id','=',Auth::user()->id)
                ->first();
            $frmfname = @$userMetaData->first_name;
            $frmlname = @$userMetaData->last_name;
            $frmEmail = @Auth::user()->email;
            // $frmEmail = 'ia@wayio.dk';
            $activation_link = "http://app.clebiz.dk/login";
            $license = 'Gratis';
            if ($license == 'premium') {
                //$license='pro';   // commented by TGH on 14OCT19
                $license = 'Gratis';
            }
            $userSubject = 'Velkommen til clebiz - Aktiver din konto';
            $adminSubject = 'Ny ' . strtolower($license) . ' bruger registreret';
            $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5");
            $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons = $frmfname . ' ' . $frmlname;
            $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
            $to_find = $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);
            $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
            $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
            $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);
            // if ($trial == true)
            // {
            //  $license = 'Gratis';
            // }


            $admin_info_name = config('mail.ADMIN_INFO_NAME');
            $admin_support_name = config('mail.ADMIN_SUPPORT_NAME');
            $sender_email = 'no-reply@clebiz.dk';

            $admin_info_email = config('mail.ADMIN_INFO_EMAIL');
            $admin_support_email = config('mail.ADMIN_SUPPORT_EMAIL');

            $adminSubject = 'Ny ' . strtolower($license) . ' bruger registreret';
            $rand_str = $this->generateRandomString(12);
            $expiry_date = date('d/m-Y H:i:s',$str_cancelDate);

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
                                'name' => 'admin_template',
                                'content' => true),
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
                                'name' => 'username',
                                'content' => $contact_persons_),
                            array(
                                'name' => 'frompost',
                                'content' => ''),
                            array(
                                'name' => 'formby',
                                'content' => ''),
                            array(
                                'name' => 'active',
                                'content' => "$activation_link"),
                            array(
                                'name' => 'formemail',
                                'content' => $frmEmail),
                            array(
                                'name' => 'formtlp',
                                'content' => ''),
                            array(
                                'name' => 'package_type',
                                'content' => $license),
                            array(
                                'name' => 'expiry_date',
                                'content' => $expiry_date),
                            array(
                                'name' => 'one_more_subscription_text',
                                'content' => ''),
                        ))));


            $template_content = array(
                array(
                    'name' => 'main',
                    'content' => 'thanks for signing up.'),
                array(
                    'name' => 'userpass',
                    'content' => $rand_str),
                array(
                    'name' => 'username',
                    'content' => $contact_persons_),
                array(
                    'name' => 'contact_person',
                    'content' => $contact_persons),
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
            // $response_info = $mailchimp->sendTemplate("Clebiz_3_Months_Unsubscribed", $template_content, $admin_info_message);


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
                                'name' => 'admin_template',
                                'content' => true),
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
                                'name' => 'username',
                                'content' => $contact_persons_),
                            array(
                                'name' => 'frompost',
                                'content' => ''),
                            array(
                                'name' => 'formby',
                                'content' => ''),
                            array(
                                'name' => 'active',
                                'content' => "$activation_link"),
                            array(
                                'name' => 'formemail',
                                'content' => $frmEmail),
                            array(
                                'name' => 'formtlp',
                                'content' => ''),
                            array(
                                'name' => 'package_type',
                                'content' => $license),
                            array(
                                'name' => 'expiry_date',
                                'content' => $expiry_date),
                            array(
                                'name' => 'one_more_subscription_text',
                                'content' => ''),
                        ))));


            $template_content = array(
                array(
                    'name' => 'main',
                    'content' => 'thanks for signing up.'),
                array(
                    'name' => 'userpass',
                    'content' => $rand_str),
                array(
                    'name' => 'username',
                    'content' => $contact_persons_),
                array(
                    'name' => 'contact_person',
                    'content' => $contact_persons),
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
            // $response_support = $mailchimp->sendTemplate("Clebiz_3_Months_Unsubscribed", $template_content, $admin_support_message);

            DB::table('users_subscription')
                ->where('id','=',$subId)
                ->update(array(
                    'usubs_cancel_date' => $cancelDate
                ));
            $msg = 'your subscription will be cancel on dated: '.date('d-m-Y H:i:s',$str_cancelDate);
            $alert = 'message';
            // // if($response_info)
            // echo "<pre>";
            // echo "response_info<br><br><br>";
            // print_r($response_info);
            // echo "<br><br><br>response_support<br><br><br>";
            // print_r($response_support);
            // echo "</pre>";
            // die();
        }
        return Redirect::to('thank_you?p_id=us1')->with($alert, $msg);
        // return Redirect::to('/kunder/subscribe')->with($alert, $msg);
    }
    public function releaseSubscription($sid, $id, $returnurl, $cid = ''){
        $count_users_subscription = DB::table('users_subscription')
            ->where('id','=',$id)
            ->where('usubs_customer_subsid','=',$sid)
            ->count();

        if($count_users_subscription > 0)
        {
            \Stripe\Stripe::setApiKey(Config::get('stripe.stripe_skey'));
            \Stripe\Subscription::update(
                $sid,
                [
                    'cancel_at_period_end' => false,

                ]
            );

            $update_users_subscription = DB::table('users_subscription')
                ->where( 'id', "=", $id)
                ->update( array(
                    'usubs_cancel_date'    => null
                ));

        }
        if(isset($cid) && !empty($cid))
        {
            return Redirect::to('admin/stripe/'.$returnurl.'/'.$cid);
        }
        else
        {
            switch($returnurl)
            {
                case 'subscribe':
                    return Redirect::to($returnurl);
                    break;

                default:
                    return Redirect::to('admin/stripe/'.$returnurl);
            }
        }
    }
    public function testCancelSubscription(){
        // $stripe = new \Stripe\StripeClient(Config::get('stripe.stripe_skey'));
        // echo "<pre>";
        // echo $stripe->subscriptions->update('sub_1K6FBUAB8lETeb63x0POZxNC',[
        //  'cancel_at_period_end' => false
        // ]);
        // $stripe->subscriptions->update('sub_1K46FEAB8lETeb63zpyqSuOb',['canceled_at' => null, 'ended_at' => null, 'status' => 'active']);
        // echo "<pre>";
        \Stripe\Stripe::setApiKey(Config::get('stripe.stripe_skey'));
        // echo "<pre>";
        // echo $stripe->subscriptions->retrieve('sub_1K6v2kAB8lETeb63BinOJ11J',[]);
        \Stripe\Subscription::update(
            'sub_1K6v2kAB8lETeb63BinOJ11J',
            [
                //   'cancel_at_period_end' => false,
                'cancel_at' => 1639910946,
                //   'canceled_at' => null,
                //  //   'cancel_at' => null
            ]
        );
        // echo $stripe->subscriptions->retrieve('sub_1K6v2kAB8lETeb63BinOJ11J',[]);
        echo "Ok";
        echo "</pre>";
    }
    public function testStripeKey(Request $request, $function="")
    {
        switch ($function)
        {
            case 'key':
                $stripe = \Stripe\Stripe::setApiKey( Config::get('stripe.stripe_skey'));
                echo "<pre>";
                print_r( $stripe);
                echo "</pre>";
                break;

            default:
                break;
        }
    }

    private function generateHeader($opts = array())
    {
        $timestamp = array_key_exists('timestamp', $opts) ? $opts['timestamp'] : time();
        $payload = array_key_exists('payload', $opts) ? $opts['payload'] : self::EVENT_PAYLOAD;
        $secret = array_key_exists('secret', $opts) ? $opts['secret'] : self::SECRET;
        $scheme = array_key_exists('scheme', $opts) ? $opts['scheme'] : \Stripe\WebhookSignature::EXPECTED_SCHEME;
        $signature = array_key_exists('signature', $opts) ? $opts['signature'] : null;
        if ($signature === null) {
            $signedPayload = "$timestamp.$payload";
            $signature = hash_hmac("sha256", $signedPayload, $secret);
        }
        return "t=$timestamp,$scheme=$signature";
    }

    public function postStripeWebhook(Request $request, $function="")
    {
        switch ($function)
        {
            case 'verify_url':
                \Stripe\Stripe::setApiKey( Config::get('stripe.stripe_skey'));
                $endpoint_secret = trim(Config::get('stripe.webhook_key'));
                $payload = trim(@file_get_contents('php://input'));

                $sig_header = trim(@$_SERVER['HTTP_STRIPE_SIGNATURE']);
                if(empty($sig_header))
                {
                    $opt = [];
                    $opt['payload'] = $payload;
                    $opt['secret'] = $endpoint_secret;
                    $sig_header = $this->generateHeader($opt);
                }
                $event = null;
                try
                {

                    $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
                }
                catch(\UnexpectedValueException $e)
                {
                    echo 'Webhook error while validating signature.';
                    http_response_code(400);
                    exit();
                }
                catch(\Stripe\Exception\SignatureVerificationException $e)
                {
                    echo 'Webhook error while validating signature.';
                    http_response_code(400);
                    exit();
                }
                // echo $event->data->object->id;
                // echo "<br>";
                // echo $event->data->object->customer;
                // echo "<pre>";
                // echo '$event =====';
                // echo "<br>";
                // print_r($event->data->object->status);
                // echo "<br>";
                // echo "<br>";
                // echo "<br>";
                // echo '$payload =====';
                // echo "<br>";
                // print_r($payload);
                // echo "</pre>";
                // die();
                $this->savingWebhooks($event, $payload);
                $this->getRunStripeWebhook('verify_url');
                echo "1";
                http_response_code(200);
                break;

            default:
                # code...
                break;
        }

    }

    public function getRunStripeWebhook($function="")
    {
        switch ($function)
        {
            case 'verify_url':
                $stripe_data = DB::table('payment_log')
                    ->where('status', '=', '1')
                    ->orderby('payment_log.payment_order','ASC')
                    ->get(array('id','payment_response'));
                /*echo "<pre>";
                print_r($stripe_data);
                echo "</pre>";
                die();*/
                    

                foreach($stripe_data as $stripeData)
                {
                    $payload = '';
                    $event = [];
                    $event = json_decode($stripeData->payment_response);
                    $payload = $stripeData->payment_response;

                    switch ($event->type)
                    {
                        case 'checkout.session.completed':
                            $temp_record = [];
                            $temp_record = explode('&p_id=', @$event->data->object->success_url);
                            $result = $this->checkoutSession($event, $payload, $temp_record[1]);
                            // Session::set('p_id', $temp_record[1]);
                            // $result = $this->checkoutSession($event, $payload);
                            break;

                        case 'charge.failed':
                        case 'charge.pending':
                        case 'charge.succeeded':
                            $result = $this->chargeSucceed($event, $payload);
                            break;

                        case 'invoice.payment_succeeded':
                            $session = $this->invoiceSucceed($event, $payload);
                            break;

                        case 'customer.subscription.deleted':
                            $session = $this->subscriptionCancel($event, $payload);//$event->data->object;
                            break;

                        default:
                            # code...
                            // exit();
                            break;
                    }
                    $update_payment_log = DB::table('payment_log')
                        ->where( 'id', "=", $stripeData->id)
                        ->update( array(
                            'status'    => '0',
                        ));
                }
                header('Temporary-Header: True', true, 200);
                return true;
                // echo "Done";  
                break;

            default:
                # code...
                break;
        }
    }

    private function savingWebhooks($event, $payload){
        $type = explode('.', $event->type);
        $event_obj = $event->data->object;
        $email = $customer = NULL;
        $order = 0;
        if($event->type == 'customer.created')
        {
            $order = 1;
        }
        elseif($event->type == 'customer.updated')
        {
            $order = 2;
        }
        elseif($event->type == 'invoice.created')
        {
            $order = 3;
        }
        elseif($event->type == 'invoice.finalized')
        {
            $order = 4;
        }
        elseif($event->type == 'charge.succeeded')
        {
            $order = 5;
        }
        elseif($event->type == 'invoice.updated')
        {
            $order = 6;
        }
        elseif($event->type == 'checkout.session.completed')
        {
            $order = 7;
        }
        elseif($event->type == 'invoice.payment_succeeded')
        {
            $order = 8;
        }
        elseif($event->type == 'invoice.payment_failed')
        {
            $order = 9;
        }
        elseif($event->type == 'invoice.deleted')
        {
            $order = 10;
        }
        elseif($event->type == 'customer.deleted')
        {
            $order = 11;
        }
        elseif($event->type == 'customer.subscription.created')
        {
            $order = 12;
        }
        elseif($event->type == 'customer.subscription.updated')
        {
            $order = 13;
        }
        elseif($event->type == 'customer.subscription.deleted')
        {
            $order = 14;
        }
        elseif($event->type == 'charge.expired')
        {
            $order = 15;
        }
        elseif($event->type == 'charge.failed')
        {
            $order = 16;
        }
        elseif($event->type == 'charge.pending')
        {
            $order = 17;
        }



        switch ($type[0]) {
            case 'invoice':
                //  CUSTOMER CREATED, UPDATED, FINALIZED, PAYMENT_SUCCEED
                if(isset($event_obj->customer_email) && !empty($event_obj->customer_email))
                    $email = $event_obj->customer_email;

                break;

            case 'customer':
                // CUSTOMER CREATE, SUBS UPDATED
                if(isset($event_obj->email) && !empty($event_obj->email))
                    $email = $event_obj->email;

                // CUSTOMER CREATE, UPDATED (TO IDENTIFY WEBHOOK AGAINST CUSTOMER ID)
                if( ($event->type == "customer.created") || ($event->type == "customer.updated") ){
                    if(isset($event_obj->id) && !empty($event_obj->id))
                        $customer = $event_obj->id;
                }
                // echo $event->type;
                // die('Imran');
                if($event->type == 'customer.subscription.deleted' || $event->type == 'customer.subscription.updated')
                {
                    $customer = $event_obj->customer;
                    $usubs_customer_subsid = $event_obj->id;
                    $users_subscription = DB::table('users_subscription')
                                            ->where('users_subscription.usubs_customer', '=', $customer)
                                            ->where('users_subscription.usubs_customer_subsid', '=', $usubs_customer_subsid)
                                            ->first();
                    $email = $users_subscription->usubs_user_email;
                }
                break;

            case 'charge':
                //  CHARGE SUCCEED
                if(isset($event_obj->billing_details->email) && !empty($event_obj->billing_details->email))
                    $email = $event_obj->billing_details->email;

                break;

            case 'payment_intent':
                //   PAYMENT INTENT CREATED, SUCCEED
                $data = $event_obj->charges->data ? (current($event_obj->charges->data)) : NULL;
                if(!empty($data->billing_details->email))
                    $email = $data->billing_details->email;

                break;

            case 'checkout':
                //  CHECKOUT.SESSION.COMPLETED
                if(isset($event_obj->customer_email) && !empty($event_obj->customer_email))
                    $email = $event_obj->customer_email;

                break;

        }

        /*echo "<pre>";
        print_r($email);
        echo "</pre>";
        die('Imran222222222');*/
        if(isset($event_obj->customer) && !empty($event_obj->customer))
            $customer = $event_obj->customer;

        //  GETTING USER INFO BY EMAIL
        $user_info = DB::table('users')->where('users.email', '=', $email)
            ->first(array('users.id','users.email'));

        if(!empty($user_info->id))
        {

            //  GETTING COMPANY INFO
            $company_info = DB::table('companies')
                ->join('users_companies', 'users_companies.company_id', '=', 'companies.id')
                ->where('users_companies.user_id', '=', $user_info->id)
                ->first(array('companies.id','companies.c_name'));


            //  INSERTING VALUES IN PAYMENTLOAD TABLE
            $payment_log = DB::table('payment_log')->insertGetId(
                array(
                    'user_id'           => $user_info->id,
                    'company_id'        => $company_info->id,
                    'user_email'        => $user_info->email,
                    'stripe_customer'   => $customer,
                    'response_type'     => $event->type,
                    'payment_response'  => $payload,
                    'date_created'      => date('Y-m-d H:i:s'),
                    'date_updated'      => date('Y-m-d H:i:s'),
                    'status'        => '1',
                    'payment_order'         => $order,
                ));
        }
    }



    /*
    |   WEBHOOK FUNCTION FOR INVOICE CHECKOUT_SESSION_SUCCEED
    */
    private function checkoutSession($event, $payload, $p_id='')
    {
        $event_obj  = $event->data->object;
        $customer   = isset($event_obj->customer) ? $event_obj->customer : '';
        $subs       = isset($event_obj->subscription) ? $event_obj->subscription : NULL;
        $email      = isset($event_obj->customer_email) ? $event_obj->customer_email  : '';
        $di         = isset($event_obj->display_items) ? current($event_obj->display_items) : '';
        $amount     = isset($di->amount_paid) ? $di->amount_paid  : '';
        $currency   = isset($di->currency) ? $di->currency  : '';
        $mode       = isset($event_obj->mode) ? $event_obj->mode  : '';
        $payment_intent_id = isset($event_obj->payment_intent) ? $event_obj->payment_intent  : '';
        $company_name = '';

        //  TO IDENTIFY THE UNIQUE REQUEST


        $user= DB::table('users')->where('email', '=', $email)->first();

        $userMetaData = DB::table('users_metadata')
            ->where('user_id','=',$user->id)
            ->first();

        $frmfname = @$userMetaData->first_name;
        $frmlname = @$userMetaData->last_name;
        $frmEmail = $email;
        // $frmEmail = 'ia@wayio.dk';
        $activation_link = "http://app.clebiz.dk/login";

        $rand_str = $this->generateRandomString(12);

        $sender_email = 'no-reply@clebiz.dk';

        $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5","\u00E9;","\u00C9;",'\u00FC','\u00DC');
        $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å", "é", "É", "ü", "Ü");

        $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;","&eacute;","&Eacute;","&uuml;","&Uuml;");
        $to_find = array("æ", "Æ", "ø", "Ø", "å", "Å", "é", "É", "ü", "Ü");

        $admin_info_email = config('mail.ADMIN_INFO_EMAIL');
        $admin_info_name = config('mail.ADMIN_INFO_NAME');

        $admin_support_email = config('mail.ADMIN_SUPPORT_EMAIL');
        $admin_support_name = config('mail.ADMIN_SUPPORT_NAME');


        $contact_persons = $frmfname . ' ' . $frmlname;
        $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);



        $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
        $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
        $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);

        $company =DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=',$user->id)
            ->first(array('companies.id','companies.c_name','companies.member_ship'));

        $company_name = str_replace($to_find, $to_replace_with, @$company->c_name);

        $usubs_filter = DB::table('users_subscription')
            ->where( 'usubs_user_email', "=", $email)
            ->where( 'usubs_user_id',    "=", $user->id)
            ->where( 'usubs_company_id', "=", $company->id)
            ->where( 'usubs_customer',   "=", $customer);

        $usubs_result = $usubs_filter->first();

        //  IF MODE IS PAYMENT THAT MEANS IT IS THE SINGLE PAYMENT
        //  HANDLING THE COUNTER OF KUNDE IN users_subscription TABLE
        $kunde = $tilbud = 0;
        $mode_type = '';
        if(!empty($mode) && $mode == 'payment')
        {
            if(!empty($p_id) && $p_id == 'p1')
            {
                $kunde      = Config::get('stripe.single_pay_kunde');
                $tilbud     = Config::get('stripe.single_pay_tilbud');
                $dokument   = Config::get('stripe.single_pay_dokument');
                $skabelon   = Config::get('stripe.single_pay_skabelon');
                $mode_type = 'single_payment';
            }
            elseif(!empty($p_id) && $p_id == 'p2')
            {
                $kunde      = Config::get('stripe.dual_pay_kunde');
                $tilbud     = Config::get('stripe.dual_pay_tilbud');
                $dokument   = Config::get('stripe.dual_pay_dokument');
                $skabelon   = Config::get('stripe.dual_pay_skabelon');
                $mode_type = 'dual_payment';
                $end_date = date('Y-m-d H:i:s', strtotime("+1 year"));
            }
            elseif(!empty($p_id) && $p_id == 'prod1')
            {
                $kunde      = 0;
                $tilbud     = 0;
                $dokument   = 0;
                $skabelon   = 0;
                $mode_type = 'prod_translation';

                $translationOffer = DB::table('companies')
                    ->where('id', '=', $company->id)
                    ->update(array('c_modul_translate' => 1));
                // die('Company ID ==== '.$company->id);
            }
            elseif(!empty($p_id) && $p_id == 'prod2')
            {
                $kunde      = 0;
                $tilbud     = 0;
                $dokument   = 0;
                $skabelon   = 0;
                $mode_type = 'prod_updated_feature';

                $newFeature = DB::table('companies')
                    ->where('id', '=', $company->id)
                    ->update(array('c_modul_new_feature' => 1));
            }
            elseif(!empty($p_id) && $p_id == 'prod3')
            {
                $kunde      = 0;
                $tilbud     = 0;
                $dokument   = 0;
                $skabelon   = 0;
                $mode_type = 'prod_basisydelse';

                $newFeature = DB::table('companies')
                    ->where('id', '=', $company->id)
                    ->update(array('c_modul_basisydelse' => 1));
            }
            else
            {
                $kunde      = 0;
                $tilbud     = 0;
                $dokument   = 0;
                $skabelon   = 0;
                $mode_type = '';
            }

            // $kunde       = Config::get('stripe.dual_pay_kunde');
            // $tilbud  = Config::get('stripe.dual_pay_tilbud');
            // $dokument    = Config::get('stripe.dual_pay_dokument');
            // $skabelon    = Config::get('stripe.dual_pay_skabelon');

        }
        else
        {
            if(!empty($p_id) && $p_id == 'p1')
            {
                $mode_type = 'single_payment';
            }
            elseif(!empty($p_id) && $p_id == 'p2')
            {
                $mode_type = 'dual_payment';
                $end_date = date('Y-m-d H:i:s', strtotime("+1 year"));
            }
            elseif(!empty($p_id) && $p_id == 'prod1')
            {
                $mode_type = 'prod_translation';
                $translationOffer = DB::table('companies')
                    ->where('id', '=', $company->id)
                    ->update(array('c_modul_translate' => 1));

            }
            elseif(!empty($p_id) && $p_id == 'prod2')
            {
                $mode_type = 'prod_updated_feature';
                $newFeature = DB::table('companies')
                    ->where('id', '=', $company->id)
                    ->update(array('c_modul_new_feature' => 1));
            }
            elseif(!empty($p_id) && $p_id == 'prod3')
            {
                $mode_type = 'prod_basisydelse';
                $newFeature = DB::table('companies')
                    ->where('id', '=', $company->id)
                    ->update(array('c_modul_basisydelse' => 1));
            }
            else
            {
                $mode_type = 'subscription';
            }
            // $mode_type = 'subscription';
        }

        
        if(!$usubs_result)
        {

            if(!empty($usubs_result->usubs_pay_id) && !empty($pay_id) && $usubs_result->usubs_pay_id == $payment_intent_id)
            {

                if($usubs_result->usubs_email == 'N')
                {
                    $already_send = 'N';
                }
                else
                {
                    $already_send = 'Y';
                }

                $subs_result =  $usubs_filter->where( 'usubs_pay_id', "=", $payment_intent_id)
                    ->update( array(
                        'usubs_mode'            => @$mode,
                        'usubs_mode_type'       => @$mode_type,
                        'usubs_kunde_create'    => isset($kunde) ? $kunde : 0,
                        'usubs_kunde_total_create'  => isset($kunde) ? $kunde : 0,
                        'usubs_tilbud_create'   => isset($tilbud) ? $tilbud : 0,
                        'usubs_tilbud_total_create'     => isset($tilbud) ? $tilbud : 0,
                        'usubs_dokument_create' => isset($dokument) ? $dokument : 0,
                        'usubs_dokument_total_create'   => isset($dokument) ? $dokument : 0,
                        'usubs_skabelon_create' => isset($skabelon) ? $skabelon : 0,
                        'usubs_skabelon_total_create'   => isset($skabelon) ? $skabelon : 0,
                        'usubs_customer_subsid' => @$subs,
                        'usubs_response'        => @$payload,
                        'date_updated'  => date('Y-m-d H:i:s'),
                        'users_type'    => '11',
                        'usubs_email'   => 'Y'
                    ));

            }
            else
            {
                $subs_result = DB::table('users_subscription')->insertGetId(
                    array(
                        'usubs_company_id'      => @$company->id,
                        'usubs_user_id'         => @$user->id,
                        'usubs_user_email'      => @$email,
                        'usubs_customer'        => @$customer,
                        'usubs_customer_subsid' => @$subs,
                        'usubs_mode'            => @$mode,
                        'usubs_mode_type'       => @$mode_type,
                        'usubs_kunde_create'    => isset($kunde) ? $kunde : 0,
                        'usubs_kunde_total_create'  => isset($kunde) ? $kunde : 0,
                        'usubs_tilbud_create'   => isset($tilbud) ? $tilbud : 0,
                        'usubs_tilbud_total_create'     => isset($tilbud) ? $tilbud : 0,
                        'usubs_dokument_create' => isset($dokument) ? $dokument : 0,
                        'usubs_dokument_total_create'   => isset($dokument) ? $dokument : 0,
                        'usubs_skabelon_create' => isset($skabelon) ? $skabelon : 0,
                        'usubs_skabelon_total_create'   => isset($skabelon) ? $skabelon : 0,
                        'usubs_status'          => @$status,
                        'usubs_pay_id'          => @$payment_intent_id,
                        'usubs_response'        => @$payload,
                        'date_created'          => date('Y-m-d H:i:s'),
                        'date_updated'          => date('Y-m-d H:i:s'),
                        'users_type'            => '1',
                        'usubs_email'           => 'Y'
                    ));
                $already_send = 'N';
            }


        }
        else
        {
            
            if($usubs_result->usubs_email == 'N')
            {
                $already_send = 'N';
            }
            else
            {
                $already_send = 'Y';
            }
            if(!empty($end_date))
            {
                $subs_result =  $usubs_filter->update( array(
                                'usubs_mode'            => @$mode,
                                'usubs_mode_type'       => @$mode_type,
                                'usubs_kunde_create'    => isset($kunde) ? $kunde : 0,
                                'usubs_kunde_total_create'  => isset($kunde) ? $kunde : 0,
                                'usubs_tilbud_create'   => isset($tilbud) ? $tilbud : 0,
                                'usubs_tilbud_total_create'     => isset($tilbud) ? $tilbud : 0,
                                'usubs_dokument_create' => isset($dokument) ? $dokument : 0,
                                'usubs_dokument_total_create'   => isset($dokument) ? $dokument : 0,
                                'usubs_skabelon_create' => isset($skabelon) ? $skabelon : 0,
                                'usubs_skabelon_total_create'   => isset($skabelon) ? $skabelon : 0,
                                'usubs_customer_subsid' => @$subs,
                                'usubs_response'        => @$payload,
                                'date_updated'  => date('Y-m-d H:i:s'),
                                'usubs_end_date'  => $end_date,
                                'users_type'    => '11',
                                'usubs_email'   => 'Y'
                            ));
            }
            else
            {
                $subs_result =  $usubs_filter->update( array(
                                'usubs_mode'            => @$mode,
                                'usubs_mode_type'       => @$mode_type,
                                'usubs_kunde_create'    => isset($kunde) ? $kunde : 0,
                                'usubs_kunde_total_create'  => isset($kunde) ? $kunde : 0,
                                'usubs_tilbud_create'   => isset($tilbud) ? $tilbud : 0,
                                'usubs_tilbud_total_create'     => isset($tilbud) ? $tilbud : 0,
                                'usubs_dokument_create' => isset($dokument) ? $dokument : 0,
                                'usubs_dokument_total_create'   => isset($dokument) ? $dokument : 0,
                                'usubs_skabelon_create' => isset($skabelon) ? $skabelon : 0,
                                'usubs_skabelon_total_create'   => isset($skabelon) ? $skabelon : 0,
                                'usubs_customer_subsid' => @$subs,
                                'usubs_response'        => @$payload,
                                'date_updated'  => date('Y-m-d H:i:s'),
                                'users_type'    => '11',
                                'usubs_email'   => 'Y'
                            ));    
            }
            
        }
        // die('$mode_type 3333333333333 ===== '.$mode_type);
        if(!empty($p_id) && $p_id == 'prod1')
        {
            $license = 'Gratis';
            $pakke_navn = 'Betale for oversættelsesmodul';
            $no_of_kunder = $kunde;
            $no_of_tilbud = $tilbud;

        }
        if(!empty($p_id) && $p_id == 'prod2')
        {
            $license = 'Gratis';
            $pakke_navn = 'Betale for opdateret funktionsmodul';
            $no_of_kunder = $kunde;
            $no_of_tilbud = $tilbud;

        }
        if(!empty($p_id) && $p_id == 'prod3')
        {
            $license = 'Gratis';
            $pakke_navn = 'Betale for basisydelse modul';
            $no_of_kunder = $kunde;
            $no_of_tilbud = $tilbud;

        }
        if(!empty($p_id) && $p_id == 'p1')
        {
            $license = 'Gratis';
            $pakke_navn = 'Enkeltvis tilbudsgivning';
            $no_of_kunder = $kunde;
            $no_of_tilbud = $tilbud;

        }
        elseif(!empty($p_id) && $p_id == 'p2')
        {
            $license = 'Gratis';
            $pakke_navn = 'Klippekort med 10 stk.';
            $no_of_kunder = $kunde;
            $no_of_tilbud = $tilbud;
            $end_date = date('Y-m-d H:i:s', strtotime("+1 year"));
        }
        elseif(!empty($p_id) && $p_id == 's1')
        {
            $license='pro';
            $pakke_navn = '';
            $no_of_kunder = 0;
            $no_of_tilbud = 0;
        }
        if(!empty($mode))
        {
            if(!empty($p_id) && ($p_id == 's1' || $p_id == 'p1' || $p_id == 'p2' ))
            {
                $subs_type = "";
                if (!empty($subs))
                {
                    $subs_type = 'pro';
                }
                else
                {
                    $subs_type = 'basis';
                }
                $comp_pkg = DB::table('companies')
                    ->where('id', '=', $company->id)
                    ->update(array('member_ship' => $subs_type));
            }
        }
        $userSubject = '';
        $adminSubject= '';

        if($already_send == 'N')
        {
            if(!empty($p_id) && $p_id == 'p1')
            {
                $userSubject = 'Enkeltvis tilbudsgivning';
                $adminSubject= 'Enkeltvis tilbudsgivning';
                // User Message
                $message = array(
                    'subject' => '1. '.$userSubject,
                    'from_email' => $sender_email,
                    'to' => array(
                    array('email' => $frmEmail, 'name' => $frmfname.' '.$frmlname),
                    array('email' => $admin_info_email, 'name' => $admin_info_name),
                    array('email' => $admin_support_email, 'name' => $admin_support_name)
                    ),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_info_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_support_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        ));
                $template_content = array(
                    array('name' => 'main', 'content' => 'thanks for signing up.'),
                    array('name' => 'userpass', 'content' => $rand_str),
                    array('name' => 'username', 'content' => $contact_persons_),
                    array('name' => 'contact_person', 'content' => $contact_persons),
                    array('name' => 'active','content' => "$activation_link"),
                    array('name' => 'useremail', 'content' => $frmEmail),
                    array('name' => 'account_type', 'content' => $license),
                    array('name' => 'price', 'content' => ''),
                    array('name' => 'pakke_navn', 'content' => $pakke_navn),
                    array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                    array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                );
                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("Clebiz_one_package_purchase", $template_content, $message);
                // echo "<pre>";
                // print_r($response);
                // print_r($response_info);
                // print_r($response_support);
                // echo "</pre>";
                // die();
            }
            elseif(!empty($p_id) && $p_id == 'p2')
            {
                $userSubject = 'Klippekort med 10 stk.';
                $adminSubject= 'Klippekort med 10 stk.';
                // $admin_info_email = 'imranaslamselhr@gmail.com';
                // $admin_support_email = 'imranaslamse.softwares@gmail.com';
                // User Message
                $message = array(
                    'subject' => '2. '.$userSubject,
                    'from_email' => $sender_email,
                    'to' => array(
                    array('email' => $frmEmail, 'name' => $frmfname.' '.$frmlname),
                    array('email' => $admin_info_email, 'name' => $admin_info_name),
                    array('email' => $admin_support_email, 'name' => $admin_support_name)
                    ),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_info_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_support_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        ));
                $template_content = array(
                    array('name' => 'main', 'content' => 'thanks for signing up.'),
                    array('name' => 'userpass', 'content' => $rand_str),
                    array('name' => 'username', 'content' => $contact_persons_),
                    array('name' => 'contact_person', 'content' => $contact_persons),
                    array('name' => 'active','content' => "$activation_link"),
                    array('name' => 'useremail', 'content' => $frmEmail),
                    array('name' => 'account_type', 'content' => $license),
                    array('name' => 'price', 'content' => ''),
                    array('name' => 'pakke_navn', 'content' => $pakke_navn),
                    array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                    array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                );
                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("Clebiz_10offers_package_purchase", $template_content, $message);
                // echo "<pre>";
                // print_r($response);
                // print_r($response_info);
                // print_r($response_support);
                // echo "</pre>";
                // die();
            }
            elseif(!empty($p_id) && $p_id == 's1')
            {

                $userSubject = 'Clebiz Pro';
                $adminSubject= 'Clebiz Pro';
                // User Message
                $message = array(
                    'subject' => '3. '.$userSubject,
                    'from_email' => $sender_email,
                    'to' => array(
                    array('email' => $frmEmail, 'name' => $frmfname.' '.$frmlname),
                    array('email' => $admin_info_email, 'name' => $admin_info_name),
                    array('email' => $admin_support_email, 'name' => $admin_support_name)
                    ),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_info_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_support_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        ));
                $template_content = array(
                    array('name' => 'main', 'content' => 'thanks for signing up.'),
                    array('name' => 'userpass', 'content' => $rand_str),
                    array('name' => 'username', 'content' => $contact_persons_),
                    array('name' => 'contact_person', 'content' => $contact_persons),
                    array('name' => 'active','content' => "$activation_link"),
                    array('name' => 'useremail', 'content' => $frmEmail),
                    array('name' => 'account_type', 'content' => $license),
                    array('name' => 'price', 'content' => ''),
                    array('name' => 'pakke_navn', 'content' => $pakke_navn),
                    array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                    array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                );
                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("Clebiz_3_Months_Subscription", $template_content, $message);
                // echo "<pre>";
                // print_r($response);
                // print_r($response_info);
                // print_r($response_support);
                // echo "</pre>";
                // die();
            }
            elseif(!empty($p_id) && $p_id == 'prod1')
            {
                $userSubject = 'Pay for translation module';
                $adminSubject= 'Pay for translation module';
                // User Message
                $message = array(
                    'subject' => '4. '.$userSubject,
                    'from_email' => $sender_email,
                    'to' => array(
                    array('email' => $frmEmail, 'name' => $frmfname.' '.$frmlname),
                    array('email' => $admin_info_email, 'name' => $admin_info_name),
                    array('email' => $admin_support_email, 'name' => $admin_support_name)
                    ),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_info_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_support_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        ));
                $template_content = array(
                    array('name' => 'main', 'content' => 'thanks for signing up.'),
                    array('name' => 'userpass', 'content' => $rand_str),
                    array('name' => 'username', 'content' => $contact_persons_),
                    array('name' => 'contact_person', 'content' => $contact_persons),
                    array('name' => 'active','content' => "$activation_link"),
                    array('name' => 'useremail', 'content' => $frmEmail),
                    array('name' => 'account_type', 'content' => $license),
                    array('name' => 'price', 'content' => ''),
                    array('name' => 'pakke_navn', 'content' => $pakke_navn),
                    array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                    array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                );
                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("produkt_oversaettelses_modul", $template_content, $message);
                // echo "<pre>";
                // print_r($response);
                // print_r($response_info);
                // print_r($response_support);
                // echo "</pre>";
                // die();
            }
            elseif(!empty($p_id) && $p_id == 'prod2')
            {
                $userSubject = 'Pay for updated function module';
                $adminSubject= 'Pay for updated function module';
                // User Message
                $message = array(
                    'subject' => '5. '.$userSubject,
                    'from_email' => $sender_email,
                    'to' => array(
                    array('email' => $frmEmail, 'name' => $frmfname.' '.$frmlname),
                    array('email' => $admin_info_email, 'name' => $admin_info_name),
                    array('email' => $admin_support_email, 'name' => $admin_support_name)
                    ),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_info_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_support_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        ));
                $template_content = array(
                    array('name' => 'main', 'content' => 'thanks for signing up.'),
                    array('name' => 'userpass', 'content' => $rand_str),
                    array('name' => 'username', 'content' => $contact_persons_),
                    array('name' => 'contact_person', 'content' => $contact_persons),
                    array('name' => 'active','content' => "$activation_link"),
                    array('name' => 'useremail', 'content' => $frmEmail),
                    array('name' => 'account_type', 'content' => $license),
                    array('name' => 'price', 'content' => ''),
                    array('name' => 'pakke_navn', 'content' => $pakke_navn),
                    array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                    array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                );
                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("produkt_opdateret_funktions_modul", $template_content, $message);


                // echo "<pre>";
                // print_r($response);
                // print_r($response_info);
                // print_r($response_support);
                // echo "</pre>";
                // die();
            }
            elseif(!empty($p_id) && $p_id == 'prod3')
            {
                $userSubject = 'Pay for basisydelse module';
                $adminSubject= 'Pay for basisydelse module';
                // User Message
                $message = array(
                    'subject' => '6. '.$userSubject,
                    'from_email' => $sender_email,
                    'to' => array(
                    array('email' => $frmEmail, 'name' => $frmfname.' '.$frmlname),
                    array('email' => $admin_info_email, 'name' => $admin_info_name),
                    array('email' => $admin_support_email, 'name' => $admin_support_name)
                    ),
                    "merge_language" => "handlebars",
                    'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                    'merge_vars' => array(array(
                        'rcpt' => $frmEmail,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_info_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        array(
                        'rcpt' => $admin_support_email,
                        'vars' => array(
                            array('name' => 'EMAIL', 'content' => $frmEmail),
                            array('name' => 'user_template', 'content' => true),
                            array('name' => 'active', 'content' => "$activation_link"),
                            array('name' => 'username', 'content' => $contact_persons_),
                            array('name' => 'companyName', 'content' => $company_name),
                            array('name' => 'contact_person', 'content' => $contact_persons_),
                            array('name' => 'cvr', 'content' => ''),
                            array('name' => 'fromaddress', 'content' => ''),
                            array('name' => 'frompost', 'content' => ''),
                            array('name' => 'formby', 'content' => ''),
                            array('name' => 'formtlp', 'content' => ''),
                            array('name' => 'package_type', 'content' => $license),
                            array('name' => 'formemail', 'content' => $frmEmail),
                            array('name' => 'pakke_navn', 'content' => $pakke_navn),
                            array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                            array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                            )),
                        ));
                $template_content = array(
                    array('name' => 'main', 'content' => 'thanks for signing up.'),
                    array('name' => 'userpass', 'content' => $rand_str),
                    array('name' => 'username', 'content' => $contact_persons_),
                    array('name' => 'contact_person', 'content' => $contact_persons),
                    array('name' => 'active','content' => "$activation_link"),
                    array('name' => 'useremail', 'content' => $frmEmail),
                    array('name' => 'account_type', 'content' => $license),
                    array('name' => 'price', 'content' => ''),
                    array('name' => 'pakke_navn', 'content' => $pakke_navn),
                    array('name' => 'no_of_kunder', 'content' => $no_of_kunder),
                    array('name' => 'no_of_tilbud', 'content' => $no_of_tilbud),
                );
                $mailchimp = new MyMailChimp();
                $response = $mailchimp->sendTemplate("produkt_basisydelse_modul", $template_content, $message);
            }

        }
    }

    public function Test_email()
    {

        $rand_str = $this->generateRandomString(12);

        $sender_email = 'no-reply@clebiz.dk';
        $email = 'ia@wayio.dk';
        $username = "Imran Aslam";
        $activation_link = "http://app.clebiz.dk/login";
        $license = 'Test';

        $message = array(
            'subject' => "Test the email",
            'from_email' => $sender_email,
            'to' => array(array('email' => $email, 'name' => $username)),
            "merge_language" => "handlebars",
            'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
            'merge_vars' => array(array(
                'rcpt' => $email,
                'vars' =>
                    array(
                        array(
                            'name' => 'EMAIL',
                            'content' => $email),
                        array(
                            'name' => 'user_template',
                            'content' => true),
                        array(
                            'name' => 'companyName',
                            'content' => ''),
                        array(
                            'name' => 'contact_person',
                            'content' => $username),
                        array(
                            'name' => 'cvr',
                            'content' => ''),
                        array(
                            'name' => 'fromaddress',
                            'content' => ''),
                        array(
                            'name' => 'username',
                            'content' => $username),
                        array(
                            'name' => 'frompost',
                            'content' => ''),
                        array(
                            'name' => 'formby',
                            'content' => ''),
                        array(
                            'name' => 'active',
                            'content' => "$activation_link"),
                        array(
                            'name' => 'formemail',
                            'content' => $email),
                        array(
                            'name' => 'formtlp',
                            'content' => ''),
                        array(
                            'name' => 'package_type',
                            'content' => $license),
                    ))));
        $template_content = array(
            array(
                'name' => 'main',
                'content' => 'thanks for signing up.'),
            array(
                'name' => 'userpass',
                'content' => $rand_str),
            array(
                'name' => 'username',
                'content' => $username),
            array(
                'name' => 'contact_person',
                'content' => $username),
            array(
                'name' => 'active',
                'content' => "$activation_link"),
            array(
                'name' => 'useremail',
                'content' => $email),
            array(
                'name' => 'account_type',
                'content' => $license),
            array(
                'name' => 'price',
                'content' => ''),
        );

        $mailchimp = new MyMailChimp(config('mail.MAILCHIMP_APIKEY'));
        //$mailchimp->apikey = config('mail.MAILCHIMP_APIKEY');
        // $response = $mailchimp->sendTemplate("Clebiz_3_Months_Unsubscribed", $template_content, $message);
        echo "<pre>";
        print_r(@$response);
        echo "</pre>";
        exit;
        // if($response)
        // {
        //  echo 'Ok';
        // }
        // else
        // {
        //  echo 'Error';
        // }

    }

    /*
    |   WEBHOOK FUNCTION FOR CHARGE_SUCCEED
    */
    private function chargeSucceed($event, $payload)
    {
        $event_obj  = $event->data->object;
        $customer   = $event_obj->customer;
        $charge_id  = $event_obj->id;
        $email      = $event_obj->billing_details->email;
        $amount     = $event_obj->amount/100;
        $currency   = $event_obj->currency;
        $status     = $event_obj->status;
        // $created = date("Y-m-d H:i:s", $event->created);
        $pay_id     = $event_obj->payment_intent;

        //  TO IDENTIFY THE UNIQUE REQUEST
        // $request = $this->uniqueRequest($event->request);

        //  GET USER
        $user= DB::table('users')->where('email', '=', $email)->first(array('*'));

        if(empty($user->id))
        {
            exit;
        }
        //  GET COMPANY OF USER
        $company =DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=',$user->id)
            ->first(array('companies.id','companies.c_name','companies.member_ship'));

        /*
                FILTER FOR USER SUBSCRIPTION IF IT EXIST
                    AS DIFFERENT WEBHOOKS TIMING ARE DIFFERENT,
                    JUST IN CASE IF CHECKOUT SESSION WEBHOOK CAME FIRST
        */
        $usubs_filter = DB::table('users_subscription')
            ->where( 'usubs_user_email', "=", $email)
            ->where( 'usubs_user_id',    "=", $user->id)
            ->where( 'usubs_company_id', "=", $company->id)
            ->where( 'usubs_customer',   "=", $customer)
            ->where( 'usubs_active',     "=", 1);

        /*
            REQUEST TO IDENTIFY THE CHECKOUT WEBHOOK CAME FIRST
                ALSO FOR UNIQUE IDENTIFICATION, CUSTOMER IS A UNIQUE IDENTIFIER
                REQUEST IS FOR SUBSCRIPTION USERS, TO IDENTIFY WEBHOOKS CHAIN
        */
        $subs_info = $usubs_filter->first();

        /*
         |
         |  CHECK FOR SUBSCRIPTION AND UPDATE STATUS; IF CHARGE WEBHOOK CAME FIRST
         |
        */
        if(isset($subs_info->usubs_customer_subsid ) && !empty($subs_info->usubs_customer_subsid) )
        {
            if(!empty($subs_info->usubs_end_date) && ($subs_info->usubs_end_date <= date("Y-m-d H:i:s")) )
            {
                $this->updateSubscriptionActiveStatus($company->id, $customer, $subs_info->usubs_customer_subsid);
                $subs_info = false;
            }
        }

        if(!$subs_info)
        {   // IF THIS WEBHOOK COMES BEFORE CHECKOUT OR RE SUBSCRIPTION TIME
            if(!empty($subs_info->usubs_pay_id) && !empty($pay_id) && $subs_info->usubs_pay_id == $pay_id)
            {
                $subs_result =  $usubs_filter->where( 'usubs_pay_id', "=", $pay_id)
                    ->update( array(
                        'usubs_status' => $status,
                        'date_updated' => date('Y-m-d H:i:s'),
                        'users_type'   => '22',
                    ));

            }
            else
            {

                $subs_result = DB::table('users_subscription')->insertGetId(
                    array(
                        'usubs_company_id'  => $company->id,
                        'usubs_user_id'     => $user->id,
                        'usubs_user_email'  => $email,
                        'usubs_customer'    => $customer,
                        'usubs_status'      => $status,
                        'usubs_pay_id'      => $pay_id,
                        'usubs_response'    => $payload,
                        'date_created'      => date('Y-m-d H:i:s'),
                        'date_updated'      => date('Y-m-d H:i:s'),
                        'users_type'        => '2',
                    ));
            }

            $subs_info = $usubs_filter->first();

        }
        else
        {

            //  IF THIS WEBHOOK COMES AFTER CHECKOUT SESSION
            $subs_result =  $usubs_filter->update( array(
                'usubs_status' => $status,
                'usubs_pay_id' => $pay_id,
                'date_updated' => date('Y-m-d H:i:s'),
                'users_type'   => '22',
            ));

        }

        /*
            INVOICE COMES IN A DESCRIPTION OF CHARGE OBJECT
                BUT THIS IS ONLY IN CASE OF SUBSCRIPTION
                SINGLE PAYMENT DOESN'T CONSIST THE INVOICE ID OR ANY WEBHOOKS OF INVOICE
        */
        $invoice = NULL;
        if(isset($event_obj->description) && !empty($event_obj->description))
        {
            if(strpos($event_obj->description, 'Invoice') !== false)
            {
                $invoiced = explode(" ", $event_obj->description);
                $invoice = $invoiced[1];
            }
        }

        $pay_result = DB::table('users_payments')->insertGetId(
            array(
                'upay_user_id'      => $user->id,
                'upay_subs_id'      => $subs_info->id,
                'upay_company_id'   => $company->id,
                'charge_id'         => $charge_id,
                'amount'            => $amount,
                'currency'          => $currency,
                'invoice'           => $invoice,
                'upay_status'       => $status,
                'upay_response'     => $payload,
                'upay_date_created' => date('Y-m-d H:i:s'),
                'upay_date_updated' => date('Y-m-d H:i:s'),
            ));
    }

    /*
     |      WEBHOOK FUNCTION FOR INVOICE PARMENT_SUCCEED
     */

    private function invoiceSucceed($event, $payload)
    {

        

        $event_obj  = $event->data->object;
        $customer   = $event_obj->customer;
        $email      = $event_obj->customer_email;
        $status     = $event_obj->status;
        $subscription = $event_obj->subscription ? $event_obj->subscription : NULL;
        $pay_id     = $event_obj->payment_intent;
        $line_data  = $event_obj->lines->data ? current($event_obj->lines->data) : '';
        $start_date = $line_data->period->start ? date("Y-m-d H:i:s", $line_data->period->start) : '';
        $end_date   = $line_data->period->end ? date("Y-m-d H:i:s", $line_data->period->end) : '';
        /*$mode_type = '';

        if(!empty(Session::get('p_id')) && Session::get('p_id') == 'p1')
        {
            $mode_type = 'single_payment';
        }
        elseif(!empty(Session::get('p_id')) && Session::get('p_id') == 'p2')
        {
            $mode_type = 'dual_payment';
        }
        elseif(!empty(Session::get('p_id')) && Session::get('p_id') == 'prod1')
        {
            $mode_type = 'prod_translation';
        }*/

        //  TO IDENTIFY THE UNIQUE REQUEST
        // $request = $this->uniqueRequest($event->request);

        $user= DB::table('users')->where('email', '=', $email)->first();
        $company =DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=',$user->id)
            ->first(array('companies.id','companies.c_name','companies.member_ship'));

        /*
        |
        |   CHANGING STATUS OF PREVIOUS SUBSCRIPTION
        |
        */
        $this->updateSubscriptionActiveStatus($company->id, $customer, $subscription);

        /*
        |
        |   CREATING FILTERS OF CURRENTLY/NEWLY WEBHOOK CAME FOR SUBSCRIPTION
        |
        */

        $usubs_prev_count = DB::table('users_subscription')
            ->where( 'usubs_user_id',    "=", $user->id)
            ->where( 'usubs_company_id', "=", $company->id)
            ->where( 'usubs_customer',   "=", $customer)
            ->where( 'usubs_customer_subsid',   "=", $subscription)
            ->orderBy('id')
            ->count();

        $usubs_filter = DB::table('users_subscription')
            ->where( 'usubs_user_email', "=", $email)
            ->where( 'usubs_user_id',    "=", $user->id)
            ->where( 'usubs_company_id', "=", $company->id)
            ->where( 'usubs_customer',   "=", $customer)
            ->where( 'usubs_active',     "=", 1);

        //  CHAINING OF WEBHHOKS
        /*
        |       FOR EXAMPLE A WEBHOOK OF SUBSCRIPTION GOT CHAINING AS DIFFERENT WEBHOOKS HITS
        |           TO IDENIFY THE UNIQUENESS OF RECORD AND TO UPDATE THE RECORD OF A SINGLE SUBSCRIPTION
        |               REQUEST IS BEEN STORE TO IDENTIFY ALL THAT
        */
        $usubs_info = $usubs_filter->first();

        if(!$usubs_info)
        {
            if(!empty($usubs_info->usubs_pay_id) && !empty($pay_id) && $usubs_info->usubs_pay_id == $pay_id)
            {
                if(!empty($event->data->object->lines->data[0]->type) && $event->data->object->lines->data[0]->type == 'subscription' )
                {
                    if($usubs_prev_count > 0)
                    {
                        $usubs_prev_data = DB::table('users_subscription')
                                                ->where( 'usubs_user_id',    "=", $user->id)
                                                ->where( 'usubs_company_id', "=", $company->id)
                                                ->where( 'usubs_customer',   "=", $customer)
                                                ->where( 'usubs_customer_subsid',   "=", $subscription)
                                                ->orderBy('id')
                                                ->first();
                        $subs_result = DB::table('users_subscription')
                        ->where( 'usubs_user_email', "=", $email)
                        ->where( 'usubs_user_id',    "=", $user->id)
                        ->where( 'usubs_company_id', "=", $company->id)
                        ->where( 'usubs_pay_id',     "=", $pay_id)
                        ->where( 'usubs_customer',   "=", $customer)
                        ->where( 'usubs_active',     "=", 1)
                        ->update( array(
                            'usubs_start_date'      => $start_date,
                            'usubs_end_date'        => $end_date,
                            'usubs_status'          => $status,
                            'usubs_customer_subsid' => $subscription,
                            'date_updated'          => date('Y-m-d H:i:s'),
                            'users_type'            => '33',
                            'usubs_mode'            => 'subscription',
                            'usubs_mode_type'       => $usubs_prev_data->usubs_mode_type
                        ));
                    }
                    else
                    {
                        $subs_result = DB::table('users_subscription')
                        ->where( 'usubs_user_email', "=", $email)
                        ->where( 'usubs_user_id',    "=", $user->id)
                        ->where( 'usubs_company_id', "=", $company->id)
                        ->where( 'usubs_pay_id',     "=", $pay_id)
                        ->where( 'usubs_customer',   "=", $customer)
                        ->where( 'usubs_active',     "=", 1)
                        ->update( array(
                            'usubs_start_date'      => $start_date,
                            'usubs_end_date'        => $end_date,
                            'usubs_status'          => $status,
                            'usubs_customer_subsid' => $subscription,
                            'date_updated'          => date('Y-m-d H:i:s'),
                            'users_type'            => '33',
                            'usubs_mode'            => 'subscription',
                            // 'usubs_mode_type'       => 'subscription'
                        ));
                    }
                }
                else
                {
                    $subs_result = DB::table('users_subscription')
                        ->where( 'usubs_user_email', "=", $email)
                        ->where( 'usubs_user_id',    "=", $user->id)
                        ->where( 'usubs_company_id', "=", $company->id)
                        ->where( 'usubs_pay_id',     "=", $pay_id)
                        ->where( 'usubs_customer',   "=", $customer)
                        ->where( 'usubs_active',     "=", 1)
                        ->update( array(
                            'usubs_start_date'      => $start_date,
                            'usubs_end_date'        => $end_date,
                            'usubs_status'          => $status,
                            'usubs_customer_subsid' => $subscription,
                            'date_updated'          => date('Y-m-d H:i:s'),
                            'users_type'            => '33',
                        ));
                }


            }
            else
            {

                if(!empty($event->data->object->lines->data[0]->type) && $event->data->object->lines->data[0]->type == 'subscription' )
                {

                    $usubs_check = DB::table('users_subscription')
                        ->where( 'usubs_user_email', "=", $email)
                        ->where( 'usubs_user_id',    "=", $user->id)
                        ->where( 'usubs_company_id', "=", $company->id)
                        ->where( 'usubs_customer',   "=", $customer)
                        ->where( 'usubs_customer_subsid',    "=", $subscription)
                        ->where( 'usubs_pay_id',     "=", $pay_id)
                        ->where( 'usubs_mode',   "=", 'subscription')
                        ->first();
                    if(!$usubs_check)
                    {
                        $usubs_pre_filter = DB::table('users_subscription')->insertGetId(array(
                            'usubs_company_id'      => $company->id,
                            'usubs_user_id'             => $user->id,
                            'usubs_user_email'          => $email,
                            'usubs_customer'            => $customer,
                            'usubs_customer_subsid' => $subscription,
                            'usubs_start_date'          => $start_date,
                            'usubs_end_date'            => $end_date,
                            'usubs_status'          => $status,
                            // 'usubs_customer_subsid'  => $subscription,
                            'usubs_pay_id'          => $pay_id,
                            'usubs_response'            => $payload,
                            'date_created'          => date('Y-m-d H:i:s'),
                            'date_updated'          => date('Y-m-d H:i:s'),
                            'users_type'               => '3',
                            'usubs_mode'            => 'subscription',
                            // 'usubs_mode_type'       => 'subscription'
                        ));
                    }
                    else
                    {
                        $usubs_pre_filter = $usubs_check->id;
                        $subs_result = DB::table('users_subscription')
                            ->where( 'id', "=", $usubs_pre_filter)
                            ->update( array(
                                'usubs_company_id'      => $company->id,
                                'usubs_user_id'             => $user->id,
                                'usubs_user_email'          => $email,
                                'usubs_customer'            => $customer,
                                'usubs_customer_subsid' => $subscription,
                                'usubs_start_date'          => $start_date,
                                'usubs_end_date'            => $end_date,
                                'usubs_status'          => $status,
                                // 'usubs_customer_subsid'  => $subscription,
                                'usubs_pay_id'          => $pay_id,
                                'usubs_response'            => $payload,
                                'date_created'          => date('Y-m-d H:i:s'),
                                'date_updated'          => date('Y-m-d H:i:s'),
                                'users_type'               => '3',
                                'usubs_mode'            => 'subscription',
                                // 'usubs_mode_type'       => 'subscription'
                            ));

                    }


                }
                else
                {

                    $usubs_check = DB::table('users_subscription')
                        ->where( 'usubs_user_email', "=", $email)
                        ->where( 'usubs_user_id',    "=", $user->id)
                        ->where( 'usubs_company_id', "=", $company->id)
                        ->where( 'usubs_customer',   "=", $customer)
                        ->where( 'usubs_customer_subsid',    "=", $subscription)
                        ->where( 'usubs_pay_id',     "=", $pay_id)
                        ->where( 'usubs_mode',   "=", 'subscription')
                        ->first();
                    if(!$usubs_check)
                    {
                        $usubs_pre_filter = DB::table('users_subscription')->insertGetId(array(
                            'usubs_company_id'      => $company->id,
                            'usubs_user_id'             => $user->id,
                            'usubs_user_email'          => $email,
                            'usubs_customer'            => $customer,
                            'usubs_customer_subsid' => $subscription,
                            'usubs_start_date'          => $start_date,
                            'usubs_end_date'            => $end_date,
                            'usubs_status'          => $status,
                            'usubs_customer_subsid'     => $subscription,
                            'usubs_pay_id'          => $pay_id,
                            'usubs_response'            => $payload,
                            'date_created'          => date('Y-m-d H:i:s'),
                            'date_updated'          => date('Y-m-d H:i:s'),
                            'users_type'               => '3',
                        ));
                    }
                    else
                    {
                        $usubs_pre_filter = $usubs_check->id;
                        $subs_result = DB::table('users_subscription')
                            ->where( 'id', "=", $usubs_pre_filter)
                            ->update( array(
                                'usubs_company_id'      => $company->id,
                                'usubs_user_id'             => $user->id,
                                'usubs_user_email'          => $email,
                                'usubs_customer'            => $customer,
                                'usubs_customer_subsid' => $subscription,
                                'usubs_start_date'          => $start_date,
                                'usubs_end_date'            => $end_date,
                                'usubs_status'          => $status,
                                'usubs_customer_subsid'     => $subscription,
                                'usubs_pay_id'          => $pay_id,
                                'usubs_response'            => $payload,
                                'date_created'          => date('Y-m-d H:i:s'),
                                'date_updated'          => date('Y-m-d H:i:s'),
                                'users_type'               => '3',
                            ));

                    }

                }
            }


        }
        else
        {
            if(!empty($event->data->object->lines->data[0]->type) && $event->data->object->lines->data[0]->type == 'subscription' )
            {
                if($usubs_prev_count > 0)
                {
                    $usubs_prev_data = DB::table('users_subscription')
                                            ->where( 'usubs_user_id',    "=", $user->id)
                                            ->where( 'usubs_company_id', "=", $company->id)
                                            ->where( 'usubs_customer',   "=", $customer)
                                            ->where( 'usubs_customer_subsid',   "=", $subscription)
                                            ->orderBy('id')
                                            ->first();
                    $subs_result =  $usubs_filter->update( array(
                                                    'usubs_start_date'      => $start_date,
                                                    'usubs_end_date'        => $end_date,
                                                    'usubs_status'          => $status,
                                                    'usubs_pay_id'          => $pay_id,
                                                    'usubs_customer_subsid' => $subscription,
                                                    'date_updated'          => date('Y-m-d H:i:s'),
                                                    'users_type'            => '33',
                                                    'usubs_mode'            => 'subscription',
                                                    'usubs_mode_type'       => $usubs_prev_data->usubs_mode_type
                                                ));
                }
                else
                {
                    $subs_result =  $usubs_filter->update( array(
                                                    'usubs_start_date'      => $start_date,
                                                    'usubs_end_date'        => $end_date,
                                                    'usubs_status'          => $status,
                                                    'usubs_pay_id'          => $pay_id,
                                                    'usubs_customer_subsid' => $subscription,
                                                    'date_updated'          => date('Y-m-d H:i:s'),
                                                    'users_type'            => '33',
                                                    'usubs_mode'            => 'subscription',
                                                    // 'usubs_mode_type'       => 'subscription'
                                                ));

                }
                

            }
            else
            {
                $subs_result =  $usubs_filter->update( array(
                    'usubs_start_date'      => $start_date,
                    'usubs_end_date'        => $end_date,
                    'usubs_status'          => $status,
                    'usubs_pay_id'          => $pay_id,
                    'usubs_customer_subsid' => $subscription,
                    'date_updated'          => date('Y-m-d H:i:s'),
                    'users_type'            => '33',
                ));
            }

        }
        $todate_num = strtotime("now");
        $end_date_num = strtotime($end_date);
        if(($usubs_prev_count > 0) && ($end_date_num >= $todate_num))
        {
            $usubs_prev_data_check = DB::table('users_subscription')
            ->where( 'usubs_user_id',    "=", $user->id)
            ->where( 'usubs_company_id', "=", $company->id)
            ->where( 'usubs_customer',   "=", $customer)
            ->where( 'usubs_customer_subsid',   "=", $subscription)
            ->orderBy('id')
            ->first();
            /*$company_arr = array();
            if($usubs_prev_data_check->usubs_mode_type == 'prod_translation')
            {
                $company_arr = array('c_modul_translate' => 1);
            }
            elseif($usubs_prev_data_check->usubs_mode_type == 'prod_updated_feature')
            {
                $company_arr = array('c_modul_new_feature' => 1);
            }
            elseif($usubs_prev_data_check->usubs_mode_type == 'prod_basisydelse')
            {
                $company_arr = array('c_modul_basisydelse' => 1);
            }
            if(count($company_arr) > 0)
            {
                $company_result = DB::table('companies')
                            ->where( 'id', "=", $company->id)
                            ->update($company_arr);
            }*/

            if($usubs_prev_data_check->usubs_mode_type == 'prod_translation')
            {
                $company_result = DB::table('companies')
                            ->where( 'id', "=", $company->id)
                            ->update(array('c_modul_translate' => 1));
            }
            elseif($usubs_prev_data_check->usubs_mode_type == 'prod_updated_feature')
            {
                $company_result = DB::table('companies')
                            ->where( 'id', "=", $company->id)
                            ->update(array('c_modul_new_feature' => 1));
            }
            elseif($usubs_prev_data_check->usubs_mode_type == 'prod_basisydelse')
            {
                $company_result = DB::table('companies')
                            ->where( 'id', "=", $company->id)
                            ->update(array('c_modul_basisydelse' => 1));
            }
        }
    }

    /*
     | WHEN MANUALLY CANCELED THE SUBSCRIPTION OF A USER/CUSTOMER
     */
    private function subscriptionCancel($event, $payload)
    {
        $event_obj      = $event->data->object;
        $subscription   = $event_obj->id ? $event_obj->id : NULL;
        $customer       = $event_obj->customer;
        $status         = $event_obj->status;
        $canceled_date  = $event_obj->canceled_at ? date('Y-m-d H:i:s', $event_obj->canceled_at) :  '';
        // echo "$subscription ===== ".$subscription."<br>";
        // echo "$customer ===== ".$customer."<br>";
        // echo "$status ===== ".$status."<br>";
        // echo "$canceled_date ===== ".$canceled_date."<br>";
        
        $filter = DB::table('users_subscription')
            ->where( 'usubs_customer', "=", $customer )
            ->where( 'usubs_customer_subsid', "=", $subscription )
            ->where( 'usubs_active', "=", 1);

        $subs_info     = $filter->first();


        $update         = $filter->update(
                                            array(
                                                'usubs_status'      => $status,
                                                // 'usubs_end_date' => $canceled_date,
                                                'usubs_active'      => 0,
                                                'date_updated'      => $canceled_date,
                                                'users_type'        => '4',
                                            )
                                        );

        if($update)
        {
            //  GET COMPANY DETAILS
            $company_info =DB::table('companies')
                ->where('companies.id', '=', $subs_info->usubs_company_id)
                ->first(array('companies.id', 'companies.c_name', 'companies.c_email'));
            if($subs_info->usubs_mode_type == 'prod_translation')
            {
                $company_update =DB::table('companies')
                                    ->where('companies.id', '=', $subs_info->usubs_company_id)
                                    ->update(array('c_modul_translate' => 0));
            }
            elseif($subs_info->usubs_mode_type == 'prod_updated_feature')
            {
                $company_update =DB::table('companies')
                                    ->where('companies.id', '=', $subs_info->usubs_company_id)
                                    ->update(array('c_modul_new_feature' => 0)); 
            }
            elseif($subs_info->usubs_mode_type == 'prod_basisydelse')
            {
                $company_update =DB::table('companies')
                                    ->where('companies.id', '=', $subs_info->usubs_company_id)
                                    ->update(array('c_modul_basisydelse' => 0));  
            }
            else
            {
                $company_update =DB::table('companies')
                                    ->where('companies.id', '=', $subs_info->usubs_company_id)
                                    ->update(array('member_ship' => 'basis'));                
            }




            /*//    SEND MAIL TO ADMIN
            $msg = Config::get('mail_templates.kunder_cancel_subs_approve');
            $start_date = date('d, M - Y | H:i:s', strtotime($subs_info->usubs_start_date));
            $end_date = date('d, M - Y | H:i:s', strtotime($subs_info->usubs_end_date));
            $today = date('d, M - Y | H:i:s');

            $mail_body = str_replace(
                array("@COMPANY@", "@EMAIL@", "@SUBSCRIPTION@", "@CUSTOMER_ID@", "@SUBSEMAIL@", "@START_DATE@", "@END_DATE@", "@TODAY@" ),
                array($company_info->c_name, $company_info->c_email, $subs_info->usubs_customer_subsid, $subs_info->usubs_customer, $subs_info->usubs_user_email, $start_date, $end_date, $today ),
                $msg
            );

            $mail['email'] = 'ua@clecoconsult.com';
            $mail['subject'] = 'Anmodning om annullering af abonnement Godkendt af Stripe';
            $mail['body'] = $mail_body;

            Message::send(function($message) use ($mail)
            {
                $message->to($mail['email']);
                $message->from('no-reply@dev.clebiz.dk', 'Clebiz.dk');

                $message->subject($mail['subject']);
                $message->body($mail['body']);
                $message->html(true);
            });

            //  SEND MAIL TO CUSTOMER/COMPANY
            $msg = Config::get('mail_templates.kunder_cancel_subs_approve_tokunde');

            $mail_body = str_replace(
                array("@COMPANY@", "@EMAIL@", "@START_DATE@", "@END_DATE@", "@TODAY@" ),
                array($company_info->c_name, $company_info->c_email, $start_date, $end_date, $today ),
                $msg
            );

            $mail['email'] = $company_info->c_email;
            $mail['subject'] = 'Abonnementet er annulleret';
            $mail['body'] = $mail_body;

            Message::send(function($message) use ($mail)
            {
                $message->to($mail['email']);
                $message->from('no-reply@dev.clebiz.dk', 'Clebiz.dk');

                $message->subject($mail['subject']);
                $message->body($mail['body']);
                $message->html(true);
            });*/
        }
    }

    /*
    |
    |   CHANGING STATUS OF PREVIOUS SUBSCRIPTION
    |
    */
    private function updateSubscriptionActiveStatus($company_id, $customer, $subscription)
    {
        $usubs_pre_filter = DB::table('users_subscription')
            ->where( 'usubs_company_id', "=", $company_id )
            ->where( 'usubs_customer',   "=", $customer )
            ->where( 'usubs_customer_subsid', '=', $subscription )
            ->where( 'usubs_status', '=', 'paid' )
            ->where( 'usubs_active', '=', 1 )
            ->update( array( 'usubs_active' => 0, 'users_type' => '5' ) );
    }

    public function cancelProductSubscription(Request $request, $product_type)
    {
        $userid = Auth::user()->id;
        $fetchCompany = $this->fetchCompany();
        $checkDate = date('Y-m-d H:i:s');
        $usubs_data_count = 0;
        $query = DB::table('users_subscription')
            ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
            ->where("users_subscription.usubs_user_id", '=', $userid)
            ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
            ->orderBy('users_subscription.id', 'desc')
            ->orderBy('users_subscription.usubs_active', 'desc')
            ->orderBy('date_created', 'desc')
            ->where("users_subscription.usubs_end_date", '>=',$checkDate)
            ->where('users_subscription.usubs_mode_type', '=', $product_type)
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
            ));
        $usubs_data_count = count($query->get());

        if($usubs_data_count > 0)
        {
            try
            {
                $error = 0;
                $result = $query->first();
                $subId = $result->id;

                $cancelDate = $result->usubs_end_date;
                $str_cancelDate = strtotime($cancelDate);
                \Stripe\Stripe::setApiKey(Config::get('stripe.stripe_skey'));
                \Stripe\Subscription::update($result->usubs_customer_subsid, ['cancel_at_period_end' => true, 'proration_behavior'=> 'none']);
                /*\Stripe\Subscription::update($result->usubs_customer_subsid, ['cancel_at' => $str_cancelDate, 'proration_behavior'=> 'none']);*/
            }
            catch(\Exception $e)
            {
                $error = 1;
            }
        }
        if($error == 1)
        {
            $msg = 'Some error in it. Kindly try once again.';
            $alert = 'warning';
            return Redirect::to('/product')->with($alert, $msg);
        }
        else
        {
            $userMetaData = DB::table('users_metadata')
                ->where('user_id','=',Auth::user()->id)
                ->first();
            $frmfname = @$userMetaData->first_name;
            $frmlname = @$userMetaData->last_name;
            $frmEmail = @Auth::user()->email;
            // $frmEmail = 'ia@wayio.dk';
            $activation_link = "http://app.clebiz.dk/login";
            $license = 'Gratis';
            if ($license == 'premium') {
                //$license='pro';   // commented by TGH on 14OCT19
                $license = 'Gratis';
            }
            $userSubject = 'Velkommen til clebiz - Aktiver din konto';
            $adminSubject = 'Ny ' . strtolower($license) . ' bruger registreret';
            $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5");
            $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons = $frmfname . ' ' . $frmlname;
            $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
            $to_find = $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);
            $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
            $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
            $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);
            // if ($trial == true)
            // {
            //  $license = 'Gratis';
            // }


            $admin_info_name = config('mail.ADMIN_INFO_NAME');
            $admin_support_name = config('mail.ADMIN_SUPPORT_NAME');
            $sender_email = 'no-reply@clebiz.dk';

            $admin_info_email = config('mail.ADMIN_INFO_EMAIL');
            $admin_support_email = config('mail.ADMIN_SUPPORT_EMAIL');
            if($product_type == 'prod_basisydelse')
            {
                $subject = 'Annuller opsigelse af kædekunder modul';
                $subject = str_replace($to_find, $find, $subject);
                $productname = "Kædekunder modul";
                $template = 'Opsigelse_af_kaedekunder_modul';
            }
            elseif($product_type == 'prod_updated_feature')
            {
                $subject = 'Annuller opsigelse af nøgle funktion modul';
                $subject = str_replace($to_find, $find, $subject);
                $productname = "Nøgle funktion modul";
                $template = 'Opsigelse_af_nogle_funktion_modul';
            }
            elseif($product_type == 'prod_translation')
            {
                $subject = 'Annuller opsigelse af oversættelse modul';
                $subject = str_replace($to_find, $find, $subject);
                $productname = "Oversættelse modul";
                $template = 'Opsigelse_af_oversaettelse_modul';
            }

            $productname = str_replace($to_find, $to_replace_with, $productname);

            // $adminSubject = 'Ny ' . strtolower($license) . ' bruger registreret';
            $rand_str = $this->generateRandomString(12);
            $expiry_date = date('d/m-Y H:i:s',$str_cancelDate);
            $dage = 0;
            $now = time(); // or your date as well
            $your_date = strtotime(date('Y-m-d',$str_cancelDate));
            $datediff = $your_date - $now;
            $dage = round($datediff / (60 * 60 * 24));            

            $message = array(
                'subject' => $subject,
                'from_email' => $sender_email,
                'to' => array(
                            array('email' => $frmEmail, 'name' => $frmfname_.' '.$frmlname_),
                            array('email' => $admin_info_email, 'name' => $admin_info_name),
                            array('email' => $admin_support_email, 'name' => $admin_support_name)
                        ),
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
                                'name' => 'admin_template',
                                'content' => true),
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
                                'name' => 'username',
                                'content' => $contact_persons_),
                            array(
                                'name' => 'frompost',
                                'content' => ''),
                            array(
                                'name' => 'formby',
                                'content' => ''),
                            array(
                                'name' => 'active',
                                'content' => "$activation_link"),
                            array(
                                'name' => 'formemail',
                                'content' => $frmEmail),
                            array(
                                'name' => 'formtlp',
                                'content' => ''),
                            array(
                                'name' => 'package_type',
                                'content' => $license),
                            array(
                                'name' => 'expiry_date',
                                'content' => $expiry_date),
                            array(
                                'name' => 'PRODUKT',
                                'content' => $productname),
                            array(
                                'name' => 'DAGE',
                                'content' => $dage),
                            array(
                                'name' => 'one_more_subscription_text',
                                'content' => ''),
                        ))));


            $template_content = array(
                array(
                    'name' => 'main',
                    'content' => 'thanks for signing up.'),
                array(
                    'name' => 'userpass',
                    'content' => $rand_str),
                array(
                    'name' => 'username',
                    'content' => $contact_persons_),
                array(
                    'name' => 'contact_person',
                    'content' => $contact_persons),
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
            $response_info = $mailchimp->sendTemplate($template, $template_content, $message);
            DB::table('users_subscription')
                ->where('id','=',$subId)
                ->update(array(
                    'usubs_cancel_date' => $cancelDate
                ));
            $msg = 'your subscription will be cancel on dated: '.date('d-m-Y H:i:s',$str_cancelDate);
            $alert = 'message';
        }
        return Redirect::to('thank_you?p_id=us_prod&prodtype='.$product_type.'&canceldate='.$str_cancelDate)->with($alert, $msg);
    }
    public function releaseProductSubscription(Request $request, $sid, $id){

        $count_users_subscription = DB::table('users_subscription')
            ->where('id','=',$id)
            ->where('usubs_customer_subsid','=',$sid)
            ->count();

        if($count_users_subscription > 0)
        {
            \Stripe\Stripe::setApiKey(Config::get('stripe.stripe_skey'));
            \Stripe\Subscription::update(
                $sid,
                [
                    'cancel_at_period_end' => false,
                    'proration_behavior'=> 'none'

                ]
            );

            $update_users_subscription = DB::table('users_subscription')
                ->where( 'id', "=", $id)
                ->update( array(
                    'usubs_cancel_date'    => null
                ));

        }
        /*$msg = 'Some error in it. Kindly try once again.';
            $alert = 'warning';
            return Redirect::to('/product')->with($alert, $msg);*/
        return Redirect::to('/product');
    }    
}

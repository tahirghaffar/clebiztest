<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mailchimpcustom\MyMailChimp;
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

class CronjobsController extends Controller
{

    public function action_sendpaamindelser()
    {
        // echo "MAILCHIMP_LIST_ID: ".config('mail.MAILCHIMP_LIST_ID');
        // echo "MAILCHIMP_APIKEY: ".config('mail.MAILCHIMP_APIKEY');
        // exit;
        $companies = DB::table('companies')->where('member_ship','=','pro')->get();
        $fetchCompany = $mails = array();
        echo '<pre>';
        $a = 0;
        foreach($companies as $c)
        {
            $tid1 = mktime(0,0,0, date("m", time()), date("d",time()), date("Y",time()));
            $tid2 = mktime(23,59,59, date("m", time()), date("d",time()), date("Y",time()));
            // echo $c->id.' ==== '.date('Y-m-d H:i:s',$tid1).' === '.date('Y-m-d H:i:s',$tid2);
            // echo "<br>";
            $paamindelser = DB::table('paamindelser')
                ->where('company_id','=',$c->id)
                ->where('tidspunkt','>=',$tid1)
                ->where('tidspunkt','<=',$tid2)
                ->get();
            
        // print_r($paamindelser);
      
            // echo '<pre>';
            if(count($paamindelser) >= 1)
            {   
                
                $mail[$a]["tomail"] = $c->c_email;
                //$mail["ccmail"] = 'tgh@clecoconsult.dk';  / if we include it, yet mailchimp does not send ccmail
                $mail[$a]["tocompany"] = $c->c_name;
                $mail[$a]["paamindelser"] = count($paamindelser);
                
                $fetchCompany[] = $c;


                
                $paamindelser2 = DB::table('paamindelser')
                                    ->where('company_id','=',$c->id)
                                    ->where('tidspunkt','>=',$tid1)
                                    ->where('tidspunkt','<=',$tid2)
                                    ->groupBy('opret_af')
                                    ->get();
                $paamindelser_count =0;
                $a++;
                foreach($paamindelser2 as $p)
                {
                    $users_count = DB::table('users')
                                        ->where('id','=',$p->opret_af)
                                        //->where('permissions','LIKE', '%ansat%')
                                        ->count();
                    if($users_count > 0)
                    {
                        $users = DB::table('users')
                                            ->where('id','=',$p->opret_af)
                                            //->where('permissions','LIKE', '%ansat%')
                                            ->first();
                        if(@$users->email != $c->c_email)
                        {                    
                            $paamindelser_count = DB::table('paamindelser')
                                            ->where('company_id','=',$c->id)
                                            ->where('tidspunkt','>=',$tid1)
                                            ->where('tidspunkt','<=',$tid2)
                                            ->where('opret_af', '=', $p->opret_af)
                                            ->count();
                            $mail[$a]['tomail'] = @$users->email;
                            $mail[$a]['tocompany'] = $c->c_name;
                            $mail[$a]['paamindelser'] = $paamindelser_count;
                            $a++;
                        }
                    }
                }
                // echo '<br>condition true<br>';
                


            }
            // echo '</pre>';

        }
        
        $mails = $mail;
        // print_r($mails);
        // echo '</pre>';
        // die('Check it');
        //print_r($fetchCompany);
//exit;
        // echo date('d/m-Y H:i:s');
        // echo "<br><br><br>";
        $this->sendMailPaamindelser($mails, $fetchCompany);
//        DB::table('log')->insert([
//            'url' => 'http://app.clebiz.dk/crons/pamindelser',
//            'event_datetime' => date('Y-m-d H:i:s'),
//            'ip' => $_SERVER['REMOTE_ADDR'],
//            'data' => json_encode(array_map('utf8_encode',$mails)),
//        ]);
        return "done with paamindelser";
    }

    public function sendMailPaamindelser($mails, $fetchCompany)
    {
        $admin_email = config('mail.REMINDER_ADMIN_EMAIL');
        $admin_name = config('mail.REMINDER_SUPPORT_NAME');

        foreach($mails as $i=>$mail)
        {
            $message = array(
                'subject' => 'Dagens p\u00E5mindelser',
                'from_email' => 'no-reply@clebiz.dk',

                'to' => array(
                    array(
                        'email' => $mail['tomail'],
                        'name' => 'clebiz.dk',
                        "type"=>"to"
                    )
                ),


                "merge_language"=>"handlebars",
                'global_merge_vars'=>array(
                    array(
                        'name' => 'tocompany',
                        'content' => str_replace(['Å','Æ','Ø','å','æ','ø'],['\\u00c5','\\u00c6','\\u00d8','\\u00e5','\\u00e6','\\u00f8'],$mail['tocompany'])
                    ),
                    array(
                        'name' => 'paamindelser',
                        'content' => $mail['paamindelser']),
                ),


                'merge_vars' => array(array(
                    //'rcpt' =>$fetchCompany[$i]->c_email,
                    'rcpt' =>$admin_email,
                    'vars' =>
                        array(
                            array(
                                'name' => 'tocompany',
                                'content' => str_replace(['Å','Æ','Ø','å','æ','ø'],['\\u00c5','\\u00c6','\\u00d8','\\u00e5','\\u00e6','\\u00f8'],$mail['tocompany'])
                            ),
                            array(
                                'name' => 'paamindelser',
                                'content' => $mail['paamindelser']),


                        ))));
            if(isset($mail['ccmail']))
            {
                $message['to'][] = array(
                    'email' => $mail['ccmail'],
                    'name' => 'clebiz.dk',
                    "type"=>"to"
                );
            }
            if(isset($mail['bccmail']))
            {
                $message['to'][] = array(
                    'email' => $mail['bccmail'],
                    'name' => 'clebiz.dk',
                    "type"=>"to"
                );
            }
            
            // echo "Mail is sent to following persons: <br>";
            // echo "<pre>";
            // print_r($message);
            // echo "</pre>";
            
            $template_content = array();
            $template_name='Dagens_pamindelser_2021_new';
            $mailchimp = new MyMailChimp();
            $mailchimp->sendTemplate($template_name, $template_content, $message);
        }
        // exit;
    }


    public function index_DELETE_THIS(Request $request)
    {

        $input = $request->input();
        $existinguser = DB::table('users')->where('email','=',$input["email"])->first();
        $emailfilter = filter_var($input["email"], FILTER_VALIDATE_EMAIL);
        if($existinguser->id == null || $emailfilter == false)
        {
            return Redirect::back()->with('warning','E-mail findes ikke')->with_input('');
        }
        else
        {

        }



        $listId = config('mail.MAILCHIMP_LIST_ID');

        $mailchimp = new \Mailchimp(config('mail.MAILCHIMP_APIKEY'));

        $campaign = $mailchimp->campaigns->create('regular', [
            'list_id' => $listId,
            'subject' => 'Example Mail',
            'from_email' => 'tgh@wayio.dk',
            'from_name' => 'Tahir',
            'to_name' => 'Tahir Subscribers'

        ], [
            'html' => $request->input('content'),
            'text' => strip_tags($request->input('content'))
        ]);

        //Send campaign
        $mailchimp->campaigns->send($campaign['id']);

        dd('Campaign send successfully.');
    }

    public function sendTemplate_DELETE_THIS(Request $request) {

        require_once '../../../vendor/mailchimp/transactional/vendor/autoload.php';

        $mailchimp = new MailchimpTransactional\ApiClient();
        $mailchimp->setApiKey('YUiLCB_SRI9YZloms2YAbw');

        $response = $mailchimp->messages->sendTemplate([
            "template_name" => "Glemt_kode",
            "template_content" => [[]],
            "message" => [],
        ]);
        print_r($response);


    }

    public function resetPasswordEmail_DELETE_THIS(Request $request){

        $message = array(
            'subject' => "New reset password email",
            'from_email' => 'no-reply@clebiz.dk',
            'to' => array(array('email' => 'tgh@wayio.dk', 'name' => 'Tahir Ghaffar')),
            "merge_language" => "handlebars",
            'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
            'merge_vars' => array(array(
                'rcpt' => 'tgh@wayio.dk',
                'vars' =>
                    array(
                        array(
                            'name' => 'bruger_navn',
                            'content' => 'tgh@wayio.dk'),
                        array(
                            'name' => 'ny_adgangskode',
                            'content' => 'THIS_IS_NEW_PASS_3092897'),
                    )
            )
            )
        );
        $template_content = array();
        $mailchimp = new MyMailChimp();

        $mailchimp->sendTemplate("Glemt_kode",$template_content,$message);

    }

    public function expiredSubscriptionAlert()
    {
        $today = date('d, M - Y | H:i:s');
        $todate = date('Y-m-d H:i:s', strtotime("-8 hours"));
        $subscription = DB::table('users_subscription')
            ->join('users', 'users.id', '=', 'users_subscription.usubs_user_id')
            ->join('companies', 'companies.id', '=', 'users_subscription.usubs_company_id')
            ->where('users_subscription.usubs_end_date', '<=', $todate)
            //->where('users_subscription.usubs_active', '=', 1)
            ->where('companies.member_ship', '=', 'pro')
            ->get(array('users_subscription.id',
                'users_subscription.usubs_user_email',
                'users_subscription.usubs_user_id',
                'users_subscription.usubs_company_id',
                'companies.c_name',
                'users.username',
                'users_subscription.usubs_start_date',
                'users_subscription.usubs_end_date',
                'companies.member_ship'));
        foreach($subscription as $record)
        {
            $meta = DB::table('users_metadata')
                ->where('user_id','=',$record->usubs_user_id)
                ->first();
            $frmfname = $meta->first_name;
            $frmlname = $meta->last_name;
            $frmEmail = $record->usubs_user_email;
            $subject = 'Abonnementet er udløbet';
            $expiry_date = date('d/m-Y H:i:s', strtotime($record->usubs_end_date));
            $one_more_subscription_text = 'Din abonnementspakke er udløbet, så konverter din premium-pakke til gratis.';
            $license = 'Gratis';
            $activation_link = "http://app.clebiz.dk/login";
            $sender_email = 'no-reply@clebiz.dk';
            $contact_persons = $frmfname . ' ' . $frmlname;
            $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5");
            $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
            $to_find = $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);
            $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
            $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
            $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);
            $one_more_subscription_text_ = str_replace($to_find, $to_replace_with, $one_more_subscription_text);
            $rand_str = $this->generateRandomString(12);
            $subject_ = str_replace($to_find, $to_replace_with, $subject);

            $message = array(
                'subject' => $subject_,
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
                                'content' => $one_more_subscription_text_),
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
            $response = $mailchimp->sendTemplate("Clebiz_3_Months_Unsubscribed", $template_content, $message);

            // DB::table('users_subscription')
            //         ->where( 'id', 	 "=", $record->id)
            //         ->update( array(
            //                         'usubs_active' => 0,
            //                         ));

            DB::table('companies')
                ->where( 'id', 	 "=", $record->usubs_company_id)
                ->update( array(
                    'member_ship' => 'basis',
                ));
            echo $record->usubs_user_id .' === '.$frmEmail.'<br>';
        }

        echo 'Done';
    }

    public function expiredTenBasisiAlert()
    {
        $today = date('d, M - Y | H:i:s');
        // $todate = date('Y-m-d H:i:s', strtotime("+1 year"));
        $todate = date('Y-m-d H:i:s');
        // $todate = '2024-09-06 15:24:24';
        // When qota greater than 0
        $subscription = DB::table('users_subscription')
            ->join('users', 'users.id', '=', 'users_subscription.usubs_user_id')
            ->join('companies', 'companies.id', '=', 'users_subscription.usubs_company_id')
            // ->where('users_subscription.id', '=', 3)
            ->where('users_subscription.usubs_end_date', '<=', $todate)
            //->where('users_subscription.usubs_active', '=', 1)
            ->where('companies.member_ship', '=', 'basis')
            ->where('users_subscription.usubs_mode_type', '=', 'dual_payment')
            ->where('users_subscription.usubs_end_status', '=', '0')
            ->get(array('users_subscription.id',
                'users_subscription.usubs_user_email',
                'users_subscription.usubs_user_id',
                'users_subscription.usubs_company_id',
                'companies.c_name',
                'users.username',
                'users_subscription.usubs_start_date',
                'users_subscription.usubs_end_date',
                'companies.member_ship'));
        foreach($subscription as $record)
        {

            $meta = DB::table('users_metadata')
                ->where('user_id','=',$record->usubs_user_id)
                ->first();
            $frmfname = $meta->first_name;
            $frmlname = $meta->last_name;
            $frmEmail = $record->usubs_user_email;
            $subject = '10xoffers-kvoten er udløbet';
            $expiry_date = date('d/m-Y H:i:s', strtotime($record->usubs_end_date));
            $one_more_subscription_text = 'I løbet af et år brugte du ikke 10x tilbudskvoten. Så vi har udløbet din 10x tilbudskvote.';
            $license = 'Gratis';
            $activation_link = "http://app.clebiz.dk/login";
            $sender_email = 'no-reply@clebiz.dk';
            $contact_persons = $frmfname . ' ' . $frmlname;
            $find = array("\u00e6", "\u00c6", "\u00f8", "\u00d8", "\u00e5", "\u00c5");
            $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
            $to_find = $erstat = array("æ", "Æ", "ø", "Ø", "å", "Å");
            $contact_persons_ = str_replace($to_find, $to_replace_with, $contact_persons);
            $frmEmail_ = str_replace($to_find, $to_replace_with, $frmEmail);
            $frmfname_ = str_replace($to_find, $to_replace_with, $frmfname);
            $frmlname_ = str_replace($to_find, $to_replace_with, $frmlname);
            $one_more_subscription_text_ = str_replace($to_find, $to_replace_with, $one_more_subscription_text);
            $subject_ = str_replace($to_find, $to_replace_with, $subject);

            $rand_str = $this->generateRandomString(12);

            $message = array(
                'subject' => $subject_,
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
                                'content' => $one_more_subscription_text_),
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
            $response = $mailchimp->sendTemplate("Clebiz_3_Months_Unsubscribed", $template_content, $message);

            DB::table('users_subscription')
                ->where( 'id', 	 "=", $record->id)
                ->update( array(
                    'usubs_kunde_create' => 0,
                    'usubs_kunde_total_create' => 0,
                    'usubs_tilbud_create' => 0,
                    'usubs_tilbud_total_create' => 0,
                    'usubs_dokument_create' => 0,
                    'usubs_dokument_total_create' => 0,
                    'usubs_skabelon_create' => 0,
                    'usubs_skabelon_total_create' => 0,
                    'usubs_end_status' => '1'
                ));
                // echo "Record expired";
        }

        // echo $todate.'<br>';
        echo 'Done';
    }

}
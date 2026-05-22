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
// use Input;


use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use App\Mailchimpcustom\MyMailChimp;
use Illuminate\Support\Facades\Validator;

class ProfilController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */


    public function __construct()
    {
        $this->middleware('auth',['except' => ['cloginForm','getRegister','getRegisterFormToken','postRegister','getIfAlreadyEmail']]);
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

            $mainheading = 'Profil';
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                ->join('users_companies','users_companies.company_id','=','companies.id')
                ->where('users_companies.user_id','=',Auth::user()->id)
                ->first(array('companies.*'));
            $fetchUser =DB::table('users_metadata')->where('user_id','=',Auth::user()->id)->first();

            $first_name =   '';
            $last_name  =   '';

            if($fetchUser->first_name!=''){
                $first_name =$fetchUser->first_name;
            }

            if($fetchUser->last_name!=''){
                $last_name =$fetchUser->last_name;
            }

            // $count_subscription =DB::table('users_subscription')
            //                         ->where('usubs_company_id','=',$fetchCompany->id)
            //                         ->count();
            $count_subscription = 0;
            $has_admin = $this->has_access('is_admin');
            $menu = 'home';
            return view('/profil/profil', [
                'mainheading' => $mainheading,
                'fetchCompany' => $fetchCompany,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'count_subscription' => $count_subscription,
                'has_admin' => $has_admin,
                'menu' => $menu
            ]);
        }
    }

    public function editEmail(Request $request)
    {
        $input = array();
        $input = $request->post();

        // $fetchCompany = array();
        $fetchCompany =DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=',Auth::user()->id)
            ->first(array('companies.*'));

        $user =DB::table('users')
            ->where('email', '=', $input['email'])
            ->where('id', '!=', Auth::user()->id)
            ->first();


        if(!empty($user))
        {
            return Redirect::to('profil')->with('warning','E-mail allerede findes');
        }

        $usubs_data = [];
        $usubs_data = DB::table('users_subscription')
            ->join('users_payments', 'users_payments.upay_subs_id', '=', 'users_subscription.id')
            ->where("users_subscription.usubs_user_id", '=', Auth::user()->id)
            ->where("users_subscription.usubs_company_id", "=", $fetchCompany->id)
            ->orderBy('users_subscription.id', 'desc')
            ->first(array('usubs_customer'));
        if(!empty($usubs_data))
        {
            $stripe = new \Stripe\StripeClient(Config::get('stripe.stripe_skey'));
            try
            {
                $stripe->customers->update(
                    $usubs_data->usubs_customer,
                    ['email' => $input['email']]
                );
                $re = 1;
            }
            catch (Exception $e)
            {
                $re = 0;
            }
        }
        else
        {
            $re = 1;
        }
        if($re == 1)
        {
            DB::table('users')->where('id','=',Auth::user()->id)->update(array('email'=>$input['email']));
            return Redirect::to('profil')->with('message','Din E-mail er ændret.');
        }
        else
        {
            return Redirect::to('profil')->with('warning','Din e-mail er ikke ændret.');
        }
    }

    public function editPassword(Request $request)
    {
        //die('Password');
        $input = array();
        $input = $request->post();
        if($input["password"] == $input["confirm_password"] && strlen($input["password"]) >= 6)
        {
            DB::table('users')->where('id','=',Auth::user()->id)->update(array('password'=>Hash::make($input['password'])));
            return Redirect::to('profil')->with('message','Dit kodeord er ændret.');
        }
        else
        {
            return Redirect::to('profil')->with('message','Din kode kunne ikke ændres, det kan være for kort (minimum 6) eller du ikke har tastet 2 ens kodeord.');
        }
    }

    public function editMetaData(Request $request)
    {
        // die('Meta Data');
        $input = array();
        $input = $request->post();

        $data=DB::table('users_metadata')->where('user_id','=',Auth::user()->id)->first();
        if(!empty($data))
        {
            DB::table('users_metadata')->where('user_id','=',Auth::user()->id)->update(
                array(
                    'first_name' => $input['fornavn'],
                    'last_name'=>$input['efternavn']
                ));
        }
        else
        {
            DB::table('users_metadata')->insert(array(
                'user_id'	    =>	Auth::user()->id,
                'first_name'	=>	$input['fornavn'],
                'last_name'		=>	$input['efternavn']
            ));
        }
        return Redirect::to('profil')->with('message','Du Har ændret Dit Navn Med Succes');
    }

    public function cloginForm(Request $request) {
        // This function is not being used anywhere.
        $input = array();
        $input = $request->post();
        echo '<pre>';
        print_r($input);
        // Store a string into the variable which
        // need to be Encrypted
        $email_string = $input['email'];
        $password_string = $input['password'];

        // Display the original string
        echo "Email String: " . $email_string . "\n" . "Password String: " . $password_string . "\n";

        // Store cipher method
        $ciphering = "BF-CBC";

        // Use OpenSSl encryption method
        $iv_length = openssl_cipher_iv_length($ciphering);
        $options = 0;

        // Use random_bytes() function which gives
        // randomly 16 digit values
        $encryption_iv = random_bytes($iv_length);

        // Alternatively, we can use any 16 digit
        // characters or numeric for iv
        $encryption_key = openssl_digest(php_uname(), 'MD5', TRUE);

        // Encryption of string process starts
        $email_encryption = openssl_encrypt($email_string, $ciphering, $encryption_key, $options, $encryption_iv);
        $password_encryption = openssl_encrypt($password_string, $ciphering, $encryption_key, $options, $encryption_iv);

        // Display the encrypted string
        echo "Encrypted Email String: " . $email_encryption . "\nEncrypted Password String: " . $password_encryption . "\n";

        // Decryption of string process starts
        // Used random_bytes() which gives randomly
        // 16 digit values
        $decryption_iv = random_bytes($iv_length);

        // Store the decryption key
        $decryption_key = openssl_digest(php_uname(), 'MD5', TRUE);

        // Descrypt the string
        $email_decryption = openssl_decrypt ($email_encryption, $ciphering,
            $decryption_key, $options, $encryption_iv);
        $password_decryption = openssl_decrypt ($password_encryption, $ciphering,
            $decryption_key, $options, $encryption_iv);


        // Display the decrypted string
        echo "Decrypted Email String: " . $email_decryption . "\n Decrypted Password String: " . $password_decryption;
        return view('/profil/clogin', [
            'email' => $input['email'],
            'password' => $input['password']
        ]);

        exit('dd');
    }

    public function getRegister(){

        return view("profil.register");
    }

    public function getRegisterFormToken(){
        sleep(5);
        $rand = md5("TGHTAHIR123".rand(11111111,99999999));
        DB::table('users_registertoken')->insertgetid(
            array('auth_token' => $rand)
        );
        $auth_token = DB::table('users_registertoken')->where('auth_token','=',$rand)->get(array('auth_token'));
        if(count($auth_token) > 0){
            echo $auth_token[0]->auth_token;
        } else {
            echo "WRONG".$rand;
        }
    }

    public function postRegister(Request $request){

        if($request->post('FROM_CLEBIZ_FORM') == 'I_am_from_clebiz_form_properly_now'){

            sleep(5);
            $rand = $request->post('auth_token');
            $auth_token_count = DB::table('users_registertoken')->where('auth_token','=',$rand)->count();
            if($auth_token_count > 0){
                DB::table('users_registertoken')->where('auth_token','=',$rand)->delete();

                $frmfname = strip_tags($request->post('frmfname'));
                $frmlname = strip_tags($request->post('frmlname'));
                $frmEmail = strip_tags($request->post('frmEmail'));
                $frmEmail2 = strip_tags($request->post('frmEmail2'));
                if($frmEmail == $frmEmail2)
                {
                    $created_date = date('Y-m-d H:m:s');
                    $ip_address = $_SERVER['REMOTE_ADDR'];
                    $rand_str = $this->generateRandomString(12);
                    $password = Hash::make($rand_str);
                    $username = $frmfname.' '.$frmlname;
                    $already_email_db = DB::table('users')
                        ->where('email','=',$frmEmail)
                        ->first(array('id','email'));
                    if( isset($already_email_db->email) && $already_email_db->email != '' )
                    {
                        return redirect('/login')->with(['warning'=>'Emailen eksisterer allerede. kan ikke komme videre.']);
                        exit('Emailen eksisterer allerede. kan ikke komme videre'); exit;
                    }
                    else
                    {

                        DB::beginTransaction();
                        try{
                            $data = array(
                                'name' => $username,
                                'username' => $username,
                                'email' => $frmEmail,
                                'password' => $password,
                                'password_reset_hash' => '',
                                'temp_password' => '',
                                'remember_me' => '',
                                'remember_token' => '',
                                'activation_hash' => '',
                                'ip_address' => '',
                                'status' => '1',
                                'activated' => '1',
                                'permissions' => $username,
                                'last_login' => $created_date,
                                'created_at' => $created_date,
                                'updated_at' => $created_date,
                                'melodi' => '',
                                'youtubelink' => '',
                                'type_sang' => '',
                                'type_fest' => '',
                                'kategorier' => '',
                                'istermaccepted' => 1,
                                'default' => 1,
                            );
                            $user_id = DB::table('users')->insertgetid($data);

                            DB::table('users_metadata')->insert([
                                'user_id' => $user_id,
                                'first_name' => $frmfname,
                                'last_name' => $frmlname
                            ]);

                            // $date_blling = date('Y-m-d', strtotime($created_date . ' + 14 days'));
                            $setting_payment = json_encode(array("fakturering" => '', "prove" => ""));
                            // $pakke_member_ship = "pro";
                            $pakke_member_ship = "basis";

                            $company_id = DB::table('companies')->insertgetid([
                                'c_name' => '',
                                'c_email' => $frmEmail,
                                'c_cvr' => '',
                                'c_adress' => '',
                                'c_zip' => '',
                                'c_city' => '',
                                'c_phone' => '',
                                'c_modul_translate' => 0,
                                'tilbud_number' => 0,
                                'setting_offers' => '',
                                'setting_lokaletypes' => '',
                                'expairy_date' => NULL,
                                'setting_payment' => $setting_payment,
                                'member_ship' => $pakke_member_ship
                            ]);


                            DB::table('users_companies')->insert([
                                'user_id' => $user_id,
                                'company_id' => $company_id
                            ]);
                            DB::commit();
                        } catch (\Exception $e) {
                            DB::rollback();
                            return redirect('/login')->with(['warning'=>$e->getMessage(), 'warning2'=>'Noget problem i det. Prøv venligst igen.']);
                            // something went wrong
                        }


                        $activation_link = "http://app.clebiz.dk/login?stage=newuser";
                        $license = 'Gratis';
                        if ($license == 'premium') {
                            //$license='pro';   // commented by TGH on 14OCT19
                            $license = 'Gratis';
                        }

                        $trial = false;
                        if ($license == '') {
                            $trial = true;
                            //$license='14 dages';   // commented by TGH on 14OCT19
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
                        if ($trial == true)
                        {
                            $license = 'Gratis';
                        }

                        $support_name = 'Clebiz';
                        $sender_email = 'no-reply@clebiz.dk';
                        $admain_email = 'support@clecoconsult.dk';
                        $admain_email2 = 'fuh@clecoconsult.dk';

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
                                'content' => $rand_str),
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
                        // echo '<pre>Response 1' . "\n";
                        // print_r($response);

                        $adminSubject = 'Ny ' . strtolower($license) . ' bruger registreret';

                        $admin_message = array(
                            'subject' => $adminSubject,
                            'from_email' => $sender_email,
                            'to' => array(
                                array('email' => $admain_email, 'name' => $support_name),
                                array('email' => $admain_email2, 'name' => $support_name)
                            ),
                            "merge_language" => "handlebars",
                            'headers' => array('Content-Type' => 'text/html;charset=UTF-8'),
                            'merge_vars' => array(array(
                                'rcpt' => $admain_email,
                                'vars' =>
                                    array(
                                        array(
                                            'name' => 'EMAIL',
                                            'content' => $frmEmail),
                                        array(
                                            'name' => 'admin_template',
                                            'content' => true),
                                        array(
                                            'name' => 'contact_person',
                                            'content' => $contact_persons_),
                                        array(
                                            'name' => 'username',
                                            'content' => $contact_persons_),
                                        array(
                                            'name' => 'active',
                                            'content' => "$activation_link"),
                                        array(
                                            'name' => 'formemail',
                                            'content' => $frmEmail),
                                        array(
                                            'name' => 'package_type',
                                            'content' => $license),
                                    )),
                                array(
                                    'rcpt' => $admain_email2,
                                    'vars' =>
                                        array(
                                            array(
                                                'name' => 'EMAIL',
                                                'content' => $frmEmail),
                                            array(
                                                'name' => 'admin_template',
                                                'content' => true),
                                            array(
                                                'name' => 'contact_person',
                                                'content' => $contact_persons_),
                                            array(
                                                'name' => 'username',
                                                'content' => $contact_persons_),
                                            array(
                                                'name' => 'active',
                                                'content' => "$activation_link"),
                                            array(
                                                'name' => 'formemail',
                                                'content' => $frmEmail),
                                            array(
                                                'name' => 'package_type',
                                                'content' => $license),
                                        ))
                            ));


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
                        $response = $mailchimp->sendTemplate("clebiz_subscribtion_admin", $template_content, $admin_message);
                        // echo '<pre>Response 2' . "\n";
                        // print_r($response);
                        //exit();

                    }
                    //$response = $mandrill->messages->sendTemplate("clebiz_subscribtion_admin",$template_content, $admin_smessage);

                }
                //exit();

                //return redirect('/login')->with(['message'=>'Vi har sendt dig en e-mail med din adgangskode. Tjek venligst din e-mail og log ind nedenfor.']);
            } else {
                //abort(response('Unauthorized', 401));
                abort(response('', 401));
            }
        } else {
            abort(500, 'Server Error2.');
        }

    }

//	public function postRegisterNewUser(Request $request){
//
//        $frmfname = strip_tags($request->post('frmfname'));
//        $frmlname = strip_tags($request->post('frmlname'));
//        $frmEmail = strip_tags($request->post('frmEmail'));
//        $frmEmail2 = strip_tags($request->post('frmEmail2'));
//		abort(403, 'Unauthorized action.');
//		echo "<pre>";
//		print_r($_POST);
//		print_r($request);
//
//
//		exit('ffff');
//
//    }

    public function getIfAlreadyEmail(Request $request){
        $email = trim($request->input('email'));
        if(isset($email)) {

            if (strlen($email) < 200) {
                $email = filter_var($email, FILTER_SANITIZE_EMAIL);
                $email = trim($email);
                $email = stripslashes($email);
                $email = htmlspecialchars($email);
                // $email = mysql_real_escape_string($email);
                // $email = DB::getPdo()->real_escape_string($email);
                // $email = real_escape_string($email);
                // $email = DB::connection()->getMysql()->real_escape_string($email);
                // die();
                $retArr = array();

                // if (mysql_errno()) {
                //     $retArr['error'] = 'Connection error.';
                //     echo json_encode($retArr);
                // } else {

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                    $retArr['error'] = 'Invalid email.';
                    echo json_encode($retArr);

                } else {

                    // $q = "SELECT email FROM users WHERE email = '$email' ";
                    $result2 = DB::table('users')->where('email','=',$email)->get(array('email'));
                    if (count($result2) > 0) {
                        //$retArr['error'] = "Email findes allerede";
                        echo 'false';

                    } else {
                        //$retArr['success'] = "Success";
                        //$retArr = false;
                        //echo json_encode($retArr);
                        echo 'true';
                    }

                }

                // }

            }

        }
    }

	public function fakecompaniesrecord(Request $request){

		$fetchableColumns = ['id','member_ship','c_name','c_email','c_cvr','c_adress','c_zip','c_city','c_phone','setting_payment','expairy_date'];
		$fakecompanies = DB::table('companies')->where('c_cvr','=','')->orderBy('id', 'desc')->get($fetchableColumns);
		//$fakecompanies = DB::table('users_companies')->whereRaw('company_id IN (SELECT id FROM companies WHERE c_cvr="")')->get(['user_id','company_id']);

		//echo '<pre>';
		//print_r($res);

		$fetchCompany = $this->fetchCompany();
		$mainheading = 'Fakecompanies';

		return view('/profil/fakecompanies', [
            'fakecompanies' => $fakecompanies,
            'fetchCompany' => $fetchCompany,
            'mainheading' => $mainheading,
        ]);


		// echo '<table border="1" style="border-collapse:collapse;">';
		// echo '<tr>';
		// echo '<td>user_id</td>';
		// echo '<td>company_id</td>';
		// echo '</tr>';
		// foreach($fakecompanies as $fakecompany){
			// echo '<tr>';
			// echo '<td>'.$fakecompany->user_id.'</td>';
			// echo '<td>'.$fakecompany->company_id.'</td>';

			// echo '</tr>';
		// }
		// echo '</table>';
    }

	public function delfakecompany($id, Request $request){
		if(Auth::user()->id == '545'){
			// echo '<pre>';
			// print_r($request->input());
			// echo $id;
			$fakecompany = DB::table('companies')->where('id','=',$id)->first();
			$fakeusers = DB::table('users_companies')->where('company_id','=',$id)->get(array('user_id'));

			// print_r($fakeusers);
			DB::table('companies_deleted')->insert(
				array(
					'company_id' => $fakecompany->id,
					'member_ship' => $fakecompany->member_ship,
					'c_name' => $fakecompany->c_name,
					'c_email' => $fakecompany->c_email,
					'c_cvr' => $fakecompany->c_cvr,
					'c_adress' => $fakecompany->c_adress,
					'c_zip' => $fakecompany->c_zip,
					'c_city' => $fakecompany->c_city,
					'c_phone' => $fakecompany->c_phone,
					'c_modul_translate' => $fakecompany->c_modul_translate,
					'c_modul_translation_offer' => $fakecompany->c_modul_translation_offer,
					'c_modul_new_feature' => $fakecompany->c_modul_new_feature,
					'c_modul_basisydelse' => $fakecompany->c_modul_basisydelse,
					'c_modul_forcefully_pro' => $fakecompany->c_modul_forcefully_pro,
					'tilbud_number' => $fakecompany->tilbud_number,
					'setting_payment' => $fakecompany->setting_payment,
					'setting_offers' => $fakecompany->setting_offers,
					'setting_lokaletypes' => $fakecompany->setting_lokaletypes,
					'setting_lokaletypes_programcode' => $fakecompany->setting_lokaletypes_programcode,
					'expairy_date' => $fakecompany->expairy_date
				)
			);
			foreach($fakeusers as $userinfo){
				// print_r($userinfo);
				$fakeuser = DB::table('users')->where('id','=',$userinfo->user_id)->first();
				$fakeuser_count = DB::table('users')->where('id','=',$userinfo->user_id)->count();

				if($fakeuser_count > 0){
					DB::table('users_deleted')->insert(
						array(
							'company_id' => $fakecompany->id,
							'user_id' => $fakeuser->id,
							'name' => $fakeuser->name,
							'username' => $fakeuser->username,
							'email' => $fakeuser->email,
							'password' => $fakeuser->password,
							'password_reset_hash' => $fakeuser->password_reset_hash,
							'temp_password' => $fakeuser->temp_password,
							'remember_me' => $fakeuser->remember_me,
							'remember_token' => $fakeuser->remember_token,
							'activation_hash' => $fakeuser->activation_hash,
							'ip_address' => $fakeuser->ip_address,
							'status' => $fakeuser->status,
							'activated' => $fakeuser->activated,
							'permissions' => $fakeuser->permissions,
							'last_login' => $fakeuser->last_login,
							'created_at' => $fakeuser->created_at,
							'updated_at' => $fakeuser->updated_at,
							'melodi' => $fakeuser->melodi,
							'youtubelink' => $fakeuser->youtubelink,
							'type_sang' => $fakeuser->type_sang,
							'type_fest' => $fakeuser->type_fest,
							'kategorier' => $fakeuser->kategorier,
							'istermaccepted' => $fakeuser->istermaccepted,
							'default' => $fakeuser->default
						)
					);
				}
			}

			$verify_fakecompany = DB::table('companies_deleted')->where('company_id','=',$id)->first();
			$verify_fakeusers = DB::table('users_deleted')->where('company_id','=',$id)->get(array('user_id'));


			echo "delete this company";
		}
	}


}
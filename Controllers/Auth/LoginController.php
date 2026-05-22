<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Lang;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm(Request $request) {

        if(!Request()->secure()){
            return redirect()->secure(Request()->path());
            exit('Redirecting...');
        }
        $stage = !empty($request->input('stage'))?$request->input('stage'):'';

        /*if(!session()->has('url.intended')) {

            $prev = secure_url('/')->previous();
            $url_one = 'your url';
            $url_two = 'your second url';

            if ($prev == $url_one OR $prev == $url_two) {
                session(['url.intended' => 'dashboard']);
            } else {
                session(['url.intended' => secure_url('/')->previous()]);
            }
        }*/

        return view('auth.login', [
                                    'stage' => $stage
                                ]);
    }

    public function get_client_ip() {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
           $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }

    protected function authenticated() {
        $ip_address = $this->get_client_ip();
        // echo 'Authenticated';
        $userId = Auth::user()->id;
        $todate = date('Y-m-d H:i:s');
        $company = array();
        $company = DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=', $userId)
            ->first(array('companies.id'));

        DB::table('users')
                ->where('id','=',$userId)
                ->update(array(
                                'last_login' => $todate,
                                'ip_address' => $ip_address
                        ));
        DB::table('log_detail')
                ->insert(array(
                                'user_id' => $userId,
                                'company_id' => $company->id,
                                'ip_address' => $ip_address,
                                'log_date' => $todate,
                                'status' => 'success',
                                'log_email' => !empty(request()->post('email'))?request()->post('email'):'',   
                        ));

        //echo 'Authenticated';
        //$user = Auth::user();

        //echo '<pre>';
        //print_r($user);
        //print_r($this->redirectTo);
        return redirect('/home');
//        exit('ddddddddddddd');
//        if(auth()->user()->hasRole('admin'))
//        {
//            return redirect('/admin/dashboard');
//        }
//
//        return redirect('/user/dashboard');
    }

    protected function sendFailedLoginResponse(Request $request) 
    { 
        $userEmail = !empty($request->post('email'))?$request->post('email'):'';
        $user = DB::table('users')
            ->join('users_companies','users_companies.user_id','=','users.id')
            ->where('users.email','=', $userEmail);
        if($user->count() > 0)
        {
            $user_detail = $user->first(array('users.id', 'users_companies.company_id'));
            $userId = $user_detail->id;
            $companyId = $user_detail->company_id;
        }
        else
        {
            $userId = 0;
            $companyId = 0;
        }
        $ip_address = $this->get_client_ip();
        $todate = date('Y-m-d H:i:s');
        DB::table('log_detail')
            ->insert(array(
                            'user_id' => $userId,
                            'company_id' => $companyId,
                            'ip_address' => $ip_address,
                            'log_date' => $todate,
                            'status' => 'fail',
                            'log_email' => $userEmail   
                    ));
        return redirect('/login')
                    ->withInput($request->only($this->username(), 'remember'))
                    ->withErrors([ $this->username() => Lang::get('auth.failed'), ]); 
    }

}

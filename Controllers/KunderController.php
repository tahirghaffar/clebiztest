<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Spatie\SimpleExcel\SimpleExcelReader;


use Config;
use Redirect;
use Session;
use File;

class KunderController extends Controller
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
            $subs_paid = $kunde_paid = 0;
            // Must be send these info
            $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;
            $mainheading = 'Kunder';
            $fetchCompany = array();
            $kunder = array();
            $fetchCompany = $this->fetchCompany();
            $has_admin = $this->has_access('is_admin');
            $menu = 'kunder';
            // Must be send these info
            if($this->has_access('is_admin'))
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
                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //	CHECKING BY TABLE COUNT
                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $kunder_start_count = DB::table('kunder')->where('company_id', '=', $fetchCompany->id)->count();
                    if($kunder_start_count < Config::get('stripe.company_startup_kunde_limit'))
                    {
                        $kunde_paid = $kunder_start_count;
                    }
                    else
                    {
                        $basis = $this->verifyKunderSubscription($fetchCompany->id, 'basis', 'kunder');
                        if(!empty($basis))
                        {
                            foreach ($basis as $key => $info) 
                            {
                                if(isset($info->usubs_kunde_create))
                                {
                                    $kunde_paid += $info->usubs_kunde_create;
                                }
                            }
                        }
                    }
                }

            }
             
            $kunder = DB::table('kunder')->where('company_id','=',$fetchCompany->id)->where('deaktiveret','=',0);
            if (auth()->user()->role === 'salg') {
                $kunder->where(function ($query) {
                    $query->where([
                        'kunder_user_role' => 'salg',
                        'user_idFk' => auth()->user()->id
                    ])
                    ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                });
            }
            $kunder = $kunder->get();    
            return view('/kunder/kunder', [
                                                'mainheading' => $mainheading, 
                                                'fetchCompany' => $fetchCompany,
                                                'kunder' => $kunder,
                                                'has_admin' => $has_admin,
                                                'menu' => $menu
                                            ]);
            
        }
    }
    public function getKundeRecords()
    { 
        $fetchCompany = $this->fetchCompany();
        $data = $records= array();
        $kunder = DB::table('kunder')
                    ->where('company_id','=',$fetchCompany->id)
                    ->where('deaktiveret','=',0);
        if (auth()->user()->role === 'salg') {
                $kunder->where('salg_assign_user_idFk', auth()->user()->id);
        }
        $kunder = $kunder->orderBy('navn','asc');
        $kunder = $kunder->get();
        foreach($kunder as $i=>$k)
        {
            // $records[$i][] = "<a href='".secure_url('/kunder/vis/'.$k->id)."'>".$k->navn."</a>";
            // .', '.(empty($k->poastnummer))?' ':$k->poastnummer.' '.$k->by
            $records[$i][] = (empty($k->navn))?' ':"<a href='".secure_url('/kunder/vis/'.$k->id)."'>".$k->navn."</a>";
            $records[$i][] = $k->adresse.', '.@$k->poastnummer.' '.$k->by;
            $records[$i][] = (empty($k->seneste_aktivitet))?' ':date("j/n - Y H:i:s",$k->seneste_aktivitet);
            // $records[$i][] = (empty($k->seneste_aktivitet))?' ':$k->seneste_aktivitet;
        }
        $data['data'] = $records;
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        return json_encode($data, JSON_HEX_QUOT | JSON_HEX_TAG);
        // die();
    }
    
    public function opret()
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
            $mainheading = 'Kunder';
            $company_info = $this->fetchCompany();
            $fetchCompany = $company_info;
            $has_admin = $this->has_access('is_admin');
            $menu = 'kunder';
            $verify_kunder = 0;

            if($this->has_access('is_admin'))
            {
                $verify_kunder = 1;
            }
            else
            {
                //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                if($company_info->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($company_info->id, 'pro');
                    
                    if(!empty($subs))
                        $verify_kunder = 1;
                }
                else
                {
                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //	CHECKING BY TABLE COUNT
                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $kunder_count = DB::table('kunder')
                                        ->where('company_id', '=', $company_info->id)
                                        ->count();
                    
                    if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                    {
                        $verify_kunder = 1;
                    }
                    else
                    {
                        
                        //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                        $verify = $this->verifyKunderSubscription($company_info->id, $company_info->member_ship, 'kunder');
                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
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
                return view('/kunder/kunderopret', ['mainheading' => $mainheading, 'has_admin' => $has_admin, 'menu'=>$menu, 'company_info'=>$company_info, 'fetchCompany'=>$company_info]);
            }
            //	IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
            return Redirect::to('kunder/subscribe?e=2')
                            ->with( 'company', $company_info )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
        }
    }

    public function vis($id)
    {
        if($this->isKunde($id) && isset($id))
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
                $mainheading = 'Kunder';
                $company_info = $this->fetchCompany();
                $fetchCompany = $company_info;
                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';
                
                if(!$this->has_access('is_admin'))
                {
                    if($company_info->member_ship == 'basis')
                    {
                        
                        $tilbud_kunde_exist = DB::table('tilbud')
                                                    ->where('company_id', '=', $company_info->id)
                                                    ->where('kundeid', '=', $id)
                                                    ->first(array('id'));
                                                    
                                                            
                        if($tilbud_kunde_exist)
                        {
                            if(is_dir(asset("/dokumenter/".md5($company_info->id)."/tilbud/".$tilbud_kunde_exist->id)))
                            {
                                return redirect()->back()->with('warning', __('cannot_edit_subscribe', array('subs_link' => secure_url('/subscribe'))));
                            }

                        }
                    }
                }

                $kunde = array();
                $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$company_info->id);
            if (auth()->user()->role === 'salg') {
                $kunde->where(function ($query) {
                    $query->where([
                        'kunder_user_role' => 'salg',
                        'user_idFk' => auth()->user()->id
                    ])
                    ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                });
            }
                $kunde = $kunde->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                $kontaktpersoner = DB::table('kunder_kontaktperson')->where('kunde_id','=',$kunde->id)->get();
                $tilbud = DB::table('tilbud')->where('kundeid','=',$kunde->id)->orderby('tilbudrettet','DESC')->get(array('id','titel','status','tilbudoprettet','tilbudrettet','offer_name',));
                if($company_info->member_ship == "pro")
                {
                    $paamindelser = DB::table('paamindelser')->where('kunde_id','=',$kunde->id)->orderby('tidspunkt','DESC')->get();
                    $noter = DB::table('kunder_noter')->where('kunde_id','=',$kunde->id)->orderby('tidspunkt','DESC')->get();
                }
                else
                {
                    $paamindelser = array();
                    $noter = array();
                }

                return view('/kunder/kundervis', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id, 
                                                    'fetchCompany' => $company_info, 
                                                    'kunde' => $kunde,
                                                    'kontaktpersoner' => $kontaktpersoner,
                                                    'tilbud' => $tilbud,
                                                    'paamindelser' => $paamindelser,
                                                    'noter' => $noter,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);

            } 
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function rediger($id)
    {
        if($this->isKunde($id) && isset($id))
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

                $mainheading = 'Kunder';
                $fetchCompany = array();
                //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
                $fetchCompany =$this->fetchCompany();
                // $glData = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                $glData = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id);
                if (auth()->user()->role === 'salg') {
                    $glData->where(function ($query) {
                        $query->where([
                            'kunder_user_role' => 'salg',
                            'user_idFk' => auth()->user()->id
                        ])
                        ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                    });
                }
                $glData = $glData->first();
                if(count((array)$glData) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                if (auth()->user()->role === 'employee') {
                    abort(403, 'Unauthorized access.');
                }
                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';
                return view('/kunder/kunderret', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id, 
                                                    'fetchCompany' => $fetchCompany, 
                                                    'glData' => $glData,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function kontaktopret($id)
    {
        if($this->isKunde($id) && isset($id))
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
                $mainheading = 'Kunder';
                $fetchCompany = array();
                $fetchCompany =DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.*'));
                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';

                // $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id);
                if (auth()->user()->role === 'salg') {
                    $kunde->where(function ($query) {
                        $query->where([
                            'kunder_user_role' => 'salg',
                            'user_idFk' => auth()->user()->id
                        ])
                        ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                    });
                }
                $kunde = $kunde->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                if (auth()->user()->role === 'employee') {
                    abort(403, 'Unauthorized access.');
                }
                return view('/kunder/kontaktopret', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'kunde' => $kunde,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function kontaktret($id, $uid)
    {
        if($this->isKunde($id) && isset($id) && isset($uid))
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

                $mainheading = 'Kunder';
                $fetchCompany = array();
                $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
                $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                $kunder_kontaktperson = DB::table('kunder_kontaktperson')->where('id','=',$uid)->where('kunde_id','=',$id)->first();
                if(count((array)$kunder_kontaktperson) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';
                return view('/kunder/kontaktret', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id,
                                                    'uid' => $uid, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'kunde' => $kunde,
                                                    'kunder_kontaktperson' => $kunder_kontaktperson,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function kontaktslet($id, $uid)
    {
        if($this->isKunde($id) && isset($uid) && isset($id))
        {
            if ($this->isActive() == true) 
            {
                echo $this->isActive();
            } 
            else 
            {
                $fetchCompany = array();
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id'));
                $kunde = DB::table('kunder')
                            ->where('id','=',$id)
                            ->where('company_id','=',$fetchCompany->id)
                            ->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                DB::table('kunder_kontaktperson')->where('id','=',$uid)->where('kunde_id','=',$id)->delete();
                return Redirect::to('kunder/vis/'.$id)->with('message','Kontakt slettet');
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function paamindelseopret($id)
    {
        if($this->isKunde($id) && isset($id))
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

                $mainheading = 'Kunder';
                $fetchCompany = array();
                //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.member_ship'));
                $fetchCompany =$this->fetchCompany();
                $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';
                return view('/kunder/paamindelseopret', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'kunde' => $kunde,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function paamindelseret($id, $uid)
    {
        if($this->isKunde($id) && isset($id) && isset($uid))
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

                $mainheading = 'Kunder';
                $fetchCompany = array();
                //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.member_ship'));
                $fetchCompany =$this->fetchCompany();
                $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                $paamindelse = DB::table('paamindelser')->where('id','=',$uid)->where('kunde_id','=',$id)->first();

                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';
                return view('/kunder/paamindelseret', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id,
                                                    'uid' => $uid, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'kunde' => $kunde,
                                                    'paamindelse' => $paamindelse,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function paamindelseslet($id, $uid)
    {
        if($this->isKunde($id) && isset($id) && isset($uid))
        {
            if ($this->isActive() == true) 
            {
                echo $this->isActive();
            } 
            else 
            {
                DB::table('paamindelser')->where('id','=',$uid)->where('kunde_id','=',$id)->delete();
                return Redirect::to('kunder/vis/'.$id)->with('message','Påmindelse slettet');
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function noteopret($id)
    {
        if($this->isKunde($id) && isset($id))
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

                $mainheading = 'Kunder';
                $fetchCompany = array();
                //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.member_ship'));
                $fetchCompany =$this->fetchCompany();
                $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';
                return view('/kunder/noteopret', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'kunde' => $kunde,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function noteret($id, $uid)
    {
        if($this->isKunde($id) && isset($id) && isset($uid))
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

                $mainheading = 'Kunder';
                $fetchCompany = array();
                //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.member_ship'));
                $fetchCompany =$this->fetchCompany();
                $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id);
                if (auth()->user()->role === 'salg') {
                    $kunde->where(function ($query) {
                        $query->where([
                            'kunder_user_role' => 'salg',
                            'user_idFk' => auth()->user()->id
                        ])
                        ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                    });
                }
                $kunde = $kunde->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                if (auth()->user()->role === 'employee') {
                    abort(403, 'Unauthorized access.');
                }
                $note = DB::table('kunder_noter')->where('id','=',$uid)->where('kunde_id','=',$id)->first();

                $has_admin = $this->has_access('is_admin');
                $menu = 'kunder';
                return view('/kunder/noteret', [
                                                    'mainheading' => $mainheading, 
                                                    'id' => $id,
                                                    'uid' => $uid, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'kunde' => $kunde,
                                                    'note' => $note,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu
                                                ]);
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function noteslet($id, $uid)
    {
        if($this->isKunde($id) && isset($id) && isset($uid))
        {
            if ($this->isActive() == true) 
            {
                echo $this->isActive();
            } 
            else 
            {
                $fetchCompany = array();
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id'));
                $kunde = DB::table('kunder')
                            ->where('id','=',$id)
                            ->where('company_id','=',$fetchCompany->id)
                            ->first();
                if(count((array)$kunde) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                DB::table('kunder_noter')->where('id','=',$uid)->where('kunde_id','=',$id)->delete();
                return Redirect::to('kunder/vis/'.$id)->with('message','Note slettet');
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function deaktiver($id)
    {
        if($this->isKunde($id) && isset($id))
        {
            if ($this->isActive() == true) 
            {
                echo $this->isActive();
            } 
            else 
            {
                DB::table('kunder')->where('id','=',$id)->update(array('deaktiveret'=>time()));    
                return Redirect::to('kunder')->with('message','Du har nu deaktiveret en kunde.');
            }
        }
        else
        {
            return Redirect::to('kunder');
        }
    }

    public function uploadKunde(Request $request)
    {
//        $company_info = DB::table('companies')
//                            ->join('users_companies','users_companies.company_id','=','companies.id')
//                            ->where('users_companies.user_id','=',Auth::user()->id)
//                            ->first(array('companies.id','companies.c_name','companies.member_ship'));
//
        $company_info = $this->fetchCompany();
        $fetchCompany = $company_info;

        $filename = $request->file('kefileupload')->getClientOriginalName();
        $name = explode(".",$filename);
        if(strtolower(in_array($name[count($name)-1],array('csv'))))
		{
            if(is_file(public_path('kunderexcel/'.md5($company_info->id).'/'.$filename)))
            {
                $filename = substr($filename,0,-(strlen($name[count($name)-1])+1)).'_'.substr(md5(time()),0,4).'.'.$name[count($name)-1];
            }
            if(!is_dir(public_path('kunderexcel/'.md5($company_info->id))))
			{
                mkdir(public_path('kunderexcel/'.md5($company_info->id)), 0777, true);
                
            }
            $request->file('kefileupload')->storeAs('kunderexcel/'.md5($company_info->id), $filename, 'logo');
            Session::put("tmpCsvFile", public_path('kunderexcel/'.md5($company_info->id).'/'.$filename));
        }
        else
        {
            return Redirect::to('kunder')->with('warning', 'Ikke en csv-fil');
        }
        return Redirect::to('kunder/uploadedkunde');        
    }
    public function importkunderData()
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $fetchCompany = $csv_headings = array();
//        $fetchCompany =DB::table('companies')
//                            ->join('users_companies','users_companies.company_id','=','companies.id')
//                            ->where('users_companies.user_id','=',Auth::user()->id)
//                            ->first(array('companies.id','companies.c_name','companies.member_ship'));
        $fetchCompany = $this->fetchCompany();
        $pathToCsv = Session::get('tmpCsvFile');
        // $csv_data = SimpleExcelReader::create($pathToCsv)
        //                         ->useDelimiter(';')
        //                         ->getRows();

        $data = $data_ar = array();
        $header = '';
        // echo "<pre>";
        // ->useDelimiter(';')
        $csv_data = SimpleExcelReader::create($pathToCsv)
                                        ->getRows();
        $headings = array(
                            "kundenavn"	=> "Kundenavn",
                            "cvr" 		=> "CVR",
                            "adresse" 	=> "Adresse",
                            "postnummer" => "Postnummer",
                            "by" 		=> "By",
                            "telefon"	=> "Telefon",
                            "mobil" 	=> "Mobil",
                            "email"		=> "Email"
                        );
        foreach($csv_data as $key => $data)
        {
                if(count($data) > 0)
                {
                    $description = "";
                    foreach ($data as $k=>$value) 
                    {
                        try 
                        {
                            if($key == 0)
                            {
                                $header = $k;
                            }
                            
                            $kunder_duplicate = DB::table('kunder')->where('company_id','=',$fetchCompany->id)
																	->where('navn', '=', $value)
                                                                    ->first();
                            // die("Stop");
                        } 
                        catch(\Exception $e)
                        {
                            // if(\File::exists(public_path('kunderexcel/'.md5($fetchCompany->id)))){
                            // echo public_path('kunderexcel/'.md5($fetchCompany->id));
                            // File::deleteDirectory(public_path('kunderexcel/'.md5($fetchCompany->id)));
                           
                            //   }else{
                            
                            //     dd('File does not exists.');
                            
                            //   }
                            // $url = secure_url('kunderexcel/'.md5($fetchCompany->id));
                            $this->deleteExcelDirFiles(public_path('kunderexcel/'.md5($fetchCompany->id)));
                            return Redirect::to('kunder')->with('warning', 'Fil ikke læsbar / ikke UTF-8-format');

                        }
                    }
                    $data_ar[$key] = $data;
                }
            // }
        }
        if(!empty($header))
        {
            // $csv_headings = explode(',', $header);
            $csv_headings = explode(';', $header);
        }
        // print_r($data_ar);
        // echo "</pre>";
        // echo $header;
        // die();
        $mainheading = 'Kunder';
        $has_admin = $this->has_access('is_admin');
        $menu = 'kunder';
       return view('/kunder/csvmapping', [ 
                                        'mainheading' => $mainheading, 
                                        'fetchCompany' => $fetchCompany,
                                        'has_admin' => $has_admin,
                                        'menu' => $menu,
                                        'csv_headings' => $csv_headings,
                                        'headings' => $headings
                                        ]);
    }
    public function importedKunde(Request $request)
    {
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

        $mainheading = 'Kunder';
        $fetchCompany = array();

        //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.member_ship'));
        $fetchCompany = $this->fetchCompany();
        $has_admin = $this->has_access('is_admin');
        $menu = 'kunder';
        $input_values = $fields = $csv_headings = array();
        $input_values = $request->post();
        $fields = @$input_values['fields'];
        $csv_headings = @$input_values['csv_headings'];
        Session::put('fields', @$fields);
        Session::put('csv_headings', @$csv_headings);
        $data_ar = $this->csvDataHandler();
        $verify_count = 1;
        if(isset($data_ar['counter'])){
            $counter = $data_ar['counter'];
            unset($data_ar['counter']);
            if(count($data_ar) == $counter){
                $verify_count = 0;
            }
        }
        return view('/kunder/excelinformation', [ 
                                                    'mainheading' => $mainheading, 
                                                    'fetchCompany' => $fetchCompany,
                                                    'has_admin' => $has_admin,
                                                    'menu' => $menu,
                                                    'data' => $data_ar,
                                                    'verify_count' => $verify_count
                                                    ]);
    }

    private function csvDataHandler()
    {
//        $company_info = DB::table('companies')
//                            ->join('users_companies','users_companies.company_id','=','companies.id')
//                            ->where('users_companies.user_id','=',Auth::user()->id)
//                            ->first(array('companies.id','companies.c_name','companies.member_ship'));
        $fetchCompany = $this->fetchCompany();
        $company_info = $fetchCompany;

        $pathToCsv = Session::get('tmpCsvFile');
        $fields = Session::get('fields');
        $csv_headings = Session::get('csv_headings');
        $csv_data = SimpleExcelReader::create($pathToCsv)
                                ->useDelimiter(';')
                                ->getRows();
        $data = $data_ar = array();
        // echo "<pre>";
        
        // echo "</pre>";
        // die();
        // $csv_data = array_change_key_case($csv_data, CASE_LOWER);
        // echo "<pre>";
        foreach ($csv_data as $key => $data) 
        {
            // print_r($key);
            // die();
            $description = "";
            $data = array_change_key_case($data, CASE_LOWER);
            
            // die();
            foreach (@$fields as $index => $value) 
            {
                // echo $key.' === '.$value.' === '.$index.' ====== '.$data[$value]."<br>";
                // // print_r($data['Kundenavn']);
                if(!empty($value))
                {
                    $data_ar[@$key][@$value] = @$data[@$csv_headings[@$index]];
                }
                else
                {
                    $data_ar[@$key][] = "";
                }
            }
            //	IF NAME IS EMPTY
            if(isset($data_ar[$key]['kundenavn']) && empty($data_ar[$key]['kundenavn'])) {
                $data_ar[$key]['name_empty'] = 1;
                $description = $description . 'Navn påkrævet -';
            }
            else if(isset($data_ar[$key]['kundenavn']) && !empty($data_ar[$key]['kundenavn']))
            {
                try 
                {
                    $kunder_duplicate = DB::table('kunder')
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->where('navn', '=', $data_ar[$key]['kundenavn'])
                                            ->first();
                }
                catch(\Exception $e)
                {
                    return Redirect::to('kunder')->with('warning', 'Fil ikke læsbar / ikke UTF-8-format');
                }
                if(isset($data_ar[$key]['adresse']) && !empty($data_ar[$key]['adresse']))
                {
                    //	IF CUSTOMER WITH SAME NAME EXIST
                    if($kunder_duplicate)
                    {
                        try 
                        {
                            $adresse_duplicate = DB::table('kunder')
                                                    ->where('company_id','=',$company_info->id)
                                                    ->where('navn', '=', $data_ar[$key]['kundenavn'])
                                                    ->where('adresse', '=', $data_ar[$key]['adresse'])
                                                    ->first();
                        }
                        catch(\Exception $e)
                        {
                            return Redirect::to('kunder')->with('warning', 'Fil ikke læsbar / ikke UTF-8-format');
                        }
                        if($adresse_duplicate){
                            $data_ar[$key]['exist'] = 1;
                            $data_ar[$key]['adr_empty'] = 1;
                            $description = $description . ' ' . 'Kunde eksisterer allerede' . ' - ';
                        }
                    }
                }
            }
            //	IF ADRESSE IS EMPTY
            if(isset($data_ar[$key]['adresse']) && empty($data_ar[$key]['adresse']))
            {
                $data_ar[$key]['adr_empty'] = 1;
                $description = $description . ' Adresse kræves -';
            }
            //	IF POSTNUMBER EMPTY
            if(isset($data_ar[$key]['postnummer']))
            {
                if(empty($data_ar[$key]['postnummer']))
                {
                    $data_ar[$key]['post_empty'] = 1;
                    $description = $description . ' Postnummer påkrævet -';
                }
                else
                {
                    //	IF POSTNUMMER DOES NOT HAVE DIFGITS
                    if(!ctype_digit($data_ar[$key]['postnummer']))
                    {
                        $data_ar[$key]['post_empty'] = 1;
                        $description = $description . ' Postnummer Kun cifre kræves -';
                    }
                    //	IF POSTNUMMER EXCEED 4 DIGITS
                    if(strlen($data_ar[$key]['postnummer']) > 4 || strlen($data_ar[$key]['postnummer']) < 4)
                    {
                        $data_ar[$key]['post_empty'] = 1;
                        $description = $description . ' '. 'Postnummer Overskrid grænser (kun 4 cifre kræves)'.' -';
                    }
                }
            }
            //	IF CITY IS EMPTY
            if(isset($data_ar[$key]['by']) && empty($data_ar[$key]['by']))
            {
                $data_ar[$key]['city_empty'] = 1;
                $description = $description . ' By kræves -';
            }
            //	IF TELEPHONE IS NOT VALID
            if(isset($data_ar[$key]['telefon']) && !empty($data_ar[$key]['telefon']))
            {
                if(!ctype_digit($data_ar[$key]['telefon']))
                {
                    $data_ar[$key]['telefn_invalid'] = 1;
                    $description = $description . ' Telefon er ikke gyldig -';
                }
            }
            //	IF MOBILE IS NOT VALID
            if(isset($data_ar[$key]['mobiltelefon']) && !empty($data_ar[$key]['mobiltelefon']))
            {
                if(!ctype_digit($data_ar[$key]['mobiltelefon']))
                {
                    $data_ar[$key]['mobile_invalid'] = 1;
                    $description = $description . ' Mobil er ikke gyldig -';
                }
            }
            //	IF EMAIL IS VALID
            if(isset($data_ar[$key]['email']) && !empty($data_ar[$key]['email']))
            {
                if(!filter_var($data_ar[$key]['email'], FILTER_VALIDATE_EMAIL))
                {
                    $data_ar[$key]['email_invalid'] = 1;
                    $description = $description . ' '. 'E-mail skal være gyldig.'.' -';
                }
            }

            if(!in_array('postnummer', $fields))
            {
                $data_ar[$key]['post_empty'] = 1;
                $description = $description . ' Postnummer påkrævet -';
            }
            
            if(!in_array('adresse', $fields))
            {
                $data_ar[$key]['adr_empty'] = 1;
                $description = $description . ' Adresse kræves -';
            }
            
            if(!in_array('by', $fields))
            {
                $data_ar[$key]['city_empty'] = 1;
                $description = $description . ' By kræves -';
            }

            if(!in_array('kundenavn', $fields))
            {
                $data_ar[$key]['name_empty'] = 1;
                $description = $description . ' Navn påkrævet -';
            }

            $data_ar[$key]['description'] = $description;
        }
        // print_r($data_ar);
        // echo "</pre>";
        // die('<br /><br />Stop');
        $data_ar = $this->existingKundeCSV($data_ar);
        // print_r($data_ar);
        // echo "</pre>";
        // die();
        return $data_ar;
    }

    private function existingKundeCSV($data)
	{
        $data_org = $data;
        $counter = 0;
        foreach ($data_org as $key => $orig) {
			$description = "";
			if(isset($orig['kundenavn']) && !empty($data[$key]['kundenavn'])) {
				foreach ($data as $index => $value) {
					if($key !== $index){
						if($orig['kundenavn'] == $value['kundenavn']){
							if($orig['adresse'] == $value['adresse']){
								$data_org[$key]['csv_exist'] = 1;
								$description = $description . ' Samme kunde findes i csv - ';
							}
						}
					}
				}
			}

			if(!empty($description)){
				$data_org[$key]['description'] = $data_org[$key]['description'] . $description;
			}
			if(isset($data_org[$key]['exist'])){
				if (isset($data_org[$key]['description']) && !empty($data_org[$key]['description'])) {
					$counter = $counter + 1;
				}
			}
		}

		$data_org['counter'] = $counter;

		return $data_org;

    }

    private function deleteExcelDirFiles($dirPath) {
	    if (! is_dir($dirPath)) {
	        throw new InvalidArgumentException("Filen er ikke uploadet");
        }
        
	    if (substr($dirPath, strlen($dirPath) - 1, 1) != '/') {
	        $dirPath .= '/';
	    }
        $files = glob($dirPath . '*', GLOB_MARK);
        
	    foreach ($files as $file) {
	        if (is_dir($file)) {
	            $this->deleteExcelDirFiles($file);
	        } else {
	            File::delete($file);
	        }
	    }
	    File::deleteDirectory($dirPath);
	}
    public function deleteDir($dir)
    {
        if (substr($dir, strlen($dir) - 1, 1) != '/') {
            $dir .= '/';
        }
        if ($handle = opendir($dir)) {
            while ($obj = readdir($handle)) {
                if ($obj != '.' && $obj != '..') {
                    if (is_dir($dir . $obj)) {
                        if (!deleteDir($dir . $obj)) {
                            return false;
                        }
                    } elseif (is_file($dir . $obj)) {
                        if (!unlink($dir . $obj)) {
                            return false;
                        }
                    }
                }
            }
            closedir($handle);
            if (!@rmdir($dir)) {
                return false;
            }
            return true;
        }
        return false;
    }
    public function save(Request $request)
    { 
        $filter = array();
        $verify = array(
                            'usubs_kunde_create' => 0,
                            'usubs_tilbud_create' => 0,
                            'usubs_dokument_create' => 0,
                            'usubs_skabelon_create' => 0
                        );

        $fetchCompany = $this->fetchCompany();
        $input = $request->all();

       
        if($this->has_access('is_admin'))
        {
            $id = $this->saveKunder($fetchCompany->id, $input);
            if($id)
            {

                return Redirect::to('kunder/vis/'.$id)->with('message','Denne kunde er netop oprettet.');
            }
        }
        else
        {
            //	IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
            if($fetchCompany->member_ship == "pro")
            {
                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');				
                if(!empty($subs))
                {
                    $id = $this->saveKunder($fetchCompany->id, $input);

                    if($id)
                    {
                        return Redirect::to('kunder/vis/'.$id)->with('message','Denne kunde er netop oprettet.');
                    }
                }
            }
            else
            {
                //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                //	CHECKING BY TABLE COUNT
                //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                $kunder_count = DB::table('kunder')->where('company_id', '=', $fetchCompany->id)->count();
                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
				{
                    $id = $this->saveKunder($fetchCompany->id, $input);
                    if($id)
                    {
                        return Redirect::to('kunder/vis/'.$id)
                                        ->with('message','Denne kunde er netop oprettet.');
                    }
                }
                else
                {
                    //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                    // echo "<pre>";
                    // print_r($verify);
                    // echo "</pre>";
                    // die('55555555555555555');
                    //	IF PAYMENT EXIST
                    // if(is_array($verify) && count($verify) > 0 )
                    // {
                    if(!empty($verify))
                    {
                        // die('66666666666666');
                        // $verify = current($verify);

                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
                        // die();
                        // $verify = $verify[0];
                        $id = $this->saveKunder($fetchCompany->id, $input);
                        if($id)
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
                                        
                            return Redirect::to('kunder/vis/'.$id)
                                            ->with('message','Denne kunde er netop oprettet.');
                        }

                    }
                }
            }
        }
        //	IF NONE EXIST SEND WARNING MESSAGE
        return Redirect::to('kunder'.$id)->with('warning','Beklager, kan ikke oprette');
    }

    public function edit(Request $request, $id)
    {
        if($this->isKunde($id) && isset($id))
        {
            $input = array();
            $input = $request->post(); 
            
            DB::table('kunder')->where('id','=',$id)->update(array(
                'navn' => $input["firma"],
                'cvr' => isset($input["cvr"])?$input["cvr"]:'',
                'adresse' => isset($input["adresse"])?$input["adresse"]:'',
                'postnummer' => isset($input["postnummer"])?$input["postnummer"]:'',
                'by' => isset($input["by"])?$input["by"]:'',
                'telefon' => isset($input["telefon"])?$input["telefon"]:'',
                'email' => isset($input["email"])?$input["email"]:'',
                'mobiltelefon' => isset($input["mobil"])?$input["mobil"]:'',
                'seneste_aktivitet' => time(),
                ));
            return Redirect::to('kunder/vis/'.$id)->with('message','Kundens stamdata er netop ændret.');
        }
    }

    public function savekontakt(Request $request, $id)
    {
        if($this->isKunde($id) && isset($id))
        {
            $input = array();
            $input = $request->post(); 
            
            DB::table('kunder_kontaktperson')
                ->insert(array(
                                'kunde_id'=>$id,
                                'mobiltelefon' => isset($input["mobil"])?$input["mobil"]:'',
                                'navn'=>$input["navn"],
                                'telefon'=>isset($input["telefon"])?$input["telefon"]:'',
                                'email'=>isset($input["email"])?$input["email"]:''
                            ));	
            return Redirect::to('kunder/vis/'.$id)->with('message','Kontaktperson oprettet.');
        }
    }

    
    public function editkontakt(Request $request, $id, $uid)
    {
        if($this->isKunde($id) && isset($id) && isset($uid))
        {
            $input = array();
            $input = $request->post(); 
            
            DB::table('kunder_kontaktperson')
                ->where('id','=',$uid)
                ->update(array(
                                'mobiltelefon' => isset($input["mobil"])?$input["mobil"]:'',
                                'navn'=>$input["navn"],
                                'telefon'=>isset($input["telefon"])?$input["telefon"]:'',
                                'email'=>isset($input["email"])?$input["email"]:''
                            ));
                    
            return Redirect::to('kunder/vis/'.$id)->with('message','Kontaktperson rettet.');
        }

    }

    public function savepaamindelse(Request $request, $id)
    {
        if($this->isKunde($id) && isset($id))
        {
            $input = array();
            $input = $request->post();

            if(empty($input["titel"]))
            {
                $input["titel"] = '';
            }

            //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.member_ship'));
            $fetchCompany = $this->fetchCompany();
            $todate = date('Y-m-d H:i:s');
            $user_id = Auth::user()->id;

            DB::table('paamindelser')->insert(array(
                'kunde_id'=>$id,
                'company_id'=>$fetchCompany->id,
                'tidspunkt'=>strtotime($input["dato"].' '.$input["tidspunkt"]),
                'titel'=>$input["titel"],
                'status'=>$input["prioritet"],
                'note'=>isset($input["note"])?$input["note"]:'',
                'opret_af'=>$user_id,
                'ret_af'=>$user_id,
                'opret_dato'=>$todate,
                'ret_dato'=>$todate,
            ));
            if(isset($input['kalendernote']) && $input['kalendernote']==1)
            {
                return Redirect::to('kalendernote')->with('message','Du har oprettet en påmindelse.');
            }
            else
            {
                return Redirect::to('kunder/vis/'.$id)->with('message','Du har oprettet en påmindelse.');
            }
        }
    }

    
    public function editpaamindelse(Request $request, $id, $uid)
    {
        if($this->isKunde($id) && isset($id) && isset($uid))
        {    
            $input = array();
            $input = $request->post(); 

            if(empty($input["titel"]))
            {
                $input["titel"] = '';
            }

            $todate = date('Y-m-d H:i:s');
            $user_id = Auth::user()->id;
            
            DB::table('paamindelser')
                ->where('id','=',$uid)
                ->where('kunde_id','=',$id)
                ->update(array(
                                'tidspunkt'=>strtotime($input["dato"].' '.$input["tidspunkt"]),
                                'titel'=>$input["titel"],
                                'status'=>$input["prioritet"],
                                'note'=>$input["note"], 
                                'ret_af'=>$user_id,
                                'ret_dato'=>$todate,
                            ));
                    
            return Redirect::to('kunder/vis/'.$id)->with('message','Du har rettet en påmindelse.');
        }
    }
    public function removeEmoji($text) 
    {

        // $clean_text = "";
    
        // // Match Emoticons
        // $regexEmoticons = '/[\x{1F600}-\x{1F64F}]/u';
        // $clean_text = preg_replace($regexEmoticons, '', $text);
    
        // // Match Miscellaneous Symbols and Pictographs
        // $regexSymbols = '/[\x{1F300}-\x{1F5FF}]/u';
        // $clean_text = preg_replace($regexSymbols, '', $clean_text);
    
        // // Match Transport And Map Symbols
        // $regexTransport = '/[\x{1F680}-\x{1F6FF}]/u';
        // $clean_text = preg_replace($regexTransport, '', $clean_text);
    
        // // Match Miscellaneous Symbols
        // $regexMisc = '/[\x{2600}-\x{26FF}]/u';
        // $clean_text = preg_replace($regexMisc, '', $clean_text);
    
        // // Match Dingbats
        // $regexDingbats = '/[\x{2700}-\x{27BF}]/u';
        // $clean_text = preg_replace($regexDingbats, '', $clean_text);
        
        $regexEmoticons = [
            '/[\x{0023}]/u',
            '/[\x{002A}]/u',
            '/[\x{00A9}]/u',
            '/[\x{00AE}]/u',
            '/[\x{200D}]/u',
            '/[\x{203C}]/u',
            '/[\x{2049}]/u',
            '/[\x{20E3}]/u',
            '/[\x{2122}]/u',
            '/[\x{2139}]/u',
            '/[\x{2194}-\x{2199}]/u',
            '/[\x{21A9}-\x{21AA}]/u',
            '/[\x{231A}-\x{231B}]/u',
            '/[\x{2328}]/u',
            '/[\x{23CF}]/u',
            '/[\x{23E9}-\x{23F3}]/u',
            '/[\x{23F8}-\x{23FA}]/u',
            '/[\x{24C2}]/u',
            '/[\x{25AA}-\x{25AB}]/u',
            '/[\x{25B6}]/u',
            '/[\x{25C0}]/u',
            '/[\x{25FB}-\x{25FE}]/u',
            '/[\x{2600}-\x{2604}]/u',
            '/[\x{260E}]/u',
            '/[\x{2611}]/u',
            '/[\x{2614}-\x{2615}]/u',
            '/[\x{2618}]/u',
            '/[\x{261D}]/u',
            '/[\x{2620}]/u',
            '/[\x{2622}-\x{2623}]/u',
            '/[\x{2626}]/u',
            '/[\x{262A}]/u',
            '/[\x{262E}-\x{262F}]/u',
            '/[\x{2638}-\x{263A}]/u',
            '/[\x{2640}]/u',
            '/[\x{2642}]/u',
            '/[\x{2648}-\x{2653}]/u',
            '/[\x{265F}-\x{2660}]/u',
            '/[\x{2663}]/u',
            '/[\x{2665}-\x{2666}]/u',
            '/[\x{2668}]/u',
            '/[\x{267B}]/u',
            '/[\x{267E}-\x{267F}]/u',
            '/[\x{2692}-\x{2697}]/u',
            '/[\x{2699}]/u',
            '/[\x{269B}-\x{269C}]/u',
            '/[\x{26A0}-\x{26A1}]/u',
            '/[\x{26AA}-\x{26AB}]/u',
            '/[\x{26B0}-\x{26B1}]/u',
            '/[\x{26BD}-\x{26BE}]/u',
            '/[\x{26C4}-\x{26C5}]/u',
            '/[\x{26C8}]/u',
            '/[\x{26CE}-\x{26CF}]/u',
            '/[\x{26D1}]/u',
            '/[\x{26D3}-\x{26D4}]/u',
            '/[\x{26E9}-\x{26EA}]/u',
            '/[\x{26F0}-\x{26F5}]/u',
            '/[\x{26F7}-\x{26FA}]/u',
            '/[\x{26FD}]/u',
            '/[\x{2702}]/u',
            '/[\x{2705}]/u',
            '/[\x{2708}-\x{270D}]/u',
            '/[\x{270F}]/u',
            '/[\x{2712}]/u',
            '/[\x{2714}]/u',
            '/[\x{2716}]/u',
            '/[\x{271D}]/u',
            '/[\x{2721}]/u',
            '/[\x{2728}]/u',
            '/[\x{2733}-\x{2734}]/u',
            '/[\x{2744}]/u',
            '/[\x{2747}]/u',
            '/[\x{274C}]/u',
            '/[\x{274E}]/u',
            '/[\x{2753}-\x{2755}]/u',
            '/[\x{2757}]/u',
            '/[\x{2763}-\x{2764}]/u',
            '/[\x{2795}-\x{2797}]/u',
            '/[\x{27A1}]/u',
            '/[\x{27B0}]/u',
            '/[\x{27BF}]/u',
            '/[\x{2934}-\x{2935}]/u',
            '/[\x{2B05}-\x{2B07}]/u',
            '/[\x{2B1B}-\x{2B1C}]/u',
            '/[\x{2B50}]/u',
            '/[\x{2B55}]/u',
            '/[\x{3030}]/u',
            '/[\x{303D}]/u',
            '/[\x{3297}]/u',
            '/[\x{3299}]/u',
            '/[\x{FE0F}]/u',
            '/[\x{1F004}]/u',
            '/[\x{1F0CF}]/u',
            '/[\x{1F170}-\x{1F171}]/u',
            '/[\x{1F17E}-\x{1F17F}]/u',
            '/[\x{1F18E}]/u',
            '/[\x{1F191}-\x{1F19A}]/u',
            '/[\x{1F1E6}-\x{1F1FF}]/u',
            '/[\x{1F201}-\x{1F202}]/u',
            '/[\x{1F21A}]/u',
            '/[\x{1F22F}]/u',
            '/[\x{1F232}-\x{1F23A}]/u',
            '/[\x{1F250}-\x{1F251}]/u',
            '/[\x{1F300}-\x{1F321}]/u',
            '/[\x{1F324}-\x{1F393}]/u',
            '/[\x{1F396}-\x{1F397}]/u',
            '/[\x{1F399}-\x{1F39B}]/u',
            '/[\x{1F39E}-\x{1F3F0}]/u',
            '/[\x{1F3F3}-\x{1F3F5}]/u',
            '/[\x{1F3F7}-\x{1F3FA}]/u',
            '/[\x{1F400}-\x{1F4FD}]/u',
            '/[\x{1F4FF}-\x{1F53D}]/u',
            '/[\x{1F549}-\x{1F54E}]/u',
            '/[\x{1F550}-\x{1F567}]/u',
            '/[\x{1F56F}-\x{1F570}]/u',
            '/[\x{1F573}-\x{1F57A}]/u',
            '/[\x{1F587}]/u',
            '/[\x{1F58A}-\x{1F58D}]/u',
            '/[\x{1F590}]/u',
            '/[\x{1F595}-\x{1F596}]/u',
            '/[\x{1F5A4}-\x{1F5A5}]/u',
            '/[\x{1F5A8}]/u',
            '/[\x{1F5B1}-\x{1F5B2}]/u',
            '/[\x{1F5BC}]/u',
            '/[\x{1F5C2}-\x{1F5C4}]/u',
            '/[\x{1F5D1}-\x{1F5D3}]/u',
            '/[\x{1F5DC}-\x{1F5DE}]/u',
            '/[\x{1F5E1}]/u',
            '/[\x{1F5E3}]/u',
            '/[\x{1F5E8}]/u',
            '/[\x{1F5EF}]/u',
            '/[\x{1F5F3}]/u',
            '/[\x{1F5FA}-\x{1F64F}]/u',
            '/[\x{1F680}-\x{1F6C5}]/u',
            '/[\x{1F6CB}-\x{1F6D2}]/u',
            '/[\x{1F6E0}-\x{1F6E5}]/u',
            '/[\x{1F6E9}]/u',
            '/[\x{1F6EB}-\x{1F6EC}]/u',
            '/[\x{1F6F0}]/u',
            '/[\x{1F6F3}-\x{1F6F9}]/u',
            '/[\x{1F910}-\x{1F93A}]/u',
            '/[\x{1F93C}-\x{1F93E}]/u',
            '/[\x{1F940}-\x{1F945}]/u',
            '/[\x{1F947}-\x{1F970}]/u',
            '/[\x{1F973}-\x{1F976}]/u',
            '/[\x{1F97A}]/u',
            '/[\x{1F97C}-\x{1F9A2}]/u',
            '/[\x{1F9B0}-\x{1F9B9}]/u',
            '/[\x{1F9C0}-\x{1F9C2}]/u',
            '/[\x{1F9D0}-\x{1F9FF}]/u',
            '/[\x{E0062}-\x{E0063}]/u',
            '/[\x{E006C}]/u',
            '/[\x{E006E}]/u',
            '/[\x{E007F}]/u'
        ];
        // return $clean_text;
        return preg_replace($regexEmoticons, '', $text);
    }

    public function savenote(Request $request, $id)
    {
        if($this->isKunde($id) && isset($id))
        {
            $input = array();
            $input = $request->post();

            if(empty($input["titel"]))
            {
                $input["titel"] = '';
            }

            DB::table('kunder_noter')->insert(array(
                'kunde_id'=>$id,
                'titel'=>$input["titel"],
                'tidspunkt'=>time(),
                'notat'=>isset($input["note"])?$this->removeEmoji($input["note"]):'',
                'aktivitet'=>$input["aktivitet"],
            ));
            
            return Redirect::to('kunder/vis/'.$id)->with('message','Du har netop oprettet en note.');
        }
    }

    
    public function editnote(Request $request, $id, $uid)
    {
        if($this->isKunde($id) && isset($uid) && isset($id)) 
        {
            $input = array();
            $input = $request->post(); 

            if(empty($input["titel"]))
            {
                $input["titel"] = '';
            }
            
            DB::table('kunder_noter')->where('id','=',$uid)->where('kunde_id','=',$id)->update(array(
                'titel'=>$input["titel"],
                'tidspunkt'=>time(),
                'notat'=>isset($input["note"])?$this->removeEmoji($input["note"]):'',
                'aktivitet'=>$input["aktivitet"],
            ));
                    
            return Redirect::to('kunder/vis/'.$id)->with('message','Du har netop rettet en note.');
        }
    }                                                                    
    
    private function saveKunder($company_id, $params)
	{
        
        $fetchCompany = $this->fetchCompany();
		$id = DB::table('kunder')->insertgetid(array(
								'company_id' => $company_id,
								'navn' => $params["firma"],
								'cvr' => isset($params["cvr"])?$params["cvr"]:'',
								'adresse' => isset($params["adresse"])?$params["adresse"]:'',
								'postnummer' => isset($params["postnummer"])?$params["postnummer"]:'',
								'by' => isset($params["by"])?$params["by"]:'',
								'telefon' => isset($params["telefon"])?$params["telefon"]:'',
								'email' => isset($params["email"])?$params["email"]:'',
								'mobiltelefon' => isset($params["mobil"])?$params["mobil"]:'',
                                'kunder_user_role' => Auth::user()->role,
                                'user_idFk' => Auth::user()->id,
                                'salg_assign_user_idFk' => Auth::user()->id,
								'opretet_tid' => time(),
                                'seneste_aktivitet' => time(),
                                'deaktiveret' => 0,
                                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
								));
		return $id;
	}
    
    public function approveKunders(Request $request)
    {
        $fetchCompany = $kunder_approve = [];
        $kunder_approve = $request->post();
        $msg = $type = "";
        $fetchCompany = $this->fetchCompany();
        if($fetchCompany->member_ship == 'pro')
        {
            $data_ar = $this->csvDataHandler();
            $verify_count = 1;
            if(isset($data_ar['counter']))
            {
                $counter = $data_ar['counter'];
                unset($data_ar['counter']);
                if(count($data_ar) == $counter)
                {
                    $verify_count = 0;
                }
            }
            if(isset($verify_count) && $verify_count == 1)
            {
                foreach ($data_ar as $key => $kunder_arr) 
                {
                    $kunder_duplicate = DB::table('kunder')
                                            ->where('company_id','=',$fetchCompany->id)
											->where('navn', '=', $kunder_arr['kundenavn'])
											->where('adresse', '=', $kunder_arr['adresse'])
                                            ->first();
                    if(!$kunder_duplicate)
                    {
                        $data = DB::table('kunder')->insert(array(
                                                                    'company_id' => $fetchCompany->id,
                                                                    'navn' => isset($kunder_arr['kundenavn']) ? $kunder_arr['kundenavn'] : '',
                                                                    'cvr' => isset($kunder_arr['cvr'])  ? $kunder_arr['cvr'] : '',
                                                                    'adresse' => isset($kunder_arr['adresse'])  ? $kunder_arr['adresse'] : '',
                                                                    'postnummer' => isset($kunder_arr['postnummer'])  ? $kunder_arr['postnummer'] : '',
                                                                    'by' => isset($kunder_arr['by'])  ? $kunder_arr['by'] : '',
                                                                    'telefon' => isset($kunder_arr['telefon'])  ? $kunder_arr['telefon'] : '',
                                                                    'mobiltelefon' => isset($kunder_arr['mobil'])  ? $kunder_arr['mobil'] : '',
                                                                    'email' => isset($kunder_arr['email'])  ? $kunder_arr['email'] : '',
                                                                    'opretet_tid' => time(),
                                                                    'seneste_aktivitet' => time(),
                                                                    'deaktiveret' => 0
                                                            ));
                    }
                }
                $type = "message";
				$msg = 'Kunder oprettes';
            }
            else
            {
                $type = "warning";
				$msg = 'Intet at skabe';

            }
        }
        else
        {
            $type = "warning";
            $msg = 'Tillader kun pro-brugere at oprette kunder';
        }
        $this->deleteExcelDirFiles(public_path('kunderexcel/'.md5($fetchCompany->id)));
		Session::forget('tmpCsvFile');
        Session::forget('fields');
        Session::forget('csv_headings');
        return Redirect::to('kunder')->with($type, $msg);
    }

    public function tilbageKunder()
    {
        $fetchCompany = [];
        $fetchCompany = $this->fetchCompany();
        $this->deleteExcelDirFiles(public_path('kunderexcel/'.md5($fetchCompany->id)));
		Session::forget('tmpCsvFile');
        Session::forget('fields');
        Session::forget('csv_headings');
		return Redirect::to('kunder');
    }
    
    public function kunderData(Request $request)
    {
        $input = array();

        $help = $request->input('help');
        $term = @$request->input('term');
        $page = $request->input('page');

        if($page == '' || empty($page) || !isset($page))
        {
            $page = 1;
        }
        $resultCount = 25;
        $offset = ($page - 1) * $resultCount;
        if($offset == '' || empty($offset) || !isset($offset))
        {
            $offset = 0;
        }

        $company_id = $request->input('help');
        $term = @$request->input('term');

        if($term != '')
        {
            $result        =   DB::table('kunder')
                                    ->where('kunder.navn','LIKE','%'.$term.'%')
                                    ->where('kunder.deaktiveret','=',0)
                                    ->where('kunder.company_id','=',$company_id); 
                                     
                                    if (auth()->user()->role === 'salg') {
                                            $result->where('salg_assign_user_idFk', auth()->user()->id);
                                    }
                                    $result=$result->orderby('navn','ASC')
                                    ->get(array('kunder.id', 'kunder.navn'));
            $result_count  =   DB::table('kunder')
                                    ->where('kunder.navn','LIKE','%'.$term.'%')
                                    ->where('kunder.deaktiveret','=',0)
                                    ->where('kunder.company_id','=',$company_id);
                                    if (auth()->user()->role === 'salg') {
                                        $result_count->where(function ($query) {
                                            $query->where([
                                                'kunder_user_role' => 'salg',
                                                'user_idFk' => auth()->user()->id
                                            ])
                                            ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                                        });
                                    }
                                    $result_count=$result_count->orderby('navn','ASC')
                                    ->count();
        }
        else 
        {
            $result         =   DB::table('kunder')
                                    ->where('kunder.deaktiveret','=',0)
                                    ->where('kunder.company_id','=',$company_id);
                                    if (auth()->user()->role === 'salg') {
                                            $result->where('salg_assign_user_idFk', auth()->user()->id);
                                    }
                                    $result=$result->orderby('navn','ASC')
                                    ->get(array('kunder.id', 'kunder.navn'));

            $result_count   =   DB::table('kunder')
                                    ->where('kunder.deaktiveret','=',0)
                                    ->where('kunder.deaktiveret','=',0)
                                    ->where('kunder.company_id','=',$company_id);
                                    if (auth()->user()->role === 'salg') {
                                        $result_count->where(function ($query) {
                                            $query->where([
                                                'kunder_user_role' => 'salg',
                                                'user_idFk' => auth()->user()->id
                                            ])
                                            ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                                        });
                                    }
                                    $result_count=$result_count->orderby('navn','ASC')
                                    ->count();
            
        }

        $records = array();

        foreach($result as $i=>$row)
        {
            $records[$i]['id'] = $row->id;
            $records[$i]['text'] = $row->navn;
            $records[$i]['selected'] = false;
        }

        $count = $result_count;
        $endCount = $offset + $resultCount;
        $morePages = false;

        $arr = array();
        $arr['results'] = $records;
        $arr['pagination'] = array("more"=> $morePages);
        
        return json_encode($arr);
    }

    public function postSabakari(Request $request)
    {
        $input = array();
        $input = $request->post();
        $cus_id = $input['id'];
        $kunde_id = $input['cid'];
        $kontaktpersoner = DB::table('kunder_kontaktperson')
                                ->where('kunde_id','=',$kunde_id)
                                ->get();

        if(count($kontaktpersoner)>0)
        {
            foreach ($kontaktpersoner as $key => $value) 
            {
                $cuid = $value->id;
                DB::table('kunder_kontaktperson')
                    ->where('id','=',$cuid)
                    ->update(array('default'=>0));
            }
        }
        DB::table('kunder_kontaktperson')
            ->where('id','=',$cus_id)
            ->update(array('default'=>1));
        echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Kontaktperson ændret!</div>';
        die();
    }
    public function assignCustomer(Request $request)
    {
        $input = array();
        $input = $request->post();
        $user_id = $input['id'];
        $kunde_id = $input['cid']; 
        $kontakt = DB::table('kunder')
                                ->where('id','=',$kunde_id)
                                ->get();
 
        if(count($kontakt)>0)
        {
            foreach ($kontakt as $key => $value) 
            {
                $cuid = $value->id;   
                $salg_assign = $value->salg_assign_user_idFk;   
                DB::table('kunder')
                    ->where('id','=',$cuid)
                    ->update(array('salg_assign_user_idFk'=>$user_id)); 
                DB::table('users') 
                ->where('id','=',$salg_assign)
                ->update(array('default2'=>0));
            }
        }
        DB::table('kunder')
            ->where('id','=',$kunde_id)
            ->update(array('salg_assign_user_idFk'=>$user_id));
            DB::table('users')
                ->where('id','=',$user_id)
                ->update(array('default2'=>1));
        echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Kunder ændret!</div>';
        die();
    }
    
}

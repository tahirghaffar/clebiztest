<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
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
    public function index(Request $request)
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
            $paamindelser = array();
            $kunde = array();
            $fetchCompany = array();
            $tilbud = array();
            $noter = array();
            $has_admin = $this->has_access('is_admin');


            //$fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_adress','companies.c_zip','companies.c_city','companies.c_phone','companies.member_ship'));
            $fetchCompany = $this->fetchCompany();
            if(!empty($fetchCompany))
            {
                $paamindelser = DB::table('paamindelser')
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->where('tidspunkt','>=',mktime(0,0,0, date("m", time()), date("d",time()), date("Y",time())))
                                        ->where('tidspunkt','<=',mktime(23,59,59, date("m", time()), date("d",time()), date("Y",time())))
                                        ->orderby('tidspunkt','ASC')
                                        ->get();
                if (!empty($paamindelser))
{
    foreach ($paamindelser as $i => $p)
    {
        $query = DB::table('kunder')
            ->where('id', '=', $p->kunde_id);

        if (auth()->user()->role === 'salg') {
            $query->where('salg_assign_user_idFk', auth()->user()->id);
        }

        // always assign something (even null)
        $kunde[$p->id] = $query->first();
    }
}
            
            $tilbud = DB::table('tilbud')->where('tilbud.company_id','=',$fetchCompany->id)->orderby('id','DESC')->take(8);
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
            $tilbud = $tilbud->get(array('tilbud.id','tilbud.titel','tilbud.tilbudOprettet','tilbud.tilbudRettet','tilbud.status','tilbud.kundeid','tilbud.offer_name'));
            }
            $noter = DB::table('admin_opdateringer')->orderby('id','DESC')->take(6)->get();
            $dagenspamindelser = array();
            $dagenspamindelser = DB::table('admin_dagenspamindelser')->orderby('id','DESC')->first();
            $mainheading = 'Overblik';
            $menu = 'home';
            return view('home', [
                                    'mainheading' => $mainheading, 
                                    'fetchCompany' => @$fetchCompany,
                                    'paamindelser' => $paamindelser, 
                                    'kunde' => $kunde, 
                                    'tilbud' => $tilbud,
                                    'noter' => $noter,
                                    'has_admin' => $has_admin,
                                    'menu' => $menu,
                                    'dagenspamindelser' => $dagenspamindelser
                                ]);
        }
    }

    public function changeTilbudStatus(Request $request)
    {
        $input = array();
        $input = $request->post();
        $id = $input['id'];
        $status = $input['status'];
        try 
        {
            $error = 0;
            DB::table('tilbud')
                ->where('id','=',$id)
                ->update(array('status' => $status));

        }
        catch(\Exception $e)
        {
            $error = 1;
        }
                
        if ($error == 1) 
        {
            echo '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Der er sket en fejl, prøv igen!</div>';
        } else {
            echo '<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>Status opdateret!</div>';
        }
        exit;
    }

   
    public function test()
    {
        return view('testhome');
    }
}

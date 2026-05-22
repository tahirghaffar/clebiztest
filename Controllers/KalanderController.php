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

use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Console\Input\Input as InputInput;

class KalanderController extends Controller{

    public function __construct()
    {
        $this->middleware('auth');
        $this->isActive();
    }

    public function kalender(){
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

            $mainheading = 'Kalender';
            $menu = 'kalender';
            $has_admin = $this->has_access('is_admin');
            $fetchCompany = DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=',Auth::user()->id)
            ->first(array('companies.*'));  

            return view('/dokumenter/kalender',[
                'menu'=>$menu,
                'has_admin'=>$has_admin,
                'mainheading' => $mainheading,
                'fetchCompany'=>$fetchCompany
            ]);
        }
    }
//Luqman code 
    // function getEvents(Request $request) {
    //     if ($this->isActive() == true) {
    //         echo $this->isActive();
    //     } else {
    //         $input = $request->post();
    //         $year_start = date("Y", $input['start']);
    //         $company_id = $input['company_id'];
    
    //         // Fetch events from 'paamindelser' table
    //         $row = DB::table("paamindelser")
    //             ->where('company_id', '=', $company_id)
    //             ->orderBy("tidspunkt", "ASC")
    //             ->get();
 
       
    //         $nuaar = date("Y");
             
    //         $startaar = date('Y', $input['start']); 
    //         $slutaar = date('Y', $input['end']); 
            
    //         // Initialize an empty array for storing holiday results
    //         $results = [];
    
    //         // Loop through the year and get holidays
    //         for ($aar=$startaar; $aar<=$slutaar; $aar++) {

    //             $helligedage = $this->hent_faste_helligdage($aar);
        
  
    //             foreach($helligedage as $key => $value)
    //             {
        
    //                 $yearT = date('Y',strtotime($key));
    //                 $yearM = date('m',strtotime($key));
        
 
    //                 if(($yearM>=2 && $yearM < 12)){       // rectified by TGH
    //                     $dateT = date('Y-m-d H:i:s',strtotime($key . "+0 days"));   // changed on 26JAN2018 by TGH
    //                 }else{
    //                     $dateT = date('Y-m-d H:i:s',strtotime($key));
    //                 }
        
        
        
        
        
    //                 $results[] = array(
    //                   'id' => $dateT,
    //                 'className'=> 'holiday',
    //                 'title' => $value,
    //                 'start' => $dateT,
    //                 'end' => $dateT
    //                 );
    //             }
        
    //         }
    
    //         // Now handle events from the 'paamindelser' table
    //         foreach ($row as $itm) {
    //             $customerResults = DB::table('kunder')
    //                 ->where("id", "=", $itm->kunde_id)
    //                 ->where("company_id", "=", $company_id)
    //                 ->get();
    
    //             $kundN = (!empty($customerResults[0]->navn)) ? $customerResults[0]->navn : '';
    //             $start = date("Y-m-d H:i:s", $itm->tidspunkt);
    //             $temp_arr = [
    //                 "title" => $itm->status . ' @ ' . $kundN,
    //                 "id" => $itm->id,
    //                 "start" => $start,
    //                 "allDay" => false,
    //                 "url" => secure_url("/kalendernote/paamindelseret/" . $itm->kunde_id . "/" . $itm->id)
    //             ];
    
    //             // Merge this event into the results array
    //             $results[] = $temp_arr;
    //         }
    
    //         // Return the combined events as a JSON response
    //         echo json_encode($results);
    //     }
    // }
    
    function getEvents(Request $request){
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{    
            $input = $request->post();
            $year_start=date("Y", $input['start']);
            $company_id=$input['company_id'];

            // $row = DB::table("paamindelser")->where('company_id','=',$company_id)->orderBy("tidspunkt","ASC")->get();
 
            $row = DB::table('paamindelser')
                ->join('kunder', 'kunder.id', '=', 'paamindelser.kunde_id')
                ->where('paamindelser.company_id', '=', $company_id);

            if (auth()->user()->role === 'salg') {
                $row->where(function ($query) {
                    $query->where([
                        'kunder.kunder_user_role' => 'salg',
                        'kunder.user_idFk' => auth()->user()->id
                    ])
                    ->orWhere('kunder.salg_assign_user_idFk', auth()->user()->id);
                });
            }

            $row = $row->orderBy('paamindelser.tidspunkt', 'ASC')->get();
            echo '[';
            foreach($row as $itm){
                $results = DB::table('kunder')->where("id","=",$itm->kunde_id)->where("company_id","=",$company_id);
                if (auth()->user()->role === 'salg') {
                    $results->where(function ($query) {
                        $query->where([
                            'kunder_user_role' => 'salg',
                            'user_idFk' => auth()->user()->id
                        ])
                        ->orWhere('salg_assign_user_idFk', auth()->user()->id);
                    });
                }
                $results = $results->get();

                $kundN = (!empty($results[0]->navn)) ? $results[0]->navn : '';
                $start=date("Y-m-d H:i:s",$itm->tidspunkt);
                $temp_arr = array("title"=>$itm->status.' @ '.$kundN,"id"=>$itm->id,"start"=>$start,"allDay"=>false,"url"=> secure_url("/kalendernote/paamindelseret/".$itm->kunde_id."/".$itm->id)); 
                echo json_encode($temp_arr).',';
            }
            echo '{}';
            echo ']';
        }
        
    }
    
     
    public function getEventsHoliday(Request $request){
            if ($this->isActive() == true) {
                echo $this->isActive();
                return;
            }

            $input = $request->post();
            $company_id = $input['company_id'];
            $startTimestamp = $input['start'];
            $endTimestamp = $input['end'];

            $startYear = date('Y', $startTimestamp);
            $endYear = date('Y', $endTimestamp);

            $results = [];

            for ($year = $startYear; $year <= $endYear; $year++) {
                $holidays = $this->hent_faste_helligdage($year); // Array like ['2025-04-10' => 'Skærtorsdag']

                foreach ($holidays as $date => $title) {
                    $month = date('m', strtotime($date));
                    $formattedDate = ($month >= 2 && $month < 12)
                        ? date('Y-m-d H:i:s', strtotime($date . "+0 days"))
                        : date('Y-m-d H:i:s', strtotime($date));

                    $results[] = [
                        'id' => $formattedDate,
                        'className' => 'holiday',
                        'title' => $title,
                        'start' => $formattedDate,
                        'end' => $formattedDate,
                        'allDay' => true,
                        'url' => null
                    ];
                }
            }

            return response()->json($results);
    }



    public function kalendernote(){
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

            $mainheading = 'Kalender';
            $menu = 'kalender';
            $has_admin = $this->has_access('is_admin');
            $fetchCompany = DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=',Auth::user()->id)
            ->first(array('companies.*'));

            return view('/dokumenter/kalendernote',[
                'menu'=>$menu,
                'has_admin'=>$has_admin,
                'mainheading' => $mainheading,
                'fetchCompany'=>$fetchCompany,
            ]);
        }
    }

    public function submitKalenderEvent(Request $request,$id){
        if ($this->isActive() == true) 
		{
        	echo $this->isActive();
		} 
		else 
		{
            $input = $request->post();
        
            $fetchCompany = DB::table('companies')
            ->join('users_companies','users_companies.company_id','=','companies.id')
            ->where('users_companies.user_id','=',Auth::user()->id)
            ->first(array('companies.*'));

            $todate = date('Y-m-d H:i:s');
            $user_id = Auth::user()->id;


            DB::table('paamindelser')->insert(array(
                'kunde_id'=>$id,
                'company_id'=>$fetchCompany->id,
                'tidspunkt'=>(isset($input["dato"]) && isset($input["tidspunkt"]))?strtotime(@$input["dato"].' '.@$input["tidspunkt"]):"",
                'titel'=>(isset($input["titel"])) ? @$input["titel"] : "",
                'status'=>(isset($input["prioritet"])) ? @$input["prioritet"] : "",
                'note'=>(isset($input["note"])) ? @$input["note"] : "",
                'opret_af'=>$user_id,
                'ret_af'=>$user_id,
                'opret_dato'=>$todate,
                'ret_dato'=>$todate,
            ));

            return Redirect::to('/kalendernote')->with('message','Du har oprettet en påmindelse.');
        }
    }


    function updateEvent($id,$uid){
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
            $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));

            $kunde = DB::table('kunder')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();
            if(count((array)$kunde) <= 0)
            {
                // return response('<h1>Unauthorized Access</h1>', 402);
                abort(403, 'Unauthorized access.');
            }

            $paamindelse = DB::table('paamindelser')->where('id','=',$uid)->where('kunde_id','=',$id)->first();
 
            $has_admin = $this->has_access('is_admin');
            return view('/kunder/paamindelseret',[
                'id'=>$id,
                'uid'=>$uid,
                'menu'=>'kunder',
                'paamindelse' => $paamindelse,
                'has_admin' => $has_admin,
                'fetchCompany' => $fetchCompany,
                'kunde' => $kunde,
                'mainheading' => $mainheading

            ]);
        }
    }

    private function hent_faste_helligdage($aar){
        if (!defined('A_DAY')) {
            define('A_DAY', 86400);
        }
        $skudaar = date("L",mktime(0,0,0, 1, 1,$aar));  
        $fastelavn = ($skudaar==1) ? 49 : 48;  
        $paskedag = (int)easter_date($aar);
        $hlg[date("Y-n-j", mktime(0,0,0, 1, 1,$aar))]        = 'Nytårsdag';  
        $hlg[date("Y-n-j", ($paskedag -  3*A_DAY))]        = 'Skærtorsdag';
        $hlg[date("Y-n-j", ($paskedag -  2*A_DAY))]        = 'Langfredag';
        $hlg[date("Y-n-j", ($paskedag +  0*A_DAY))]        = 'Påskedag';
        $hlg[date("Y-n-j", ($paskedag +  1*A_DAY))]        = '2. påskedag';
        if( date("Y", ($paskedag + 26*A_DAY)) <= 2023 ) {
            // commented on demand of sana on 24JAN24. CLEM-1977 & 1975
            $hlg[date("Y-n-j", ($paskedag + 26*A_DAY))]        = 'Store bededag';
        } else {
            // CLEM-1977 & 1975 i.e. do not show Store bededag from 2024 and onward, but continue
            // showing it in all previous years
        }
        $hlg[date("Y-n-j", ($paskedag + 39*A_DAY))]        = 'Kr. himmelfartsdag';
        $hlg[date("Y-n-j", ($paskedag + 49*A_DAY))]        = 'Pinsedag';
        $hlg[date("Y-n-j", ($paskedag + 50*A_DAY))]        = '2. pinsedag';
        if($aar <= 2024){
            // CLEM-2061 i.e. do not show 5th June holiday before 2024, but start showing it after 2024
        } else {
            $hlg[date("Y-n-j", mktime(0,0,0, 6, 5,$aar))]        = 'Grundlovsdag';
        }
        $hlg[date("Y-n-j", mktime(0,0,0,12,24,$aar))]        = 'Juleaften';
        $hlg[date("Y-n-j", mktime(0,0,0,12,25,$aar))]        = '1. juledag';
        $hlg[date("Y-n-j", mktime(0,0,0,12,26,$aar))]        = '2. juledag';
        if($aar < 2024) {
            // CLEM-2060. it should be commented from year 2024 to onward.
            $hlg[date("Y-n-j", mktime(0, 0, 0, 12, 31, $aar))] = 'Nytårsaften';
        } else {
            // CLEM-2060 i.e. do not show 31st December holiday from 2024 to onward, but continue
            // showing it in all previous years
        }
    
        //$hlg[date("Y-n-j", $paskedag - $fastelavn*A_DAY)]    = 'Fastelavn';
        //$hlg[date("Y-n-j", mktime(0,0,0, 1, 6,$aar))]        = 'Hellig 3 konger';
    
        return $hlg;
    }

    

}

?>
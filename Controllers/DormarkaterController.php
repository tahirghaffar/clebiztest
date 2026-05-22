<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;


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
use Symfony\Component\Console\Input\Input as InputInput;

class DormarkaterController extends Controller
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

    public function createStickers($id)
    {
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            if($this->isTilbud($id) && isset($id))
            {
                date_default_timezone_set('Europe/Copenhagen');

                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

                //echo "I am here";
                $fetchCompany = DB::table('companies')
                ->join('users_companies','users_companies.company_id','=','companies.id')
                ->where('users_companies.user_id','=',Auth::user()->id)
                ->first(array('companies.*'));
            
                $tilbud_info = DB::table('tilbud')
                                    ->where('company_id', '=', $fetchCompany->id)
                                    ->where('id', '=', $id)
                                    ->first();
                $mainheading = 'Dørmærkater';
                $menu = 'kunder';
                $has_admin = $this->has_access('is_admin');

                // $tilbud_data = json_decode($tilbud_info->tilbudsData);
                if(count((array)$tilbud_info) > 0)
                {
                    $tilbud_data = DB::table('tilbud_details')
                                        ->where('tilbud_id', '=', $id)
                                        ->where('row_key', '<>', 'lokaltid')
                                        ->orderby('row_index','ASC')
                                        ->get();
                    $tilbud_data_count = DB::table('tilbud_details')
                                            ->where('tilbud_id', '=', $id)
                                            ->where('row_key', '<>', 'lokaltid')
                                            ->orderby('row_index','ASC')
                                            ->count();
               
                
                    if(isset($tilbud_data_count) && $tilbud_data_count > 0){
                        foreach($tilbud_data as $index => $tilbudData)
                        {
                            $data[] = (isset($tilbudData->floortype) ? ($tilbudData->floortype) : '').'.'.(isset($tilbudData->floorcode) ? ($tilbudData->floorcode) : '');
                        }
                    }
                    else
                    {
                        $data = array();
                    }
                }
                else
                {
                    // $data = array();
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }


                $gemme = array();
                if(isset($tilbud_data->gemme) && count((array) $tilbud_data->gemme) > 0){
                    $gemme = $tilbud_data->gemme;
                }	
                
                // return View::make('member.tilbudsticker')->with('title', $tilbud_info->titel)->with('codes', $data)->with('id', $id)->with('gemmes', $gemme);

            
                return view('/tilbud/dormarkater', ['codes' => $data, 'title' => @$tilbud_info->titel, 'id'=>$id,'gemmes'=>$gemme, 'mainheading' => $mainheading,'menu'=>$menu,'has_admin'=>$has_admin, 'fetchCompany'=>$fetchCompany]);
            }
        }
    }

    public function createStickers2($id)
    {
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{
            if($this->isTilbud($id) && isset($id))
            {
                date_default_timezone_set('Europe/Copenhagen');

                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

                //echo "I am here";
                $fetchCompany = DB::table('companies')
                ->join('users_companies','users_companies.company_id','=','companies.id')
                ->where('users_companies.user_id','=',Auth::user()->id)
                ->first(array('companies.*'));
            
                $tilbud_info = DB::table('tilbud')
                                    ->where('company_id', '=', $fetchCompany->id)
                                    ->where('id', '=', $id)
                                    ->first();
                $mainheading = 'Dørmærkater';
                $menu = 'kunder';
                $has_admin = $this->has_access('is_admin');

                // $tilbud_data = json_decode($tilbud_info->tilbudsData);
                if(count((array)$tilbud_info) > 0)
                {
                    $tilbud_data = DB::table('tilbud_details')
                                        ->where('tilbud_id', '=', $id)
                                        ->where('row_key', '<>', 'lokaltid')
                                        ->orderby('row_index','ASC')
                                        ->get();
                    $tilbud_data_count = DB::table('tilbud_details')
                                            ->where('tilbud_id', '=', $id)
                                            ->where('row_key', '<>', 'lokaltid')
                                            ->orderby('row_index','ASC')
                                            ->count();
               
                
                    if(isset($tilbud_data_count) && $tilbud_data_count > 0){
                        foreach($tilbud_data as $index => $tilbudData)
                        {
                            $data[] = (isset($tilbudData->floortype) ? ($tilbudData->floortype) : '').'.'.(isset($tilbudData->floorcode) ? ($tilbudData->floorcode) : '');
                        }
                    }
                    else
                    {
                        $data = array();
                    }
                }
                else
                {
                    // $data = array();
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }


                $gemme = array();
                if(isset($tilbud_data->gemme) && count((array) $tilbud_data->gemme) > 0){
                    $gemme = $tilbud_data->gemme;
                }	
                
                // return View::make('member.tilbudsticker')->with('title', $tilbud_info->titel)->with('codes', $data)->with('id', $id)->with('gemmes', $gemme);

            
                return view('/tilbud/dormarkater2', ['codes' => $data, 'title' => @$tilbud_info->titel, 'id'=>$id,'gemmes'=>$gemme, 'mainheading' => $mainheading,'menu'=>$menu,'has_admin'=>$has_admin, 'fetchCompany'=>$fetchCompany]);
            }
        }
    }


    public function getTable(Request $request,$id = ''){
  
        $input = $request->post();
        $id = !empty($id) ? $id : $input["id"];
        $fetchCompany = DB::table('companies')
                ->join('users_companies','users_companies.company_id','=','companies.id')
                ->where('users_companies.user_id','=',Auth::user()->id)
                ->first(array('companies.*'));

        $tilbud_info = DB::table('tilbud')
                            ->where('id', '=', $id)
                            ->where('company_id', '=', $fetchCompany->id)
                            ->first();
        // $tilbud_data = json_decode($tilbud_info->tilbudsData);
        if(count((array)$tilbud_info) > 0)
        {
            $tilbud_data = DB::table('tilbud_details')
                                ->where('tilbud_id', '=', $tilbud_info->id)
                                ->where('row_key', '<>', 'lokaltid')
                                ->orderby('row_index','ASC')
                                ->get();

            $tilbud_data_count = DB::table('tilbud_details')
                                        ->where('tilbud_id', '=', $tilbud_info->id)
                                        ->where('row_key', '<>', 'lokaltid')
                                        ->orderby('row_index','ASC')
                                        ->count();
        
            $data = [];
            if(isset($tilbud_data_count) && $tilbud_data_count > 0)
            {
                $koder = array(175 => '0xx', 112 => '001', 113 => '002', 114 => '003', 115 => '004', 116 => '005', 117 => '006', 118 => '007', 119 => '010', 120 => '011', 121 => '012', 122 => '013', 123 => '014', 124 => '015', 125 => '016', 126 => '017', 127 => '020', 128 => '021', 129 => '022', 130 => '023', 131 => '024', 132 => '025', 133 => '026', 134 => '027', 135 => '030', 136 => '031', 137 => '032', 138 => '033', 139 => '034', 140 => '035', 141 => '036', 142 => '037', 143 => '040', 144 => '041', 145 => '042', 146 => '043', 147 => '044', 148 => '045', 149 => '046', 150 => '047', 151 => '050', 152 => '051', 153 => '052', 154 => '053', 155 => '054', 156 => '055', 157 => '056', 158 => '057', 159 => '060', 160 => '061', 161 => '062', 162 => '063', 163 => '064', 164 => '065', 165 => '066', 166 => '067', 167 => '070', 168 => '071', 169 => '072', 170 => '073', 171 => '074', 172 => '075', 173 => '076', 174 => '077', 0 => '110', 1 => '111', 2 => '210', 3 => '211', 4 => '220', 5 => '221', 6 => '222', 7 => '310', 8 => '311', 9 => '320', 10 => '321', 11 => '322', 12 => '330', 13 => '331', 14 => '332', 15 => '333', 16 => '410', 17 => '411', 18 => '420', 19 => '421', 20 => '422', 21 => '430', 22 => '431', 23 => '432', 24 => '433', 25 => '440', 26 => '441', 27 => '442', 28 => '443', 29 => '444', 30 => '510', 31 => '511', 32 => '520', 33 => '521', 34 => '522', 35 => '530', 36 => '531', 37 => '532', 38 => '533', 39 => '540', 40 => '541', 41 => '542', 42 => '543', 43 => '544', 44 => '550', 45 => '551', 46 => '552', 47 => '553', 48 => '554', 49 => '555', 50 => '610', 51 => '611', 52 => '620', 53 => '621', 54 => '622', 55 => '630', 56 => '631', 57 => '632', 58 => '633', 59 => '640', 60 => '641', 61 => '642', 62 => '643', 63 => '644', 64 => '650', 65 => '651', 66 => '652', 67 => '653', 68 => '654', 69 => '655', 70 => '660', 71 => '661', 72 => '662', 73 => '663', 74 => '664', 75 => '665', 76 => '666', 77 => '710', 78 => '711', 79 => '720', 80 => '721', 81 => '722', 82 => '730', 83 => '731', 84 => '732', 85 => '733', 86 => '740', 87 => '741', 88 => '742', 89 => '743', 90 => '744', 91 => '750', 92 => '751', 93 => '752', 94 => '753', 95 => '754', 96 => '755', 97 => '760', 98 => '761', 99 => '762', 100 => '763', 101 => '764', 102 => '765', 103 => '766', 104 => '770', 105 => '771', 106 => '772', 107 => '773', 108 => '774', 109 => '775', 110 => '776', 111 => '777');
                $koder['xxx'] = '000';
                $data['date'] = $input['dato'];
            
                if(isset($input['hiddenCodes']))
                {
                    $table_counter = 0;
                    $ind = 0;
                    $stickerCounter = 1;
                    for ($i=0; $i < count($input['hiddenCodes']); $i++) 
                    {
                        foreach($tilbud_data as $index => $dbcode)
                        {
                                $val = (isset($dbcode->floortype)? $dbcode->floortype:'').'.'.(isset($dbcode->floorcode)? $dbcode->floorcode:'');
                                if($val == $input['hiddenCodes'][$i])
                                {
                                    if(in_array($input['hiddenCodes'][$i], $input['codes']))
                                    {

                                        $data['sticker'][$ind][$table_counter]['title'] = isset($dbcode->lokalebetegnelse)? $dbcode->lokalebetegnelse: '';
                                        $data['sticker'][$ind][$table_counter]['hverdag'] = isset($dbcode->hverdag)? $koder[$dbcode->hverdag]:'';
                                        $data['sticker'][$ind][$table_counter]['code'] = (isset($dbcode->floortype)? $dbcode->floortype:'').'.'.(isset($dbcode->floorcode)? $dbcode->floorcode:'');
                                        $data['sticker'][$ind][$table_counter]['lokalerDays'] = (isset($dbcode->lokalerDays)? json_decode($dbcode->lokalerDays, true):'');
                                        $data['sticker'][$ind][$table_counter]['stickerCounter'] = $stickerCounter;
                                        $stickerCounter++;

                                        if($table_counter == 4)
                                        {
                                            $ind++;
                                            $table_counter = 0;
                                        }
                                        else
                                        {
                                            $table_counter++;
                                        }
                                    }
                                    else
                                    {
                                        $stickerCounter++;
                                    }
                                }
                        }
                    }
                    // echo "<pre>";
                    // print_r($data);
                    // echo "</pre>";
                    // die();
                    if(isset($input['days']))
                    {
                        if(count($input['days']) > 0)
                        {
                            if(in_array(7, $input['days']))
                                $weekdays = 7;
                            else if(in_array(6, $input['days']))
                                $weekdays = 6;
                            else
                                $weekdays = 5;

                            // $data['ndays'] = 7;
                            for($wd = 0; $wd < $weekdays; $wd++)
                            {
                                if(isset($input['days'][$wd]))
                                    $data['days'][$wd] = $input['days'][$wd];
                                else
                                    $data['days'][$wd] = 'x';
                            }

                        }

                    }
                    // $data['days'] = $input['days'];
                }
                // echo "<pre>"; echo __FILE__; echo __LINE__; echo "<br/>"; print_r($input); echo "</pre>";
                // echo "<pre>"; echo __FILE__; echo __LINE__; echo "<br/>"; print_r($data); echo "</pre>";die;
                if($input['export'] != 0){
                    $checkboxValues = array();
                    $checkboxValues = explode(",",$input['checkbox_value']);
                    $getTilbud = DB::table('tilbud')->where('id','=',$input['id'])->first();
                    $tilbud_arr = json_decode($getTilbud->tilbudsData);
                    $save = array();
                    $data['ch_day'] = array();
                    if(isset($checkboxValues))
                    {
                        foreach($checkboxValues as $checkboxValue){
                            if(isset($checkboxValue))
                            {
                                $ch_value = explode(":",$checkboxValue);
                                $data['ch_day'][@$ch_value[0]] = @$ch_value[1];
                                $save[@$ch_value[0]]= @$ch_value[1];
                            }
                        }
                    }
                    $tilbud_arr->gemme = $save;
                    $json_tilbud_arr = json_encode($tilbud_arr);
                    // DB::table('tilbud')->where('id','=',$input['id'])->update(array('tilbudsdata'=>$json_tilbud_arr));
                    header("Cache-Control: ");// leave blank to avoid IE errors
                    header("Pragma: ");// leave blank to avoid IE errors
                    header("Content-type: application/octet-stream");
                    header("Content-Disposition: attachment; filename=tilbud.".date('dmY').".doc");
                }
                // echo "<pre>"; echo __FILE__; echo __LINE__; echo "<br/>"; print_r($data); echo "</pre>";die;
            }
            else{
                $data['sticker'] = [];
            }
        }
        else {
            $data['sticker'] = [];
        }
      
        $data['index'] = 0;
        $data['top'] = 0;
        $data['middle'] = 0;
        $data['bottom'] = 0;
        $data['export'] = $input['export'];
        

        if(isset($input['gemmes']) && !empty($input['gemmes']))
        {
            $gemmes = explode(',', $input['gemmes']);
            foreach($gemmes as $gemme){
              
                $data['gemmes'][] = $gemme;
            }
        }
        else
        {
            $data['gemmes'] = array();
        }
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        // die();


        return view('/dokumenter/tilbudstickerhtml',["data"=>$data]);
     
    }

    public function getTable2(Request $request,$id = ''){
  
        $input = $request->post();
        $id = !empty($id) ? $id : $input["id"];

        $fetchCompany = DB::table('companies')
                ->join('users_companies','users_companies.company_id','=','companies.id')
                ->where('users_companies.user_id','=',Auth::user()->id)
                ->first(array('companies.*'));

        $tilbud_info = DB::table('tilbud')
                            ->where('id', '=', $id)
                            ->where('company_id', '=', $fetchCompany->id)
                            ->first();
        // $tilbud_data = json_decode($tilbud_info->tilbudsData);
        if(count((array)$tilbud_info) > 0)
        {
            $tilbud_data = DB::table('tilbud_details')
                                ->where('tilbud_id', '=', $tilbud_info->id)
                                ->where('row_key', '<>', 'lokaltid')
                                ->orderby('row_index','ASC')
                                ->get();

            $tilbud_data_count = DB::table('tilbud_details')
                                        ->where('tilbud_id', '=', $tilbud_info->id)
                                        ->where('row_key', '<>', 'lokaltid')
                                        ->orderby('row_index','ASC')
                                        ->count();
        
            $data = [];
            
            if(isset($tilbud_data_count) && $tilbud_data_count > 0)
            {
                $koder = array(175 => '0xx', 112 => '001', 113 => '002', 114 => '003', 115 => '004', 116 => '005', 117 => '006', 118 => '007', 119 => '010', 120 => '011', 121 => '012', 122 => '013', 123 => '014', 124 => '015', 125 => '016', 126 => '017', 127 => '020', 128 => '021', 129 => '022', 130 => '023', 131 => '024', 132 => '025', 133 => '026', 134 => '027', 135 => '030', 136 => '031', 137 => '032', 138 => '033', 139 => '034', 140 => '035', 141 => '036', 142 => '037', 143 => '040', 144 => '041', 145 => '042', 146 => '043', 147 => '044', 148 => '045', 149 => '046', 150 => '047', 151 => '050', 152 => '051', 153 => '052', 154 => '053', 155 => '054', 156 => '055', 157 => '056', 158 => '057', 159 => '060', 160 => '061', 161 => '062', 162 => '063', 163 => '064', 164 => '065', 165 => '066', 166 => '067', 167 => '070', 168 => '071', 169 => '072', 170 => '073', 171 => '074', 172 => '075', 173 => '076', 174 => '077', 0 => '110', 1 => '111', 2 => '210', 3 => '211', 4 => '220', 5 => '221', 6 => '222', 7 => '310', 8 => '311', 9 => '320', 10 => '321', 11 => '322', 12 => '330', 13 => '331', 14 => '332', 15 => '333', 16 => '410', 17 => '411', 18 => '420', 19 => '421', 20 => '422', 21 => '430', 22 => '431', 23 => '432', 24 => '433', 25 => '440', 26 => '441', 27 => '442', 28 => '443', 29 => '444', 30 => '510', 31 => '511', 32 => '520', 33 => '521', 34 => '522', 35 => '530', 36 => '531', 37 => '532', 38 => '533', 39 => '540', 40 => '541', 41 => '542', 42 => '543', 43 => '544', 44 => '550', 45 => '551', 46 => '552', 47 => '553', 48 => '554', 49 => '555', 50 => '610', 51 => '611', 52 => '620', 53 => '621', 54 => '622', 55 => '630', 56 => '631', 57 => '632', 58 => '633', 59 => '640', 60 => '641', 61 => '642', 62 => '643', 63 => '644', 64 => '650', 65 => '651', 66 => '652', 67 => '653', 68 => '654', 69 => '655', 70 => '660', 71 => '661', 72 => '662', 73 => '663', 74 => '664', 75 => '665', 76 => '666', 77 => '710', 78 => '711', 79 => '720', 80 => '721', 81 => '722', 82 => '730', 83 => '731', 84 => '732', 85 => '733', 86 => '740', 87 => '741', 88 => '742', 89 => '743', 90 => '744', 91 => '750', 92 => '751', 93 => '752', 94 => '753', 95 => '754', 96 => '755', 97 => '760', 98 => '761', 99 => '762', 100 => '763', 101 => '764', 102 => '765', 103 => '766', 104 => '770', 105 => '771', 106 => '772', 107 => '773', 108 => '774', 109 => '775', 110 => '776', 111 => '777');
                $koder['xxx'] = '000';
                $data['date'] = $input['dato'];
            
                if(isset($input['hiddenCodes']))
                {
                    $table_counter = 0;
                    $ind = 0;
                    $stickerCounter = 1;
                    for ($i=0; $i < count($input['hiddenCodes']); $i++) 
                    {
                        foreach($tilbud_data as $index => $dbcode)
                        {
                                $val = (isset($dbcode->floortype)? $dbcode->floortype:'').'.'.(isset($dbcode->floorcode)? $dbcode->floorcode:'');
                                if($val == $input['hiddenCodes'][$i])
                                {
                                    if(in_array($input['hiddenCodes'][$i], $input['codes']))
                                    {
                                        $data['sticker'][$ind][$table_counter]['lokalerId'] = isset($dbcode->id)? $dbcode->id: '';
                                        $data['sticker'][$ind][$table_counter]['title'] = isset($dbcode->lokalebetegnelse)? $dbcode->lokalebetegnelse: '';
                                        $data['sticker'][$ind][$table_counter]['row_key'] = isset($dbcode->row_key)? $dbcode->row_key: '';
                                        $data['sticker'][$ind][$table_counter]['hverdag'] = isset($dbcode->hverdag)? $koder[$dbcode->hverdag]:'';
                                        $data['sticker'][$ind][$table_counter]['code'] = (isset($dbcode->floortype)? $dbcode->floortype:'').'.'.(isset($dbcode->floorcode)? $dbcode->floorcode:'');
                                        $data['sticker'][$ind][$table_counter]['lokalerDays'] = (isset($dbcode->lokalerDays)? json_decode($dbcode->lokalerDays, true):'');
                                        $data['sticker'][$ind][$table_counter]['stickerCounter'] = $stickerCounter;
                                        $stickerCounter++;

                                        if($table_counter == 4)
                                        {
                                            $ind++;
                                            $table_counter = 0;
                                        }
                                        else
                                        {
                                            $table_counter++;
                                        }
                                    }
                                    else
                                    {
                                        $stickerCounter++;
                                    }
                                }
                        }
                    }
                    // echo "<pre>";
                    // print_r($data);
                    // echo "</pre>";
                    // die();
                    if(isset($input['days']))
                    {
                        if(count($input['days']) > 0)
                        {
                            if(in_array(7, $input['days']))
                                $weekdays = 7;
                            else if(in_array(6, $input['days']))
                                $weekdays = 6;
                            else
                                $weekdays = 5;

                            // $data['ndays'] = 7;
                            for($wd = 0; $wd < $weekdays; $wd++)
                            {
                                if(isset($input['days'][$wd]))
                                    $data['days'][$wd] = $input['days'][$wd];
                                else
                                    $data['days'][$wd] = 'x';
                            }

                        }

                    }
                    // $data['days'] = $input['days'];
                }
                // echo "<pre>"; echo __FILE__; echo __LINE__; echo "<br/>"; print_r($input); echo "</pre>";
                // echo "<pre>"; echo __FILE__; echo __LINE__; echo "<br/>"; print_r($data); echo "</pre>";die;
                if($input['export'] != 0){
                    $checkboxValues = array();
                    $checkboxValues = explode(",",$input['checkbox_value']);
                    $getTilbud = DB::table('tilbud')->where('id','=',$input['id'])->first();
                    $tilbud_arr = json_decode($getTilbud->tilbudsData);
                    $save = array();
                    $data['ch_day'] = array();
                    if(isset($checkboxValues))
                    {
                        foreach($checkboxValues as $checkboxValue){
                            if(isset($checkboxValue))
                            {
                                $ch_value = explode(":",$checkboxValue);
                                $data['ch_day'][@$ch_value[0]] = @$ch_value[1];
                                $save[@$ch_value[0]]= @$ch_value[1];
                            }
                        }
                    }
                    $tilbud_arr->gemme = $save;
                    $json_tilbud_arr = json_encode($tilbud_arr);
                    // DB::table('tilbud')->where('id','=',$input['id'])->update(array('tilbudsdata'=>$json_tilbud_arr));
                    header("Cache-Control: ");// leave blank to avoid IE errors
                    header("Pragma: ");// leave blank to avoid IE errors
                    header("Content-type: application/octet-stream");
                    header("Content-Disposition: attachment; filename=tilbud.".date('dmY').".doc");
                }
                // echo "<pre>"; echo __FILE__; echo __LINE__; echo "<br/>"; print_r($data); echo "</pre>";die;
            }
            else{
                $data['sticker'] = [];
            }
        }
        else {
            $data['sticker'] = [];
        }
      
        $data['index'] = 0;
        $data['top'] = 0;
        $data['middle'] = 0;
        $data['bottom'] = 0;
        $data['export'] = $input['export'];
        

        if(isset($input['gemmes']) && !empty($input['gemmes']))
        {
            $gemmes = explode(',', $input['gemmes']);
            foreach($gemmes as $gemme){
              
                $data['gemmes'][] = $gemme;
            }
        }
        else
        {
            $data['gemmes'] = array();
        }
        // echo "<pre>";
        // print_r($data);
        // echo "</pre>";
        // die();


        return view('/dokumenter/tilbudstickerhtml2',["data"=>$data,'tilbud_id'=>$id]);
     
    }

    public function kopi($id,$offer_name=false)
    {  
        if ($this->isActive() == true) 
		{
    		echo $this->isActive();
		} 
		else 
		{ 
            if($this->isTilbud($id) && isset($id))
            {  
                
                    //Luqman Arshad code
                try 
                {    
                    DB::beginTransaction(); 
                       if($offer_name == true){
                        $offers = $offer_name;
                        }else{
                            $offers = 'NULL';
                        }
                    $fetchCompany =DB::table('companies')->join('users_companies','users_companies.company_id','=','companies.id')->where('users_companies.user_id','=',Auth::user()->id)->first(array('companies.*'));
                    $getTilbud = DB::table('tilbud')->where('id','=',$id)->where('company_id','=',$fetchCompany->id)->first();

                    if(count((array)$getTilbud) <= 0)
                    {
                        // return response('<h1>Unauthorized Access</h1>', 402);
                        abort(403, 'Unauthorized access.');
                    }
                    $create_tilbud = 0;

                    if($fetchCompany->member_ship == 'basis')
                    {
                        $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                        $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                        $tilbud_month_count = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                                                                ->where('tilbudRettet', '>', $month_start_datetime)
                                                                ->where('tilbudRettet', '<', $month_end_datetime)
                                                                ->count();
                        if($tilbud_month_count < Config::get('stripe.company_monthly_tilbud_limit'))
                        {
                            $create_tilbud = 1;
                        }
                        else
                        {
                            $verify_tilbud = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                            if(!empty($verify_tilbud))
                            {
                                // $verify_tilbud = current($verify_tilbud);
                                $create_tilbud = 1;
                                $verify_tilbud->single_pay = 1;
                            }
                        }
                        // $getTilbud->kundeid = 0;
                    }
                    elseif($fetchCompany->member_ship == 'pro')
                    {
                        $verify_tilbud = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                        if(!empty($verify_tilbud))
                        {
                            // $verify_tilbud = current($verify_tilbud);
                            $create_tilbud = 1;
                            // $verify_tilbud->single_pay = 1;
                        }
                        if(empty($getTilbud->kundeid))
                        {
                            $getTilbud->kundeid = 0;
                        }
                    }

                    if($create_tilbud == 0)
                    {
                        return Redirect::to('kunder/subscribe?e=1')
                                        ->with( 'company', $fetchCompany )
                                        ->with( 'user_email', Auth::user()->email )
                                        ->with( 'warning', 'You do not have any Subscription or Quota' );
                    }
                    $getTilbud_number = DB::table('tilbud')
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->orderBy('tilbud_number', 'desc')
                                            ->get();
                    $tilbud_number = $getTilbud_number[0]->tilbud_number + 1;
                    if(isset($getTilbud->tilbudsdata) && !empty($getTilbud->tilbudsdata))
                    {
                        $tilbudsdata = json_decode($getTilbud->tilbudsdata);
                    }
                    else 
                    {
                        $tilbudsdata = '';
                    }
                    DB::table('companies')
                        ->where('id','=',$fetchCompany->id)
                        ->update(array('tilbud_number' => $tilbud_number));
                    $getSkabelon = DB::table('skabeloner')
                                        ->where('titel','=',$id)
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->first();
                 
                
                    $lokalId = DB::table('tilbud')->insertGetId(array(
                                                                        'company_id' => $getTilbud->company_id,
                                                                        'kundeid' => $getTilbud->kundeid,
                                                                        'tilbudOprettet' => @$getTilbud->tilbudOprettet,
                                                                        'tilbudRettet' => @$getTilbud->tilbudRettet,
                                                                        'titel' => $getTilbud->titel.' (kopi)',
                                                                        'status' => $getTilbud->status,
                                                                        'tilbudsData' => @$getTilbud->tilbudsData,
                                                                        'tilbud_number' => $tilbud_number,
                                                                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:'',
                                                                        'kundeNewOrOld' => @$getTilbud->kundeNewOrOld,
                                                                        'ren_hverdag' => @$getTilbud->ren_hverdag,
                                                                        'dato' => @$getTilbud->dato,
                                                                        'opretcommentNote' => @$getTilbud->opretcommentNote,
                                                                        'timeloen' => @$getTilbud->timeloen,
                                                                        'materiale' => @$getTilbud->materiale,
                                                                        'loentillaeg' => @$getTilbud->loentillaeg,
                                                                        'medarbjeder' => @$getTilbud->medarbjeder,
                                                                        'aften' => @$getTilbud->aften,
                                                                        'nat' => @$getTilbud->nat,
                                                                        'weekend' => @$getTilbud->weekend,
                                                                        'helligdagstillaeg' => @$getTilbud->helligdagstillaeg,
                                                                        'lokaletypeValue' => @$getTilbud->lokaletypeValue,
                                                                        'extraAntalKvadratmeter' => @$getTilbud->extraAntalKvadratmeter,
                                                                        'extraKvadratmeterPris' => @$getTilbud->extraKvadratmeterPris,
                                                                        'extraTidsforbrug' => @$getTilbud->extraTidsforbrug,
                                                                        'extraTimepris' => @$getTilbud->extraTimepris,
                                                                        'extraHoved' => @$getTilbud->extraHoved,
                                                                        'extraHovedNote' => @$getTilbud->extraHovedNote,
                                                                        'extraKoersel' => @$getTilbud->extraKoersel,
                                                                        'extraKoerselNote' => @$getTilbud->extraKoerselNote,
                                                                        'extraRent' => @$getTilbud->extraRent,
                                                                        'extraRentNote' => @$getTilbud->extraRentNote,
                                                                        'extraOevrige' => @$getTilbud->extraOevrige,
                                                                        'extraOevrigeNote' => @$getTilbud->extraOevrigeNote,
                                                                        'extraPeriod' => @$getTilbud->extraPeriod,
                                                                        'extraPeriodNote' => @$getTilbud->extraPeriodNote,
                                                                        'extraTime' => @$getTilbud->extraTime,
                                                                        'extraTimeNote' => @$getTilbud->extraTimeNote,
                                                                        'extraWalking' => @$getTilbud->extraWalking,
                                                                        'extraWalkingNote' => @$getTilbud->extraWalkingNote,
                                                                        'calculatedtimeHour' => @$getTilbud->calculatedtimeHour,
                                                                        'calculatedtimeMin' => @$getTilbud->calculatedtimeMin,
                                                                        'timeBonusAften' => @$getTilbud->timeBonusAften,
                                                                        'timeBonusNat' => @$getTilbud->timeBonusNat,
                                                                        'timeBonusWeekend' => @$getTilbud->timeBonusWeekend,
                                                                        'calculatedprice' => @$getTilbud->calculatedprice,
                                                                        'skabelon' => @$getTilbud->skabelon,
                                                                        'dokumenterSorted' => @$getTilbud->dokumenterSorted,
                                                                        'dokumenterSorted_cus' => @$getTilbud->dokumenterSorted_cus,
                                                                        'old_template_selected' => @$getTilbud->old_template_selected,
                                                                        'new_template_selected' => @$getTilbud->new_template_selected,
                                                                        'dokumenterSorted_cus_smp_new' => @$getTilbud->dokumenterSorted_cus_smp_new,
                                                                        'priceNormal' => @$getTilbud->priceNormal,
                                                                        'priceVindueIndvendige' => @$getTilbud->priceVindueIndvendige,
                                                                        'priceVindueUdvendige' => @$getTilbud->priceVindueUdvendige,
                                                                        'priceVindueInterne' => @$getTilbud->priceVindueInterne,
                                                                        'priceVindueAfrensning' => @$getTilbud->priceVindueAfrensning,
                                                                        'priceVindueAndet' => @$getTilbud->priceVindueAndet,
                                                                        'priceGulv' => @$getTilbud->priceGulv,
                                                                        'submit' => @$getTilbud->submit,
                                                                        'extraVindueFortjeneste' => @$getTilbud->extraVindueFortjeneste,
                                                                        'extraVindueIndvendige' => @$getTilbud->extraVindueIndvendige,
                                                                        'extraVindueIndvendigecalculatedprice' => @$getTilbud->extraVindueIndvendigecalculatedprice,
                                                                        'extraVindueUdvendige' => @$getTilbud->extraVindueUdvendige,
                                                                        'extraVindueUdvendigecalculatedprice' => @$getTilbud->extraVindueUdvendigecalculatedprice,
                                                                        'extraVindueInterne' => @$getTilbud->extraVindueInterne,
                                                                        'extraVindueInternecalculatedprice' => @$getTilbud->extraVindueInternecalculatedprice,
                                                                        'extraVindueAfrensning' => @$getTilbud->extraVindueAfrensning,
                                                                        'extraVindueAfrensningcalculatedprice' => @$getTilbud->extraVindueAfrensningcalculatedprice,
                                                                        'extraVindueAndet' => @$getTilbud->extraVindueAndet,
                                                                        'extraVindueAndetcalculatedprice' => @$getTilbud->extraVindueAndetcalculatedprice,
                                                                        'extraGulvPolish' => @$getTilbud->extraGulvPolish,
                                                                        'extraGulvOliering' => @$getTilbud->extraGulvOliering,
                                                                        'extraGulvOpskuring' => @$getTilbud->extraGulvOpskuring,
                                                                        'extraGulvPolering' => @$getTilbud->extraGulvPolering,
                                                                        'extraGulvAfrensning' => @$getTilbud->extraGulvAfrensning,
                                                                        'extraGulvFortjeneste' => @$getTilbud->extraGulvFortjeneste,
                                                                        'calculatedpriceGulv' => @$getTilbud->calculatedpriceGulv,
                                                                        'txtLokalerId' => @$getTilbud->txtLokalerId,
                                                                        'txtLokalerValue' => @$getTilbud->txtLokalerValue,
                                                                        'defaultLokaleProcent' => @$getTilbud->defaultLokaleProcent,
                                                                        'need_lokalekode_val' => @$getTilbud->need_lokalekode_val,
                                                                        'extraHelligdagstillaeg' => @$getTilbud->extraHelligdagstillaeg,
                                                                        'extraHelligdagstillaegNote' => @$getTilbud->extraHelligdagstillaegNote,
                                                                        'indexregulering' => @$getTilbud->indexregulering,
                                                                        'hovedrengoring_type' => @$getTilbud->hovedrengoring_type,
                                                                        'extraAntalKvadratmeter1' => @$getTilbud->extraAntalKvadratmeter1,
                                                                        'extraKvadratmeterPris1' => @$getTilbud->extraKvadratmeterPris1,
                                                                        'extraFortjenesteHovedrengoring1' => @$getTilbud->extraFortjenesteHovedrengoring1,
                                                                        'extraCalculatedHovedrengoring1' => @$getTilbud->extraCalculatedHovedrengoring1,
                                                                        'txtLokalerId2' => @$getTilbud->txtLokalerId2,
                                                                        'txtProgramCode' => @$getTilbud->txtProgramCode,
                                                                        'defaultLokaleProgramCode' => @$getTilbud->defaultLokaleProgramCode,
                                                                        'basisydelse1_cb' => @$getTilbud->basisydelse1_cb,
                                                                        'basisydelse1_txt' => @$getTilbud->basisydelse1_txt,
                                                                        'basisydelse1_detail' => @$getTilbud->basisydelse1_detail,
                                                                        'basisydelse2_cb' => @$getTilbud->basisydelse2_cb,
                                                                        'basisydelse2_txt' => @$getTilbud->basisydelse2_txt,
                                                                        'basisydelse2_detail' => @$getTilbud->basisydelse2_detail,
                                                                        'basisydelse3_cb' => @$getTilbud->basisydelse3_cb,
                                                                        'basisydelse3_txt' => @$getTilbud->basisydelse3_txt,
                                                                        'basisydelse3_detail' => @$getTilbud->basisydelse3_detail,
                                                                        'offer_name' => $offers,
                                                                        'elektriker_cb' => @$getTilbud->elektriker_cb,
                                                                        'vvs_cb' => @$getTilbud->vvs_cb,  
                                                                        'kloak_service_cb' => @$getTilbud->kloak_service_cb, 
                                                                        'tomrer_cb' => @$getTilbud->tomrer_cb,  
                                                                        'ventilation_cb' => @$getTilbud->ventilation_cb, 
                                                                        'maler_cb' =>  @$getTilbud->maler_cb,  
                                                                        'murer_cb' =>  @$getTilbud->murer_cb, 
                                                                        'facaderensFliserens_cb' => @$getTilbud->facaderensFliserens_cb, 
                                                                        'glarmester_cb' => @$getTilbud->glarmester_cb,  
                                                                        'Porte_cb' => @$getTilbud->Porte_cb, 
                                                                        'gulve_cb' =>  @$getTilbud->gulve_cb, 
                                                                        'rengoring_cb' =>  @$getTilbud->rengoring_cb, 
                                                                        'Vicevrt_cb' =>  @$getTilbud->Vicevrt_cb,
                                                                        'materialer_cb' =>  @$getTilbud->materialer_cb
                                                                    )); 
                    DB::table('skabeloner')->insert(array(
                                                            'company_id' => (!empty($getSkabelon->company_id)?$getSkabelon->company_id:$fetchCompany->id),
                                                            'dato' => $getSkabelon->dato,
                                                            'titel' => $lokalId,
                                                            'indhold' => $getSkabelon->indhold,
                                                            'template' => $getSkabelon->template,
                                                            'custom_template' => $getSkabelon->custom_template,
                                                            'assign' => $getSkabelon->assign,
                                                            'relation' => $getSkabelon->relation,
                                                            'type' => $getSkabelon->type,
                                                            
                                                        ));
                    
                    $getTilbudDetails = DB::table('tilbud_details')
                                            ->where('tilbud_id','=',$id)
                                            ->get();
                    
                    foreach($getTilbudDetails as $getTilbudDetail)
                    {
                        DB::table('tilbud_details')->insert(array(
                            'tilbud_id' => @$lokalId,
                            'company_id' => $fetchCompany->id,
                            'tilbud_temp_id' => @$getTilbudDetail->tilbud_temp_id,
                            'row_index' => @$getTilbudDetail->row_index,
                            'row_key' => @$getTilbudDetail->row_key,
                            'lokalebetegnelse' => @$getTilbudDetail->lokalebetegnelse,
                            'lokalebetegnelse_trans' => @$getTilbudDetail->lokalebetegnelse_trans,
                            'lokaletype' => @$getTilbudDetail->lokaletype,
                            'kvm' => @$getTilbudDetail->kvm,
                            'hverdag' => @$getTilbudDetail->hverdag,
                            'procent' => @$getTilbudDetail->procent,
                            'floortype' => @$getTilbudDetail->floortype,
                            'floorcode' => @$getTilbudDetail->floorcode,
                            'bemaerkning' => @$getTilbudDetail->bemaerkning,
                            'bemaerkning_trans' => @$getTilbudDetail->bemaerkning_trans,
                            'sideskift_val' => @$getTilbudDetail->sideskift_val,
                            'sideskift' => @$getTilbudDetail->sideskift,
                            'lokalerDays' => @$getTilbudDetail->lokalerDays,
                        ));
                    }
                    
                    DB::commit();
                    if(isset($verify_tilbud->single_pay) &&  $verify_tilbud->single_pay == 1)
                    {
                        $tilbud_counter = $verify_tilbud->usubs_tilbud_create - 1;
                        $filter = array( "usubs_tilbud_create" => $tilbud_counter );
                        
                        if($tilbud_counter == 0 && $verify_tilbud->usubs_kunde_create == 0 && $verify_tilbud->usubs_dokument_create == 0 && $verify_tilbud->usubs_skabelon_create == 0)
                            $filter['usubs_active'] = 0;
                        
                        $ipAddress = $this->get_client_ip();

                        $log_data = array(
                            'ip_address' => $ipAddress,
                            'log_date' => date('Y-m-d H:i:s'),
                            'log_by' => Auth::user()->id,
                            'description' => 'Create kopi of tilbud'  
                        );
                        $insert_log = DB::table('tbl_log')->insertGetId($log_data);
                        $update = DB::table('users_subscription')
                                        ->where('users_subscription.id', '=', $verify_tilbud->id)
                                        ->update($filter);  
                                        
                    }
                    
                    return Redirect::to('/tilbud')->with('message','Dit tilbud er nu kopieret.');
                }
                catch(\Exception $e)
                {
                    $myretval = "0__Exception__55__IAJTC__".time().$e->getMessage();
                    Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                    DB::rollBack(); 
                    return $myretval;
                }
            }
        }
    }

}

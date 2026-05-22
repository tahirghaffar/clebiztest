<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Config;
use Redirect;
use Session;
use DateTime;
use stdClass;
use PHPHtmlParser\Dom;
// use Input;


use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ImpAjaxtilbudController extends Controller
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

    public function readHtml2(Request $request)
    {
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
         
        $skabelons = DB::table('skabeloner')
                        // ->where('titel','=',@$id)
                        ->where('type','=',3)
                        // ->where('company_id','=',@$fetchCompany->id)
                        ->orderby('id','ASC')
                        ->get();
        echo '<table border="1">';
        foreach($skabelons as $skabelon)
        {
            
                echo '<tr>';
                    echo '<td>';
                    echo $skabelon->id;
                    echo '</td>';
                    echo '<td>';
                    echo $skabelon->titel;
                    echo '</td>';
                echo '</tr>';
        }
        echo '</table>'; 
    }

    public function readHtml(Request $request, $id=0, $titel = '')
    {
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
         
        $skabelons = DB::table('skabeloner');
                        if(isset($titel) && $titel != '')
                        {
                            $skabelons = $skabelons->where('titel','=',@$id);
                        }
                        if(isset($id) && $id > 0)
                        {
                            $skabelons = $skabelons->where('id','=',@$id);
                        }
                        $skabelons = $skabelons->where('company_id','!=', 0);
                        $skabelons = $skabelons->where('type','=',3);
                        $skabelons = $skabelons->orderby('id','ASC');
                        // $skabelons = $skabelons->limit(10);
                        // $skabelons = $skabelons->get();
                        $skabelons = $skabelons->first();
        $arr = array();

        $arr = json_decode($skabelons->indhold, true, 9);
        // echo "<pre>";
        // print_r($arr);
        // echo "</pre>";
        // die();
        echo '<table border="1" style="width: 100%;">';
        $records = [];
        foreach($skabelons as $i=>$skabelon)
        {
            $data = json_decode($skabelon->indhold, true, 9 );     
            if(isset($data['contentService']) && !empty($data['contentService']) && $data['contentService'] != NULL && $data['contentService'] != '')
            {
                $contentService = $this->okonomi($data['contentService']);
                $contentEservice = $this->serviceAftale($data['contentEservice']);

                // $records[$i]['id'] = $skabelon->id;
                // $records[$i]['titel'] = $skabelon->titel;
                // $records[$i]['company_id'] = $skabelon->company_id;
                // $records[$i]['contentService1'] = $contentService['table_data1'];
                // $records[$i]['contentService2'] = $contentService['table_data2'];
                // $records[$i]['contentEservice'] = $contentEservice;
                
                $contentService = $this->okonomi($data['contentService']);
                echo '<tr>';
                    echo '<td rowspan="2">';
                    echo $skabelon->id;
                    echo '</td>';
                    echo '<td rowspan="2">';
                    echo $skabelon->titel;
                    echo '</td>';
                    echo '<td rowspan="2">';
                    echo $skabelon->company_id;
                    echo '</td>';
                    echo '<td>';
                    echo @$contentService['table_data1'];
                    echo '</td>';
                    echo '<td rowspan="2">';
                    echo @$contentEservice;
                    echo '</td>';
                echo '</tr>';
                echo '<tr>';
                echo '<td>';
                echo @$contentService['table_data2'];
                echo '</td>';
                echo '</tr>';
            }
            else
            {
                // $records[$i]['id'] = $skabelon->id;
                // $records[$i]['titel'] = $skabelon->titel;
                // $records[$i]['company_id'] = $skabelon->company_id;
                // $records[$i]['contentService1'] = '';
                // $records[$i]['contentService2'] = '';
                // $records[$i]['contentEservice'] = '';
                echo '<tr>';
                    echo '<td>';
                    echo $skabelon->id;
                    echo '</td>';
                    echo '<td>';
                    echo $skabelon->titel;
                    echo '</td>';
                    echo '<td>';
                    echo $skabelon->company_id;
                    echo '</td>';
                    echo '<td>';
                    echo '&nbsp;';
                    echo '</td>';
                    echo '<td>';
                    echo '&nbsp;';
                    echo '</td>';
                echo '</tr>';

            }
            
        }
        echo '</table>'; 

        // return view('readhtml', ['records' => @$records]);
    }

    public function readedHtml(Request $request)
    {
        try
        {
            $input = array();
            $input = @$request->post();
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
             
            $skabelon = DB::table('skabeloner')
                            ->where('id','=',@$input['offerId'])
                            // ->where('company_id','=',@$fetchCompany->id)
                            ->orderby('id','ASC')
                            ->first();
            // $data = [];
            // $data = json_decode($skabelon->indhold);
            $data = array();
            $data = json_decode($skabelon->indhold, true, 9 );
            
            $contentService = $this->gaveIdsToOkonomi($data['contentService']);
            $contentService = $this->gaveIdsToOkonomi2($contentService);
            $contentEservice = $this->gaveIdsToServiceAftale($data['contentEservice']);
            
            $data['contentService'] = str_replace("\\\"", "\"", $contentService);
            $data['contentEservice'] = str_replace("\\\"", "\"", $contentEservice);
            $json_data = '';
            $json_data = json_encode($data);

            DB::table('skabeloner')
                ->where('id','=',@$input['offerId'])
                ->update(array(
                                'indhold' => @$json_data                  
                                )); 
            return 1;
        }
        catch(\Exception $e)
        {
            
            return 0;
        }

        // $data_json = json_encode($data);
        // echo $data_json;
        

        // $data['contentService'] = $contentService;
        // $data['contentEservice'] = $contentEservice;
        // echo "<pre>";
        // print_r($contentService);
        // echo "</pre>"; 
        // $contentService = $data['contentService'];
        // $contentEservice = $data['contentEservice'];
        // echo '<table>';
        // echo '<tr>';
        // echo '<td>'.$skabelon->id.'</td>';
        // echo '<td>'.$skabelon->titel.'</td>';
        // echo '<td>'.$contentService.'</td>';
        // echo '<td>'.$contentEservice.'</td>';
        // echo '</tr>';
        // echo '</table>';
    }

    public function readHtmlLimited(Request $request, $limit=0, $pageno=0)
    {
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
        $skabelons_counter = DB::table('skabeloner');
                        $skabelons_counter = $skabelons_counter->leftJoin('tilbud','skabeloner.titel', 'tilbud.id');
                        if(isset($titel) && $titel != '')
                        {
                            $skabelons_counter = $skabelons_counter->where('skabeloner.titel','=',@$id);
                        }
                        if(isset($id) && $id > 0)
                        {
                            $skabelons_counter = $skabelons_counter->where('skabeloner.id','=',@$id);
                        }
                        $skabelons_counter = $skabelons_counter->where('skabeloner.company_id','!=', 0);
                        $skabelons_counter = $skabelons_counter->where('skabeloner.type','=',3);
                        $skabelons_counter = $skabelons_counter->orderby('skabeloner.id','DESC');
                        $skabelons_counter = $skabelons_counter->count();
        $i=1;
        $num=0;
        // $paginationArr = [];
        // echo $skabelons_counter;
        // echo "<br>";
        $previous_link ='';
        $next_link =''; 
        for($i_c=0; $i_c<=$skabelons_counter; $i_c=$i_c+50)
        {
            if($i_c == 0)
            {
                $previous = 0;
                $next = 50;
                $paginationArr[$num]['page_no'] = $num;
                $paginationArr[$num]['previous'] = '';
                $paginationArr[$num]['next'] = 50;
                $previouspage = $pageno-1;
                $nextpage = $pageno+1;
                $previous_link = '';
                $next_link = 50;
            }
            else
            {
                $previous = $previous+50;
                $next = $next+50;
                $paginationArr[$num]['page_no'] = $num;
                $paginationArr[$num]['previous'] = $previous;
                $previouspage = $pageno-1;
                $nextpage = $pageno+1;
                $previous_link = $previous;
                if($next >= $skabelons_counter)
                {
                    $paginationArr[$num]['next'] = '';   
                    $next_link = '';
                }
                else
                {
                    $paginationArr[$num]['next'] = $next;
                    $next_link = $next;   
                }
            }
            // echo $paginationArr[$num]['page_no'].' ==== '.$paginationArr[$num]['previous'].' ==== '.$paginationArr[$num]['next'].'<br>';
            $num++;
            $i++;
        }
        // echo "<pre>";
        // print_r($paginationArr);
        // echo "</pre>";
        // die();
        $skabelons = DB::table('skabeloner');
                        $skabelons = $skabelons->leftJoin('tilbud','skabeloner.titel', 'tilbud.id');
                        if(isset($titel) && $titel != '')
                        {
                            $skabelons = $skabelons->where('skabeloner.titel','=',@$id);
                        }
                        if(isset($id) && $id > 0)
                        {
                            $skabelons = $skabelons->where('skabeloner.id','=',@$id);
                        }
                        $skabelons = $skabelons->where('skabeloner.company_id','!=', 0);
                        $skabelons = $skabelons->where('skabeloner.type','=',3);
                        $skabelons = $skabelons->orderby('skabeloner.id','DESC');
                        $skabelons = $skabelons->offset($limit);
                        $skabelons = $skabelons->limit(50);
                        $skabelons = $skabelons->get(['skabeloner.*',
                                                    'tilbud.tilbudOprettet',
                                                    'tilbud.tilbudRettet']);

        $records = [];
        $sr = $limit;
        foreach($skabelons as $i=>$skabelon)
        {
            $sr++;
            $data = json_decode($skabelon->indhold, true, 9 );     
            if(isset($data['contentService']) && !empty($data['contentService']) && $data['contentService'] != NULL && $data['contentService'] != '')
            {
                $contentService = $this->okonomi($data['contentService']);
                $contentEservice = $this->serviceAftale($data['contentEservice']);

                $records[$i]['sr'] = $sr;
                $records[$i]['id'] = $skabelon->id;
                $records[$i]['titel'] = $skabelon->titel;
                $records[$i]['company_id'] = $skabelon->company_id;
                $records[$i]['tilbudOprettet'] = date("j/n - Y",$skabelon->tilbudOprettet);
                $records[$i]['tilbudRettet'] = date("j/n - Y H:i:s",$skabelon->tilbudRettet);
                $records[$i]['contentService1'] = $contentService['table_data1'];
                $records[$i]['contentService2'] = $contentService['table_data2'];
                $records[$i]['contentEservice'] = $contentEservice;
            }
            else
            {
                $records[$i]['sr'] = $sr;
                $records[$i]['id'] = $skabelon->id;
                $records[$i]['titel'] = $skabelon->titel;
                $records[$i]['company_id'] = $skabelon->company_id;
                $records[$i]['tilbudOprettet'] = date("j/n - Y",$skabelon->tilbudOprettet);
                $records[$i]['tilbudRettet'] = date("j/n - Y H:i:s",$skabelon->tilbudRettet);
                $records[$i]['contentService1'] = '';
                $records[$i]['contentService2'] = '';
                $records[$i]['contentEservice'] = '';
            }
            
        }

        $previous = $limit-50;
        $limit = $limit + 50;

        return view('readhtml', ['records' => @$records, 
                                'limit' => @$limit, 
                                'previous' => $previous, 
                                'totalcounter' => $skabelons_counter,
                                'paginations' => $paginationArr,
                                'pageno' => $pageno,
                                'previouspage' => $previouspage,
                                'nextpage' => $nextpage,
                                'previous_link' => $previous_link,
                                'next_link' => $next_link]);
    }

    public function okonomi($data)
    {
        // $dom = new Dom;
        // $dom->loadStr($data);
        // $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('span')[0];
        // $table2 = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('span')[0];
        // $tag = @$table->getTag();
        // return $table->outerHtml.'<br><br>'.$table2->outerHtml;

        $dom = new Dom;
        $dom->loadStr($data);

        // $table2 = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6];
        // // ->find('span')[1];
        // // ->find('span')[0];

        // echo $table2->outerHtml;
        // die();
        if($dom->find('table')[0])
        {
            if($dom->find('table')[0]->find('td')[1])
            {
                if($dom->find('table')[0]->find('td')[1]->find('table')[0])
                {
                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3])
                    {
                        if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1])
                        {
                            if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0])
                            {

                                if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('u')[0])
                                {
                                    $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('u')[0];
                                    $tag = @$table->getTag();
                                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('u')[0]->find('span')[0])
                                    {
                                        $table_found = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('u')[0]->find('span')[0];
                                        $table_data1 = $table_found->getAttribute('id');
                                    }
                                    else
                                    {
                                        $table_data1 = $table->outerHtml;
                                    }
                                    // $table_data1 = $table->outerHtml;
                                    // .'<br><br>'.$table2->outerHtml;
                                }
                                else
                                if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('span')[0])
                                {
                                    $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('span')[0];
                                    $tag = @$table->getTag();
                                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('span')[0]->find('span')[0])
                                    {
                                        $table_found = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('span')[0]->find('span')[0];
                                        $table_data1 = $table_found->getAttribute('id');
                                        // $table_data1 = '333 ==== '.$table_found->innerHtml;
                                    }
                                    else
                                    {
                                        $table_data1 = $table->outerHtml;
                                    }
                                }
                                else 
                                {
                                    $table_data1 = 'Error';   
                                }
                            }
                            else
                            {
                                $table_data1 = 'Error 111';
                            }
                        }
                        else
                        {
                            $table_data1 = 'Error 222';
                        }
                    }
                    else
                    {
                        $table_data1 = 'Error 333';
                    }
                }
                else
                {
                    $table_data1 = 'Error 444';
                }
            }
            else
            {
                $table_data1 = 'Error 555';
            }
        }
        else
        {
            $table_data1 = 'Error 666';
        }

        if($dom->find('table')[0])
        {
            if($dom->find('table')[0]->find('td')[1])
            {
                if($dom->find('table')[0]->find('td')[1]->find('table')[0])
                {
                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6])
                    {
                        if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1])
                        {
                            if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0])
                            {
                                if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('u')[0])
                                {
                                    $table2 = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('u')[0];
                                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('u')[0]->find('span')[0])
                                    {
                                         $table2_found = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('u')[0]->find('span')[0];
                                        $table_data2 = $table2_found->getAttribute('id');
                                    }
                                    else
                                    {
                                        $table_data2 = $table2->outerHtml;
                                    }
                                }
                                else if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('span')[0])
                                {
                                    $table2 = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('span')[0];
                                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('span')[0]->find('span')[0])
                                    {
                                        $table2_found = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('span')[0]->find('span')[0];
                                        $table_data2 = $table2_found->getAttribute('id');
                                    }
                                    else
                                    {
                                        $table_data2 = $table2->outerHtml;
                                    }
                                }
                                else 
                                {
                                    $table_data2 = 'Error2';   
                                }
                            }
                            else
                            {
                                $table_data2 = 'Error2 111';
                            }
                        }
                        else
                        {
                            $table_data2 = 'Error2 222';
                        }
                    }
                    else
                    {
                        $table_data2 = 'Error2 333';
                    }
                }
                else
                {
                    $table_data2 = 'Error2 444';
                }
            }
            else
            {
                $table_data2 = 'Error2 555';
            }
        }
        else
        {
            $table_data2 = 'Error2 666';
        }
        $data = [];
        $data['table_data1'] = $table_data1;
        $data['table_data2'] = $table_data2;
        return $data;

    }

    public function serviceAftale($data)
    {
        $dom = new Dom;
        $dom->loadStr($data);
        if($dom->find('table')[0])
        {
            if($dom->find('table')[0]->find('td')[1])
            {
                if($dom->find('table')[0]->find('td')[1]->find('table')[0])
                {
                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11])
                    {
                        $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11];
                        $tag = $table->getTag();
                        
                        if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11]->find('div')[1])
                        {
                            $table_found = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11]->find('div')[1];
                            if($table_found->getAttribute('id') == 'basisydelse')
                            {
                                return $table_found->getAttribute('id');
                            }
                            else
                            {
                                return $table->innerHtml;       
                            }
                     
                        }
                        else
                        {
                            return $table->innerHtml;
                        }
                    }
                    else
                    {
                        return 'Error3 111';
                    }
                }
                else
                {
                    return 'Error3 222';
                }
            }
            else
            {
                return 'Error3 333';
            }
        }
        else
        {
            return 'Error3 444';
        }
    }

    /*public function readHtml(Request $request, $id)
    {
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
         
        $skabelon = DB::table('skabeloner')
                        ->where('titel','=',@$id)
                        ->where('company_id','=',@$fetchCompany->id)
                        ->orderby('id','ASC')
                        ->first();
        $data = array();
        $data = json_decode($skabelon->indhold, true, 9 );
        
        $contentService = $this->gaveIdsToOkonomi($data['contentService']);
        $contentEservice = $this->gaveIdsToServiceAftale($data['contentEservice']);
        
        // $contentService = $data['contentService'];
        // $contentEservice = $data['contentEservice'];
        echo '<table>';
        echo '<tr>';
        echo '<td>'.$skabelon->id.'</td>';
        echo '<td>'.$skabelon->titel.'</td>';
        echo '<td>'.$contentService.'</td>';
        echo '<td>'.$contentEservice.'</td>';
        echo '</tr>';
        echo '</table>';
        
    }*/

    public function gaveIdsToOkonomi($data)
    {
        $dom = new Dom;
        $dom->loadStr($data);
        if($dom->find('table')[0])
        {
            if($dom->find('table')[0]->find('td')[1])
            {
                if($dom->find('table')[0]->find('td')[1]->find('table')[0])
                {
                    if($table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3])
                    {    
                        if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1])
                        {
                            if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0])
                            {    
                                if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('span')[0])
                                {
                                    $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('span')[0];
                                    $tag = $table->getTag();
                                    $arr = [];
                                    $arr = explode('DKK', $table->firstChild()->innerHtml);
                                    $replace_text =  $arr[0].'<span id="smp_okonomi2">DKK '.trim($arr[1]).'</span';
                                    $table->firstChild()->setText($replace_text);
                                }
                                else if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('u')[0])
                                {
                                    $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[3]->find('span')[1]->find('span')[0]->find('u')[0];
                                    $tag = $table->getTag();
                                    $arr = [];
                                    $arr = explode('DKK', $table->firstChild()->innerHtml);
                                    $replace_text =  $arr[0].'<span id="smp_okonomi2">DKK '.trim($arr[1]).'</span';
                                    $table->firstChild()->setText($replace_text);
                                }
                            }
                        }
                    }
                }
            }
        }
        return $dom;
    }

    public function gaveIdsToOkonomi2($data)
    {
        $dom = new Dom;
        $dom->loadStr($data);
        if($dom->find('table')[0])
        {
            if($dom->find('table')[0]->find('td')[1])
            {
                if($dom->find('table')[0]->find('td')[1]->find('table')[0])
                {
                    if($table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6])
                    {    
                        if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1])
                        {
                            if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0])
                            {    
                                if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('span')[0])
                                {
                                    $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('span')[0];
                                    $tag = $table->getTag();
                                    $arr = [];
                                    $arr = explode('DKK', $table->firstChild()->innerHtml);
                                    $replace_text =  $arr[0].'<span id="smp_okonomi3">DKK '.trim($arr[1]).'</span';
                                    $table->firstChild()->setText($replace_text);
                                }
                                else if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('u')[0])
                                {
                                    $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[6]->find('span')[1]->find('span')[0]->find('u')[0];
                                    $tag = $table->getTag();
                                    $arr = [];
                                    $arr = explode('DKK', $table->firstChild()->innerHtml);
                                    $replace_text =  $arr[0].'<span id="smp_okonomi3">DKK '.trim($arr[1]).'</span';
                                    $table->firstChild()->setText($replace_text);
                                }
                            }
                        }
                    }
                }
            }
        }
        return $dom;
    }

    public function gaveIdsToServiceAftale($data)
    {

        $dom = new Dom;
        $dom->loadStr($data);
        if($dom->find('table')[0])
        {
            if($dom->find('table')[0]->find('td')[1])
            {
                if($dom->find('table')[0]->find('td')[1]->find('table')[0])
                {
                    if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11])
                    {
                        if($dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11]->find('div')[0])
                        {
                            $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11]->find('div')[0]; 
                            $tag = $table->getTag();
          
                            $record = $table->innerHTML;
                            $table->delete();
                            unset($table);
                            $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11]->find('div')[0]; 
                            $tag = $table->getTag();
                            $table->delete();
                            unset($table);
                            $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11];
                            $arr = [];
                            $arr = explode('DKK', $record);
                            $arr2 = [];
                            $arr2 = explode('&nbsp;', $arr[1]);
                            if(empty($arr2[1]))
                            {
                                $replace_text = '<div id="totalPrice" style="color:#333333; font-family:Gothambook; font-size:12px; display: inline; float: left;">DKK '.$arr2[0].'</div></div><div id="basisydelse" style="color:#333333; font-family:Gothambook; font-size:12px; display: inline; float: left; margin-left: 5px;">(Basisydelse 1)</div><div style="height:7px">&nbsp;</div>';
                            }
                            else
                            {
                                $replace_text =  '<div id="totalPrice" style="color:#333333; font-family:Gothambook; font-size:12px; display: inline; float: left;">DKK '.$arr2[0].'</div></div><div id="basisydelse" style="color:#333333; font-family:Gothambook; font-size:12px; display: inline; float: left; margin-left: 5px;">(Basisydelse 1)</div><div style="height:7px">&nbsp;</div>';
                            }
                            $table->firstChild()->setText($replace_text);
                            
                        }
                        
                    }
                }
            }   
        }
        return $dom; 
    }

    /*$dom = new Dom;
        $dom->loadStr($data);
        $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11]->find('div')[0];
        // $table = $dom->find('table')[0]->find('td')[1]->find('table')[0]->find('td')[11];
        $tag = $table->getTag();
        // $tag->setAttribute('id', '');
        // $tag->setAttribute('style', '');
        // $apend_text = '<div id="totalPrice" style="color:#333333; font-family:Gothambook; font-size:12px; display: inline; float: left;">'.$table->firstChild()->innerHtml.'</div><div id="basisydelse" style="color:#333333; font-family:Gothambook; font-size:12px; display: inline; float: left; margin-left: 5px;">(Basisydelse 1)</div>';
        $apend_text = '<div>iiiiiiiiiii</div>';
        $table->firstChild()->setText($apend_text);
        return $dom;*/

    public function retnew($id)
    {
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            if($this->isTilbud($id) && isset($id))
            { 
                $fetchCompany = array();
                $fetchCompany = $this->fetchCompany();
                // $check_tilbud_counter = DB::table('tilbud_foredit')
                //                             ->where('id','=',$id)
                //                             ->where('company_id', $fetchCompany->id)
                //                             ->count();
                // if($check_tilbud_counter <= 0)
                // {
                $previous_date = date('Y-m-d', strtotime(' -2 day')); 
                // $foredit_id = time();
                // echo 'Time ==== '.date('Y-m-d H:i:s', time()).'<br><br>';
                // echo "Date == ".$previous_date.'<br><br>';
                $tilbud_data_foredit = DB::table('tilbud_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_details_data_foredit = DB::table('tilbud_details_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_skabeloner_foredit_foredit = DB::table('skabeloner_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                // echo "<pre>";
                // print_r($tilbud_shift_data);
                // echo "</pre>";
                // die();
                //     DB::table('tilbud_foredit')->where('id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                //     DB::table('tilbud_details_foredit')->where('tilbud_id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                    $tilbud_shift = []; 
                    $tilbud_details_shift = [];
                    $tilbud_shift = DB::table('tilbud')->where('id','=', @$id)->where('company_id', $fetchCompany->id)->first();
                    $tilbud_data = DB::table('tilbud')->select('*')->where('id','=', @$id)->where('company_id', $fetchCompany->id)->first();  
                    $tilbud_shift = json_decode(json_encode($tilbud_shift), true); 
                    $tilbud_shift['company_id'] = @$tilbud_shift['company_id'] > 0 ? @$tilbud_shift['company_id'] : @$fetchCompany->id;
                    // $tilbud_shift['foredit_id'] = $foredit_id;
                    $foredit_id = DB::table('tilbud_foredit')->insertGetId($tilbud_shift); 
 
                    $tilbud_details_shift=DB::table('tilbud_details')->where('tilbud_id','=', @$id)->get(); 
                    $tilbud_details_shift = json_decode(json_encode($tilbud_details_shift), true);
                    foreach($tilbud_details_shift as $tilbud_detail_shift)
                    {
                        $tilbud_detail_shift['company_id'] = $tilbud_detail_shift['company_id'] > 0 ? $tilbud_detail_shift['company_id'] : $fetchCompany->id;
                        $tilbud_shift['company_id'] = $tilbud_shift['company_id'] > 0 ? $tilbud_shift['company_id'] : $fetchCompany->id;
                        unset($tilbud_detail_shift['id']);
                        $tilbud_detail_shift['foredit_id'] = $foredit_id;
                        DB::table('tilbud_details_foredit')->insert($tilbud_detail_shift);
                    } 
                // echo '$foredit_id ===== '.$foredit_id;
                // die();
                // }
                // date_default_timezone_set('Europe/Copenhagen');
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'setting_payment',
                                                'companies.setting_lokaletypes',
                                                'setting_lokaletypes_programcode',
                                                'companies.c_modul_translate',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'
                                            ));
                // echo "<pre>";
                // print_r($fetchCompany);                            
                // echo "</pre>";
                // die();
                $paid_translation = [];
                $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
                $paid_new_feature = [];
                $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
                $paid_basisydelse = [];
                $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                $trans_check = @$fetchCompany->c_modul_translate;
                $tilbud = DB::table('tilbud_foredit')
                            ->where('company_id','=', @$fetchCompany->id)
                            ->where('foredit_id','=',$foredit_id)
                            ->where('id','=', @$id)
                            ->first();
                if(count((array)$tilbud) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                // $data = json_decode(@$tilbud->tilbudsData);
                $data = array();
                $data = $tilbud;
                $lokalerTotal_count = DB::table('tilbud_details_foredit')
                                            ->where('foredit_id','=',$foredit_id)
                                            ->where('tilbud_id','=', @$id)
                                            ->where('company_id','=', @$fetchCompany->id)
                                            ->where('row_key','<>', 'lokaltid')
                                            ->orderBy('row_index', 'ASC')
                                            ->count();

                $lokalerTotal = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->where('row_key','<>', 'lokaltid')
                                        ->orderBy('row_index', 'ASC')
                                        ->get();
                
                $lokalerIndex = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->orderBy('row_index', 'DESC')
                                        ->first();   

                $defaultLokaleTypes = array();
                $defaultLokaleTypes2 = array();
                $defaultLokaleTypes_type = array();
                $defaultLokaleTypes2_type2 = array();
                // echo "<pre>";
                // print_r(json_decode($data->defaultLokaleProcent, true));
                // echo "</pre>";
                // die();
                if(@$fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];
                    if(count($setting_lokaletypes) > 0)
                    {
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $defaultLokaleTypes[$index] = $setting_lokaletype;
                            $defaultLokaleTypes_type[$index] = 'g';
                        }
                    }
                    if(isset($data->defaultLokaleProcent) && $data->defaultLokaleProcent != '')
                    { 
                        $defaultLokaleProcent = [];
                        $defaultLokaleProcent = json_decode($data->defaultLokaleProcent, true);
                        if(is_array($defaultLokaleProcent) > 0)
                        {
                            foreach($defaultLokaleProcent AS $index=>$setting_lokaletype)
                            {
                                $defaultLokaleTypes[$index] = @$setting_lokaletype;
                                $defaultLokaleTypes_type[$index] = 'l';
                            }
                        }
                    }
                    
                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $defaultLokaleTypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $defaultLokaleTypes2_type2[$index_programcode] = 'g';
                            }
                        }
                    }
                    if(isset($data->defaultLokaleProgramCode) && $data->defaultLokaleProgramCode != '')
                    {
                        $defaultLokaleProgramCode = [];
                        $defaultLokaleProgramCode = json_decode($data->defaultLokaleProgramCode, true);
                        if(is_array($defaultLokaleProgramCode) > 0)
                        {
                            foreach($defaultLokaleProgramCode AS $index=>$setting_lokaletypeProgramCode)
                            {
                                $defaultLokaleTypes2[$index] = @$setting_lokaletypeProgramCode;
                                $defaultLokaleTypes2_type2[$index] = 'l';
                            }
                        }
                    }
                    
                }



                $kunder = DB::table('kunder')
                            ->where('company_id','=',   @$fetchCompany->id)
                            ->where('deaktiveret','=',0)
                            ->where('id', '=', @$tilbud->kundeid)
                            ->get();
                $koder = array(175 => '0xx',
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777');
                
                $koder_reverse = array('0xx' => 175,
                                '001' => 112,
                                '002' => 113,
                                '003' => 114,
                                '004' => 115,
                                '005' => 116,
                                '006' => 117,
                                '007' => 118,
                                '010' => 119,
                                '011' => 120,
                                '012' => 121,
                                '013' => 122,
                                '014' => 123,
                                '015' => 124,
                                '016' => 125,
                                '017' => 126,
                                '020' => 127,
                                '021' => 128,
                                '022' => 129,
                                '023' => 130,
                                '024' => 131,
                                '025' => 132,
                                '026' => 133,
                                '027' => 134,
                                '030' => 135,
                                '031' => 136,
                                '032' => 137,
                                '033' => 138,
                                '034' => 139,
                                '035' => 140,
                                '036' => 141,
                                '037' => 142,
                                '040' => 143,
                                '041' => 144,
                                '042' => 145,
                                '043' => 146,
                                '044' => 147,
                                '045' => 148,
                                '046' => 149,
                                '047' => 150,
                                '050' => 151,
                                '051' => 152,
                                '052' => 153,
                                '053' => 154,
                                '054' => 155,
                                '055' => 156,
                                '056' => 157,
                                '057' => 158,
                                '060' => 159,
                                '061' => 160,
                                '062' => 161,
                                '063' => 162,
                                '064' => 163,
                                '065' => 164,
                                '066' => 165,
                                '067' => 166,
                                '070' => 167,
                                '071' => 168,
                                '072' => 169,
                                '073' => 170,
                                '074' => 171,
                                '075' => 172,
                                '076' => 173,
                                '077' => 174,
                                '110' => 0,
                                '111' => 1,
                                '210' => 2,
                                '211' => 3,
                                '220' => 4,
                                '221' => 5,
                                '222' => 6,
                                '310' => 7,
                                '311' => 8,
                                '320' => 9,
                                '321' => 10,
                                '322' => 11,
                                '330' => 12,
                                '331' => 13,
                                '332' => 14,
                                '333' => 15,
                                '410' => 16,
                                '411' => 17,
                                '420' => 18,
                                '421' => 19,
                                '422' => 20,
                                '430' => 21,
                                '431' => 22,
                                '432' => 23,
                                '433' => 24,
                                '440' => 25,
                                '441' => 26,
                                '442' => 27,
                                '443' => 28,
                                '444' => 29,
                                '510' => 30,
                                '511' => 31,
                                '520' => 32,
                                '521' => 33,
                                '522' => 34,
                                '530' => 35,
                                '531' => 36,
                                '532' => 37,
                                '533' => 38,
                                '540' => 39,
                                '541' => 40,
                                '542' => 41,
                                '543' => 42,
                                '544' => 43,
                                '550' => 44,
                                '551' => 45,
                                '552' => 46,
                                '553' => 47,
                                '554' => 48,
                                '555' => 49,
                                '610' => 50,
                                '611' => 51,
                                '620' => 52,
                                '621' => 53,
                                '622' => 54,
                                '630' => 55,
                                '631' => 56,
                                '632' => 57,
                                '633' => 58,
                                '640' => 59,
                                '641' => 60,
                                '642' => 61,
                                '643' => 62,
                                '644' => 63,
                                '650' => 64,
                                '651' => 65,
                                '652' => 66,
                                '653' => 67,
                                '654' => 68,
                                '655' => 69,
                                '660' => 70,
                                '661' => 71,
                                '662' => 72,
                                '663' => 73,
                                '664' => 74,
                                '665' => 75,
                                '666' => 76,
                                '710' => 77,
                                '711' => 78,
                                '720' => 79,
                                '721' => 80,
                                '722' => 81,
                                '730' => 82,
                                '731' => 83,
                                '732' => 84,
                                '733' => 85,
                                '740' => 86,
                                '741' => 87,
                                '742' => 88,
                                '743' => 89,
                                '744' => 90,
                                '750' => 91,
                                '751' => 92,
                                '752' => 93,
                                '753' => 94,
                                '754' => 95,
                                '755' => 96,
                                '760' => 97,
                                '761' => 98,
                                '762' => 99,
                                '763' => 100,
                                '764' => 101,
                                '765' => 102,
                                '766' => 103,
                                '770' => 104,
                                '771' => 105,
                                '772' => 106,
                                '773' => 107,
                                '774' => 108,
                                '775' => 109,
                                '776' => 110,
                                '777' => 111);
                $i = 0;
                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();
                $getlokaletyper = array();
                foreach($lokaletyper as $lTyper)
                {
                    // $getlokaletyper[$lTyper->id] = $lTyper->lokale_navn;
                    $getlokaletyper[$lTyper->id] = str_replace(['Å','Æ','Ø','å','æ','ø'],['\\u00c5','\\u00c6','\\u00d8','\\u00e5','\\u00e6','\\u00f8'],$lTyper->lokale_navn);
                }

                $getSkabelon_org = DB::table('skabeloner')
                                    ->where('titel','=', @$id)
                                    ->orderby('id','DESC')
                                    ->first();
                $getSkabelon_org = json_decode(json_encode($getSkabelon_org), true);
                
                $getSkabelon_org['foredit_id'] = $foredit_id;
                $skabeloner_foredit_id = DB::table('skabeloner_foredit')->insertGetId($getSkabelon_org);
                // echo '$skabeloner_foredit_id === '.$skabeloner_foredit_id;
                // echo "<pre>";
                // print_r($getSkabelon_org['indhold']);
                // echo "</pre>";
                // die();
                
                $getSkabelon = DB::table('skabeloner_foredit')
                                    ->where('titel','=', @$id)
                                    ->where('skabeloner_foredit_id','=', $skabeloner_foredit_id)
                                    ->where('foredit_id','=', $foredit_id)
                                    ->orderby('id','DESC')
                                    ->first(array('id','titel','relation','template'));

                $skabeloner = DB::table('skabeloner')
                                    ->whereIn('company_id', array(@$fetchCompany->id))
                                    ->where('dato', '!=', 0)
                                    ->whereNotIn('type', [7, 8, 9]) // Exclude type 7, 8, 9
                                    ->orderBy('titel', 'ASC')
                                    ->get();
                
                $dokumenter = DB::table('dokumenter')
                                ->where('company_id','=', @$fetchCompany->id)
                                ->where('dato','!=',0)
                                ->get();
                // echo "<pre>";
                // print_r($lokalerTotal);
                // echo "</pre>";
                // die();           
                

                return view('tilbud/tilbudretnewimpr', [
                                                    'mainheading'        => @$mainheading,
                                                    'has_admin'          => @$has_admin,
                                                    'menu'               => @$menu,
                                                    'foredit_id'         => @$foredit_id,
                                                    'skabeloner_foredit_id'=> @$skabeloner_foredit_id,
                                                    'id'                 => @$id,
                                                    'fetchCompany'       => @$fetchCompany,
                                                    'trans_check'        => @$trans_check,
                                                    'tilbud'             => @$tilbud,
                                                    'data'               => @$data,
                                                    'defaultLokaleTypes' => @$defaultLokaleTypes,
                                                    'defaultLokaleTypes2' => @$defaultLokaleTypes2,
                                                    'defaultLokaleTypes_type' => @$defaultLokaleTypes_type,
                                                    'defaultLokaleTypes2_type2' => @$defaultLokaleTypes2_type2,
                                                    'kunder'             => @$kunder,
                                                    'koder'              => @$koder,
                                                    'koder_reverse'      => @$koder_reverse,
                                                    'i'                  => @$i,
                                                    'lokaletyper'        => @$lokaletyper,
                                                    'getSkabelon'        => @$getSkabelon,
                                                    'skabeloner'         => @$skabeloner,
                                                    'dokumenter'         => @$dokumenter,
                                                    'paid_translation'   => @$paid_translation,
                                                    'paid_new_feature'   => @$paid_new_feature,
                                                    'paid_basisydelse'   => @$paid_basisydelse,
                                                    'lokalerTotal_count' => @$lokalerTotal_count,
                                                    'lokalerTotal'       => @$lokalerTotal,
                                                    'getlokaletyper'     => @$getlokaletyper,
                                                    'lokalerIndex'       => @$lokalerIndex->row_index + 1,
                                                    'tilbud_data'       => @$tilbud_data

                                                ]);
            }
        }
    }
    public function vinduespoleringRetnew($id) 
    {
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            if($this->isTilbud($id) && isset($id))
            { 
                $fetchCompany = array();
                $fetchCompany = $this->fetchCompany();
                // $check_tilbud_counter = DB::table('tilbud_foredit')
                //                             ->where('id','=',$id)
                //                             ->where('company_id', $fetchCompany->id)
                //                             ->count();
                // if($check_tilbud_counter <= 0)
                // {
                $previous_date = date('Y-m-d', strtotime(' -2 day')); 
                // $foredit_id = time();
                // echo 'Time ==== '.date('Y-m-d H:i:s', time()).'<br><br>';
                // echo "Date == ".$previous_date.'<br><br>';
                $tilbud_data_foredit = DB::table('tilbud_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_details_data_foredit = DB::table('tilbud_details_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_skabeloner_foredit_foredit = DB::table('skabeloner_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                // echo "<pre>";
                // print_r($tilbud_shift_data);
                // echo "</pre>";
                // die();
                //     DB::table('tilbud_foredit')->where('id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                //     DB::table('tilbud_details_foredit')->where('tilbud_id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                    $tilbud_shift = []; 
                    $tilbud_details_shift = [];
                    $tilbud_shift = DB::table('tilbud')->where('id','=', @$id)->where('company_id', $fetchCompany->id)->first();
                    $tilbud_shift = json_decode(json_encode($tilbud_shift), true); 
                    $tilbud_shift['company_id'] = @$tilbud_shift['company_id'] > 0 ? @$tilbud_shift['company_id'] : @$fetchCompany->id;
                    // $tilbud_shift['foredit_id'] = $foredit_id;
                    $foredit_id = DB::table('tilbud_foredit')->insertGetId($tilbud_shift); 

                    $tilbud_details_shift=DB::table('tilbud_details')->where('tilbud_id','=', @$id)->get(); 
                    $tilbud_details_shift = json_decode(json_encode($tilbud_details_shift), true);
                    foreach($tilbud_details_shift as $tilbud_detail_shift)
                    {
                        $tilbud_detail_shift['company_id'] = $tilbud_detail_shift['company_id'] > 0 ? $tilbud_detail_shift['company_id'] : $fetchCompany->id;
                        $tilbud_shift['company_id'] = $tilbud_shift['company_id'] > 0 ? $tilbud_shift['company_id'] : $fetchCompany->id;
                        unset($tilbud_detail_shift['id']);
                        $tilbud_detail_shift['foredit_id'] = $foredit_id;
                        DB::table('tilbud_details_foredit')->insert($tilbud_detail_shift);
                    } 
                // echo '$foredit_id ===== '.$foredit_id;
                // die();
                // }
                // date_default_timezone_set('Europe/Copenhagen');
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'setting_payment',
                                                'companies.setting_lokaletypes',
                                                'setting_lokaletypes_programcode',
                                                'companies.c_modul_translate',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'
                                            ));
                // echo "<pre>";
                // print_r($fetchCompany);                            
                // echo "</pre>";
                // die();
                $paid_translation = [];
                $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
                $paid_new_feature = [];
                $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
                $paid_basisydelse = [];
                $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                $trans_check = @$fetchCompany->c_modul_translate;
                $tilbud = DB::table('tilbud_foredit')
                            ->where('tilbud_foredit.company_id','=', @$fetchCompany->id)
                            ->where('foredit_id','=',$foredit_id)
                            ->where('tilbud_foredit.id','=', @$id);
                            if (auth()->user()->role === 'salg') {
                                $tilbud->join('kunder', 'kunder.id', '=', 'tilbud_foredit.kundeid')
                                    ->where(function ($query) {
                                        $query->where(function ($q) {
                                            $q->where('kunder.kunder_user_role', 'salg')
                                            ->where('kunder.user_idFk', auth()->id());
                                        })
                                        ->orWhere('kunder.salg_assign_user_idFk', auth()->id());
                                    });
                            }
                $tilbud = $tilbud->first();
                if(count((array)$tilbud) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                // $data = json_decode(@$tilbud->tilbudsData);
                $data = array();
                $data = $tilbud;
                $lokalerTotal_count = DB::table('tilbud_details_foredit')
                                            ->where('foredit_id','=',$foredit_id)
                                            ->where('tilbud_id','=', @$id)
                                            ->where('company_id','=', @$fetchCompany->id)
                                            ->where('row_key','<>', 'lokaltid')
                                            ->orderBy('row_index', 'ASC')
                                            ->count();

                $lokalerTotal = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->where('row_key','<>', 'lokaltid')
                                        ->orderBy('row_index', 'ASC')
                                        ->get();
                
                $lokalerIndex = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->orderBy('row_index', 'DESC')
                                        ->first();   

                $defaultLokaleTypes = array();
                $defaultLokaleTypes2 = array();
                $defaultLokaleTypes_type = array();
                $defaultLokaleTypes2_type2 = array();
                // echo "<pre>";
                // print_r(json_decode($data->defaultLokaleProcent, true));
                // echo "</pre>";
                // die();
                if(@$fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];
                    if(count($setting_lokaletypes) > 0)
                    {
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $defaultLokaleTypes[$index] = $setting_lokaletype;
                            $defaultLokaleTypes_type[$index] = 'g';
                        }
                    }
                    if(isset($data->defaultLokaleProcent) && $data->defaultLokaleProcent != '')
                    { 
                        $defaultLokaleProcent = [];
                        $defaultLokaleProcent = json_decode($data->defaultLokaleProcent, true);
                        if(is_array($defaultLokaleProcent) > 0)
                        {
                            foreach($defaultLokaleProcent AS $index=>$setting_lokaletype)
                            {
                                $defaultLokaleTypes[$index] = @$setting_lokaletype;
                                $defaultLokaleTypes_type[$index] = 'l';
                            }
                        }
                    }
                    
                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $defaultLokaleTypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $defaultLokaleTypes2_type2[$index_programcode] = 'g';
                            }
                        }
                    }
                    if(isset($data->defaultLokaleProgramCode) && $data->defaultLokaleProgramCode != '')
                    {
                        $defaultLokaleProgramCode = [];
                        $defaultLokaleProgramCode = json_decode($data->defaultLokaleProgramCode, true);
                        if(is_array($defaultLokaleProgramCode) > 0)
                        {
                            foreach($defaultLokaleProgramCode AS $index=>$setting_lokaletypeProgramCode)
                            {
                                $defaultLokaleTypes2[$index] = @$setting_lokaletypeProgramCode;
                                $defaultLokaleTypes2_type2[$index] = 'l';
                            }
                        }
                    }
                    
                }



                $kunder = DB::table('kunder')
                            ->where('company_id','=',   @$fetchCompany->id)
                            ->where('deaktiveret','=',0)
                            ->where('id', '=', @$tilbud->kundeid)
                            ->get();
                $koder = array(175 => '0xx',
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777');
                
                $koder_reverse = array('0xx' => 175,
                                '001' => 112,
                                '002' => 113,
                                '003' => 114,
                                '004' => 115,
                                '005' => 116,
                                '006' => 117,
                                '007' => 118,
                                '010' => 119,
                                '011' => 120,
                                '012' => 121,
                                '013' => 122,
                                '014' => 123,
                                '015' => 124,
                                '016' => 125,
                                '017' => 126,
                                '020' => 127,
                                '021' => 128,
                                '022' => 129,
                                '023' => 130,
                                '024' => 131,
                                '025' => 132,
                                '026' => 133,
                                '027' => 134,
                                '030' => 135,
                                '031' => 136,
                                '032' => 137,
                                '033' => 138,
                                '034' => 139,
                                '035' => 140,
                                '036' => 141,
                                '037' => 142,
                                '040' => 143,
                                '041' => 144,
                                '042' => 145,
                                '043' => 146,
                                '044' => 147,
                                '045' => 148,
                                '046' => 149,
                                '047' => 150,
                                '050' => 151,
                                '051' => 152,
                                '052' => 153,
                                '053' => 154,
                                '054' => 155,
                                '055' => 156,
                                '056' => 157,
                                '057' => 158,
                                '060' => 159,
                                '061' => 160,
                                '062' => 161,
                                '063' => 162,
                                '064' => 163,
                                '065' => 164,
                                '066' => 165,
                                '067' => 166,
                                '070' => 167,
                                '071' => 168,
                                '072' => 169,
                                '073' => 170,
                                '074' => 171,
                                '075' => 172,
                                '076' => 173,
                                '077' => 174,
                                '110' => 0,
                                '111' => 1,
                                '210' => 2,
                                '211' => 3,
                                '220' => 4,
                                '221' => 5,
                                '222' => 6,
                                '310' => 7,
                                '311' => 8,
                                '320' => 9,
                                '321' => 10,
                                '322' => 11,
                                '330' => 12,
                                '331' => 13,
                                '332' => 14,
                                '333' => 15,
                                '410' => 16,
                                '411' => 17,
                                '420' => 18,
                                '421' => 19,
                                '422' => 20,
                                '430' => 21,
                                '431' => 22,
                                '432' => 23,
                                '433' => 24,
                                '440' => 25,
                                '441' => 26,
                                '442' => 27,
                                '443' => 28,
                                '444' => 29,
                                '510' => 30,
                                '511' => 31,
                                '520' => 32,
                                '521' => 33,
                                '522' => 34,
                                '530' => 35,
                                '531' => 36,
                                '532' => 37,
                                '533' => 38,
                                '540' => 39,
                                '541' => 40,
                                '542' => 41,
                                '543' => 42,
                                '544' => 43,
                                '550' => 44,
                                '551' => 45,
                                '552' => 46,
                                '553' => 47,
                                '554' => 48,
                                '555' => 49,
                                '610' => 50,
                                '611' => 51,
                                '620' => 52,
                                '621' => 53,
                                '622' => 54,
                                '630' => 55,
                                '631' => 56,
                                '632' => 57,
                                '633' => 58,
                                '640' => 59,
                                '641' => 60,
                                '642' => 61,
                                '643' => 62,
                                '644' => 63,
                                '650' => 64,
                                '651' => 65,
                                '652' => 66,
                                '653' => 67,
                                '654' => 68,
                                '655' => 69,
                                '660' => 70,
                                '661' => 71,
                                '662' => 72,
                                '663' => 73,
                                '664' => 74,
                                '665' => 75,
                                '666' => 76,
                                '710' => 77,
                                '711' => 78,
                                '720' => 79,
                                '721' => 80,
                                '722' => 81,
                                '730' => 82,
                                '731' => 83,
                                '732' => 84,
                                '733' => 85,
                                '740' => 86,
                                '741' => 87,
                                '742' => 88,
                                '743' => 89,
                                '744' => 90,
                                '750' => 91,
                                '751' => 92,
                                '752' => 93,
                                '753' => 94,
                                '754' => 95,
                                '755' => 96,
                                '760' => 97,
                                '761' => 98,
                                '762' => 99,
                                '763' => 100,
                                '764' => 101,
                                '765' => 102,
                                '766' => 103,
                                '770' => 104,
                                '771' => 105,
                                '772' => 106,
                                '773' => 107,
                                '774' => 108,
                                '775' => 109,
                                '776' => 110,
                                '777' => 111);
                $i = 0;
                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();
                $getlokaletyper = array();
                foreach($lokaletyper as $lTyper)
                {
                    // $getlokaletyper[$lTyper->id] = $lTyper->lokale_navn;
                    $getlokaletyper[$lTyper->id] = str_replace(['Å','Æ','Ø','å','æ','ø'],['\\u00c5','\\u00c6','\\u00d8','\\u00e5','\\u00e6','\\u00f8'],$lTyper->lokale_navn);
                }

                $getSkabelon_org = DB::table('skabeloner')
                                    ->where('titel','=', @$id)
                                    ->orderby('id','DESC')
                                    ->first();
                $getSkabelon_org = json_decode(json_encode($getSkabelon_org), true);
                
                $getSkabelon_org['foredit_id'] = $foredit_id;
                $skabeloner_foredit_id = DB::table('skabeloner_foredit')->insertGetId($getSkabelon_org);
                // echo '$skabeloner_foredit_id === '.$skabeloner_foredit_id;
                // echo "<pre>";
                // print_r($getSkabelon_org['indhold']);
                // echo "</pre>";
                // die();
                
                $getSkabelon = DB::table('skabeloner_foredit')
                                    ->where('titel','=', @$id)
                                    ->where('skabeloner_foredit_id','=', $skabeloner_foredit_id)
                                    ->where('foredit_id','=', $foredit_id)
                                    ->orderby('id','DESC')
                                    ->first(array('id','titel','relation','template'));

                $skabeloner = DB::table('skabeloner')
                                ->wherein('company_id',array(@$fetchCompany->id))
                                ->where('dato','!=',0)
                                ->where('type','=',7)
                                ->orderby('titel','ASC')
                                ->get();
                
                $dokumenter = DB::table('dokumenter')
                                ->where('company_id','=', @$fetchCompany->id)
                                ->where('dato','!=',0)
                                ->get();
                // echo "<pre>";
                // print_r($tilbud);
                // echo "</pre>";
                // die();           

                return view('tilbud/tilbudvinduespoleringretnew', [
                                                    'mainheading'        => @$mainheading,
                                                    'has_admin'          => @$has_admin,
                                                    'menu'               => @$menu,
                                                    'foredit_id'         => @$foredit_id,
                                                    'skabeloner_foredit_id'=> @$skabeloner_foredit_id,
                                                    'id'                 => @$id,
                                                    'fetchCompany'       => @$fetchCompany,
                                                    'trans_check'        => @$trans_check,
                                                    'tilbud'             => @$tilbud,
                                                    'data'               => @$data,
                                                    'defaultLokaleTypes' => @$defaultLokaleTypes,
                                                    'defaultLokaleTypes2' => @$defaultLokaleTypes2,
                                                    'defaultLokaleTypes_type' => @$defaultLokaleTypes_type,
                                                    'defaultLokaleTypes2_type2' => @$defaultLokaleTypes2_type2,
                                                    'kunder'             => @$kunder,
                                                    'koder'              => @$koder,
                                                    'koder_reverse'      => @$koder_reverse,
                                                    'i'                  => @$i,
                                                    'lokaletyper'        => @$lokaletyper,
                                                    'getSkabelon'        => @$getSkabelon,
                                                    'skabeloner'         => @$skabeloner,
                                                    'dokumenter'         => @$dokumenter,
                                                    'paid_translation'   => @$paid_translation,
                                                    'paid_new_feature'   => @$paid_new_feature,
                                                    'paid_basisydelse'   => @$paid_basisydelse,
                                                    'lokalerTotal_count' => @$lokalerTotal_count,
                                                    'lokalerTotal'       => @$lokalerTotal,
                                                    'getlokaletyper'     => @$getlokaletyper,
                                                    'lokalerIndex'       => @$lokalerIndex->row_index + 1
                                                ]);
            }
        }
    }
    
    public function hovedrengoringretnew($id) 
    {
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            if($this->isTilbud($id) && isset($id))
            { 
                $fetchCompany = array();
                $fetchCompany = $this->fetchCompany();
                // $check_tilbud_counter = DB::table('tilbud_foredit')
                //                             ->where('id','=',$id)
                //                             ->where('company_id', $fetchCompany->id)
                //                             ->count();
                // if($check_tilbud_counter <= 0)
                // {
                $previous_date = date('Y-m-d', strtotime(' -2 day')); 
                // $foredit_id = time();
                // echo 'Time ==== '.date('Y-m-d H:i:s', time()).'<br><br>';
                // echo "Date == ".$previous_date.'<br><br>';
                $tilbud_data_foredit = DB::table('tilbud_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_details_data_foredit = DB::table('tilbud_details_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_skabeloner_foredit_foredit = DB::table('skabeloner_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                // echo "<pre>";
                // print_r($tilbud_shift_data);
                // echo "</pre>";
                // die();
                //     DB::table('tilbud_foredit')->where('id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                //     DB::table('tilbud_details_foredit')->where('tilbud_id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                    $tilbud_shift = []; 
                    $tilbud_details_shift = [];
                    $tilbud_shift = DB::table('tilbud')->where('id','=', @$id)->where('company_id', $fetchCompany->id)->first();
                    $tilbud_shift = json_decode(json_encode($tilbud_shift), true); 
                    $tilbud_shift['company_id'] = @$tilbud_shift['company_id'] > 0 ? @$tilbud_shift['company_id'] : @$fetchCompany->id;
                    // $tilbud_shift['foredit_id'] = $foredit_id;
                    $foredit_id = DB::table('tilbud_foredit')->insertGetId($tilbud_shift); 

                    $tilbud_details_shift=DB::table('tilbud_details')->where('tilbud_id','=', @$id)->get(); 
                    $tilbud_details_shift = json_decode(json_encode($tilbud_details_shift), true);
                    foreach($tilbud_details_shift as $tilbud_detail_shift)
                    {
                        $tilbud_detail_shift['company_id'] = $tilbud_detail_shift['company_id'] > 0 ? $tilbud_detail_shift['company_id'] : $fetchCompany->id;
                        $tilbud_shift['company_id'] = $tilbud_shift['company_id'] > 0 ? $tilbud_shift['company_id'] : $fetchCompany->id;
                        unset($tilbud_detail_shift['id']);
                        $tilbud_detail_shift['foredit_id'] = $foredit_id;
                        DB::table('tilbud_details_foredit')->insert($tilbud_detail_shift);
                    } 
                // echo '$foredit_id ===== '.$foredit_id;
                // die();
                // }
                // date_default_timezone_set('Europe/Copenhagen');
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'setting_payment',
                                                'companies.setting_lokaletypes',
                                                'setting_lokaletypes_programcode',
                                                'companies.c_modul_translate',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'
                                            ));
                // echo "<pre>";
                // print_r($fetchCompany);                            
                // echo "</pre>";
                // die();
                $paid_translation = [];
                $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
                $paid_new_feature = [];
                $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
                $paid_basisydelse = [];
                $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                $trans_check = @$fetchCompany->c_modul_translate;
                $tilbud = DB::table('tilbud_foredit')
                            ->where('company_id','=', @$fetchCompany->id)
                            ->where('foredit_id','=',$foredit_id)
                            ->where('id','=', @$id)
                            ->first();
                if(count((array)$tilbud) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                // $data = json_decode(@$tilbud->tilbudsData);
                $data = array();
                $data = $tilbud;
                $lokalerTotal_count = DB::table('tilbud_details_foredit')
                                            ->where('foredit_id','=',$foredit_id)
                                            ->where('tilbud_id','=', @$id)
                                            ->where('company_id','=', @$fetchCompany->id)
                                            ->where('row_key','<>', 'lokaltid')
                                            ->orderBy('row_index', 'ASC')
                                            ->count();

                $lokalerTotal = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->where('row_key','<>', 'lokaltid')
                                        ->orderBy('row_index', 'ASC')
                                        ->get();
                
                $lokalerIndex = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->orderBy('row_index', 'DESC')
                                        ->first();   

                $defaultLokaleTypes = array();
                $defaultLokaleTypes2 = array();
                $defaultLokaleTypes_type = array();
                $defaultLokaleTypes2_type2 = array();
                // echo "<pre>";
                // print_r(json_decode($data->defaultLokaleProcent, true));
                // echo "</pre>";
                // die();
                if(@$fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];
                    if(count($setting_lokaletypes) > 0)
                    {
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $defaultLokaleTypes[$index] = $setting_lokaletype;
                            $defaultLokaleTypes_type[$index] = 'g';
                        }
                    }
                    if(isset($data->defaultLokaleProcent) && $data->defaultLokaleProcent != '')
                    { 
                        $defaultLokaleProcent = [];
                        $defaultLokaleProcent = json_decode($data->defaultLokaleProcent, true);
                        if(is_array($defaultLokaleProcent) > 0)
                        {
                            foreach($defaultLokaleProcent AS $index=>$setting_lokaletype)
                            {
                                $defaultLokaleTypes[$index] = @$setting_lokaletype;
                                $defaultLokaleTypes_type[$index] = 'l';
                            }
                        }
                    }
                    
                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $defaultLokaleTypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $defaultLokaleTypes2_type2[$index_programcode] = 'g';
                            }
                        }
                    }
                    if(isset($data->defaultLokaleProgramCode) && $data->defaultLokaleProgramCode != '')
                    {
                        $defaultLokaleProgramCode = [];
                        $defaultLokaleProgramCode = json_decode($data->defaultLokaleProgramCode, true);
                        if(is_array($defaultLokaleProgramCode) > 0)
                        {
                            foreach($defaultLokaleProgramCode AS $index=>$setting_lokaletypeProgramCode)
                            {
                                $defaultLokaleTypes2[$index] = @$setting_lokaletypeProgramCode;
                                $defaultLokaleTypes2_type2[$index] = 'l';
                            }
                        }
                    }
                    
                }



                $kunder = DB::table('kunder')
                            ->where('company_id','=',   @$fetchCompany->id)
                            ->where('deaktiveret','=',0)
                            ->where('id', '=', @$tilbud->kundeid)
                            ->get();
                $koder = array(175 => '0xx',
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777');
                
                $koder_reverse = array('0xx' => 175,
                                '001' => 112,
                                '002' => 113,
                                '003' => 114,
                                '004' => 115,
                                '005' => 116,
                                '006' => 117,
                                '007' => 118,
                                '010' => 119,
                                '011' => 120,
                                '012' => 121,
                                '013' => 122,
                                '014' => 123,
                                '015' => 124,
                                '016' => 125,
                                '017' => 126,
                                '020' => 127,
                                '021' => 128,
                                '022' => 129,
                                '023' => 130,
                                '024' => 131,
                                '025' => 132,
                                '026' => 133,
                                '027' => 134,
                                '030' => 135,
                                '031' => 136,
                                '032' => 137,
                                '033' => 138,
                                '034' => 139,
                                '035' => 140,
                                '036' => 141,
                                '037' => 142,
                                '040' => 143,
                                '041' => 144,
                                '042' => 145,
                                '043' => 146,
                                '044' => 147,
                                '045' => 148,
                                '046' => 149,
                                '047' => 150,
                                '050' => 151,
                                '051' => 152,
                                '052' => 153,
                                '053' => 154,
                                '054' => 155,
                                '055' => 156,
                                '056' => 157,
                                '057' => 158,
                                '060' => 159,
                                '061' => 160,
                                '062' => 161,
                                '063' => 162,
                                '064' => 163,
                                '065' => 164,
                                '066' => 165,
                                '067' => 166,
                                '070' => 167,
                                '071' => 168,
                                '072' => 169,
                                '073' => 170,
                                '074' => 171,
                                '075' => 172,
                                '076' => 173,
                                '077' => 174,
                                '110' => 0,
                                '111' => 1,
                                '210' => 2,
                                '211' => 3,
                                '220' => 4,
                                '221' => 5,
                                '222' => 6,
                                '310' => 7,
                                '311' => 8,
                                '320' => 9,
                                '321' => 10,
                                '322' => 11,
                                '330' => 12,
                                '331' => 13,
                                '332' => 14,
                                '333' => 15,
                                '410' => 16,
                                '411' => 17,
                                '420' => 18,
                                '421' => 19,
                                '422' => 20,
                                '430' => 21,
                                '431' => 22,
                                '432' => 23,
                                '433' => 24,
                                '440' => 25,
                                '441' => 26,
                                '442' => 27,
                                '443' => 28,
                                '444' => 29,
                                '510' => 30,
                                '511' => 31,
                                '520' => 32,
                                '521' => 33,
                                '522' => 34,
                                '530' => 35,
                                '531' => 36,
                                '532' => 37,
                                '533' => 38,
                                '540' => 39,
                                '541' => 40,
                                '542' => 41,
                                '543' => 42,
                                '544' => 43,
                                '550' => 44,
                                '551' => 45,
                                '552' => 46,
                                '553' => 47,
                                '554' => 48,
                                '555' => 49,
                                '610' => 50,
                                '611' => 51,
                                '620' => 52,
                                '621' => 53,
                                '622' => 54,
                                '630' => 55,
                                '631' => 56,
                                '632' => 57,
                                '633' => 58,
                                '640' => 59,
                                '641' => 60,
                                '642' => 61,
                                '643' => 62,
                                '644' => 63,
                                '650' => 64,
                                '651' => 65,
                                '652' => 66,
                                '653' => 67,
                                '654' => 68,
                                '655' => 69,
                                '660' => 70,
                                '661' => 71,
                                '662' => 72,
                                '663' => 73,
                                '664' => 74,
                                '665' => 75,
                                '666' => 76,
                                '710' => 77,
                                '711' => 78,
                                '720' => 79,
                                '721' => 80,
                                '722' => 81,
                                '730' => 82,
                                '731' => 83,
                                '732' => 84,
                                '733' => 85,
                                '740' => 86,
                                '741' => 87,
                                '742' => 88,
                                '743' => 89,
                                '744' => 90,
                                '750' => 91,
                                '751' => 92,
                                '752' => 93,
                                '753' => 94,
                                '754' => 95,
                                '755' => 96,
                                '760' => 97,
                                '761' => 98,
                                '762' => 99,
                                '763' => 100,
                                '764' => 101,
                                '765' => 102,
                                '766' => 103,
                                '770' => 104,
                                '771' => 105,
                                '772' => 106,
                                '773' => 107,
                                '774' => 108,
                                '775' => 109,
                                '776' => 110,
                                '777' => 111);
                $i = 0;
                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();
                $getlokaletyper = array();
                foreach($lokaletyper as $lTyper)
                {
                    // $getlokaletyper[$lTyper->id] = $lTyper->lokale_navn;
                    $getlokaletyper[$lTyper->id] = str_replace(['Å','Æ','Ø','å','æ','ø'],['\\u00c5','\\u00c6','\\u00d8','\\u00e5','\\u00e6','\\u00f8'],$lTyper->lokale_navn);
                }

                $getSkabelon_org = DB::table('skabeloner')
                                    ->where('titel','=', @$id)
                                    ->orderby('id','DESC')
                                    ->first();
                $getSkabelon_org = json_decode(json_encode($getSkabelon_org), true);
                
                $getSkabelon_org['foredit_id'] = $foredit_id;
                $skabeloner_foredit_id = DB::table('skabeloner_foredit')->insertGetId($getSkabelon_org);
                // echo '$skabeloner_foredit_id === '.$skabeloner_foredit_id;
                // echo "<pre>";
                // print_r($getSkabelon_org['indhold']);
                // echo "</pre>";
                // die();
                
                $getSkabelon = DB::table('skabeloner_foredit')
                                    ->where('titel','=', @$id)
                                    ->where('skabeloner_foredit_id','=', $skabeloner_foredit_id)
                                    ->where('foredit_id','=', $foredit_id)
                                    ->orderby('id','DESC')
                                    ->first(array('id','titel','relation','template'));

                $skabeloner = DB::table('skabeloner')
                                ->wherein('company_id',array(@$fetchCompany->id))
                                ->where('dato','!=',0)
                                ->where('type','=',8)
                                ->orderby('titel','ASC')
                                ->get();
                
                $dokumenter = DB::table('dokumenter')
                                ->where('company_id','=', @$fetchCompany->id)
                                ->where('dato','!=',0)
                                ->get();
                // echo "<pre>";
                // print_r($lokalerTotal);
                // echo "</pre>";
                // die();           

                return view('tilbud/hovedrengoringretnew', [
                                                    'mainheading'        => @$mainheading,
                                                    'has_admin'          => @$has_admin,
                                                    'menu'               => @$menu,
                                                    'foredit_id'         => @$foredit_id,
                                                    'skabeloner_foredit_id'=> @$skabeloner_foredit_id,
                                                    'id'                 => @$id,
                                                    'fetchCompany'       => @$fetchCompany,
                                                    'trans_check'        => @$trans_check,
                                                    'tilbud'             => @$tilbud,
                                                    'data'               => @$data,
                                                    'defaultLokaleTypes' => @$defaultLokaleTypes,
                                                    'defaultLokaleTypes2' => @$defaultLokaleTypes2,
                                                    'defaultLokaleTypes_type' => @$defaultLokaleTypes_type,
                                                    'defaultLokaleTypes2_type2' => @$defaultLokaleTypes2_type2,
                                                    'kunder'             => @$kunder,
                                                    'koder'              => @$koder,
                                                    'koder_reverse'      => @$koder_reverse,
                                                    'i'                  => @$i,
                                                    'lokaletyper'        => @$lokaletyper,
                                                    'getSkabelon'        => @$getSkabelon,
                                                    'skabeloner'         => @$skabeloner,
                                                    'dokumenter'         => @$dokumenter,
                                                    'paid_translation'   => @$paid_translation,
                                                    'paid_new_feature'   => @$paid_new_feature,
                                                    'paid_basisydelse'   => @$paid_basisydelse,
                                                    'lokalerTotal_count' => @$lokalerTotal_count,
                                                    'lokalerTotal'       => @$lokalerTotal,
                                                    'getlokaletyper'     => @$getlokaletyper,
                                                    'lokalerIndex'       => @$lokalerIndex->row_index + 1
                                                ]);
            }
        }
    }
    public function gulvretnew($id) 
    {
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            if($this->isTilbud($id) && isset($id))
            { 
                $fetchCompany = array();
                $fetchCompany = $this->fetchCompany();
                // $check_tilbud_counter = DB::table('tilbud_foredit')
                //                             ->where('id','=',$id)
                //                             ->where('company_id', $fetchCompany->id)
                //                             ->count();
                // if($check_tilbud_counter <= 0)
                // {
                $previous_date = date('Y-m-d', strtotime(' -2 day')); 
                // $foredit_id = time();
                // echo 'Time ==== '.date('Y-m-d H:i:s', time()).'<br><br>';
                // echo "Date == ".$previous_date.'<br><br>';
                $tilbud_data_foredit = DB::table('tilbud_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_details_data_foredit = DB::table('tilbud_details_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                $tilbud_skabeloner_foredit_foredit = DB::table('skabeloner_foredit')->where('company_id', $fetchCompany->id)->whereDate('foredit_date','<=', $previous_date)->delete();
                // echo "<pre>";
                // print_r($tilbud_shift_data);
                // echo "</pre>";
                // die();
                //     DB::table('tilbud_foredit')->where('id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                //     DB::table('tilbud_details_foredit')->where('tilbud_id','=',$id)->where('company_id', $fetchCompany->id)->delete();
                    $tilbud_shift = []; 
                    $tilbud_details_shift = [];
                    $tilbud_shift = DB::table('tilbud')->where('id','=', @$id)->where('company_id', $fetchCompany->id)->first();
                    $tilbud_shift = json_decode(json_encode($tilbud_shift), true); 
                    $tilbud_shift['company_id'] = @$tilbud_shift['company_id'] > 0 ? @$tilbud_shift['company_id'] : @$fetchCompany->id;
                    // $tilbud_shift['foredit_id'] = $foredit_id;
                    $foredit_id = DB::table('tilbud_foredit')->insertGetId($tilbud_shift); 

                    $tilbud_details_shift=DB::table('tilbud_details')->where('tilbud_id','=', @$id)->get(); 
                    $tilbud_details_shift = json_decode(json_encode($tilbud_details_shift), true);
                    foreach($tilbud_details_shift as $tilbud_detail_shift)
                    {
                        $tilbud_detail_shift['company_id'] = $tilbud_detail_shift['company_id'] > 0 ? $tilbud_detail_shift['company_id'] : $fetchCompany->id;
                        $tilbud_shift['company_id'] = $tilbud_shift['company_id'] > 0 ? $tilbud_shift['company_id'] : $fetchCompany->id;
                        unset($tilbud_detail_shift['id']);
                        $tilbud_detail_shift['foredit_id'] = $foredit_id;
                        DB::table('tilbud_details_foredit')->insert($tilbud_detail_shift);
                    } 
                // echo '$foredit_id ===== '.$foredit_id;
                // die();
                // }
                // date_default_timezone_set('Europe/Copenhagen');
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                $fetchCompany = DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'setting_payment',
                                                'companies.setting_lokaletypes',
                                                'setting_lokaletypes_programcode',
                                                'companies.c_modul_translate',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'
                                            ));
                // echo "<pre>";
                // print_r($fetchCompany);                            
                // echo "</pre>";
                // die();
                $paid_translation = [];
                $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
                $paid_new_feature = [];
                $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
                $paid_basisydelse = [];
                $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                $trans_check = @$fetchCompany->c_modul_translate;
                $tilbud = DB::table('tilbud_foredit')
                            ->where('company_id','=', @$fetchCompany->id)
                            ->where('foredit_id','=',$foredit_id)
                            ->where('id','=', @$id)
                            ->first();
                if(count((array)$tilbud) <= 0)
                {
                    // return response('<h1>Unauthorized Access</h1>', 402);
                    abort(403, 'Unauthorized access.');
                }
                // $data = json_decode(@$tilbud->tilbudsData);
                $data = array();
                $data = $tilbud;
                $lokalerTotal_count = DB::table('tilbud_details_foredit')
                                            ->where('foredit_id','=',$foredit_id)
                                            ->where('tilbud_id','=', @$id)
                                            ->where('company_id','=', @$fetchCompany->id)
                                            ->where('row_key','<>', 'lokaltid')
                                            ->orderBy('row_index', 'ASC')
                                            ->count();

                $lokalerTotal = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->where('row_key','<>', 'lokaltid')
                                        ->orderBy('row_index', 'ASC')
                                        ->get();
                
                $lokalerIndex = DB::table('tilbud_details_foredit')
                                        ->where('foredit_id','=',$foredit_id)
                                        ->where('tilbud_id','=', @$id)
                                        ->where('company_id','=', @$fetchCompany->id)
                                        ->orderBy('row_index', 'DESC')
                                        ->first();   

                $defaultLokaleTypes = array();
                $defaultLokaleTypes2 = array();
                $defaultLokaleTypes_type = array();
                $defaultLokaleTypes2_type2 = array();
                // echo "<pre>";
                // print_r(json_decode($data->defaultLokaleProcent, true));
                // echo "</pre>";
                // die();
                if(@$fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];
                    if(count($setting_lokaletypes) > 0)
                    {
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $defaultLokaleTypes[$index] = $setting_lokaletype;
                            $defaultLokaleTypes_type[$index] = 'g';
                        }
                    }
                    if(isset($data->defaultLokaleProcent) && $data->defaultLokaleProcent != '')
                    { 
                        $defaultLokaleProcent = [];
                        $defaultLokaleProcent = json_decode($data->defaultLokaleProcent, true);
                        if(is_array($defaultLokaleProcent) > 0)
                        {
                            foreach($defaultLokaleProcent AS $index=>$setting_lokaletype)
                            {
                                $defaultLokaleTypes[$index] = @$setting_lokaletype;
                                $defaultLokaleTypes_type[$index] = 'l';
                            }
                        }
                    }
                    
                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $defaultLokaleTypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $defaultLokaleTypes2_type2[$index_programcode] = 'g';
                            }
                        }
                    }
                    if(isset($data->defaultLokaleProgramCode) && $data->defaultLokaleProgramCode != '')
                    {
                        $defaultLokaleProgramCode = [];
                        $defaultLokaleProgramCode = json_decode($data->defaultLokaleProgramCode, true);
                        if(is_array($defaultLokaleProgramCode) > 0)
                        {
                            foreach($defaultLokaleProgramCode AS $index=>$setting_lokaletypeProgramCode)
                            {
                                $defaultLokaleTypes2[$index] = @$setting_lokaletypeProgramCode;
                                $defaultLokaleTypes2_type2[$index] = 'l';
                            }
                        }
                    }
                    
                }



                $kunder = DB::table('kunder')
                            ->where('company_id','=',   @$fetchCompany->id)
                            ->where('deaktiveret','=',0)
                            ->where('id', '=', @$tilbud->kundeid)
                            ->get();
                $koder = array(175 => '0xx',
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777');
                
                $koder_reverse = array('0xx' => 175,
                                '001' => 112,
                                '002' => 113,
                                '003' => 114,
                                '004' => 115,
                                '005' => 116,
                                '006' => 117,
                                '007' => 118,
                                '010' => 119,
                                '011' => 120,
                                '012' => 121,
                                '013' => 122,
                                '014' => 123,
                                '015' => 124,
                                '016' => 125,
                                '017' => 126,
                                '020' => 127,
                                '021' => 128,
                                '022' => 129,
                                '023' => 130,
                                '024' => 131,
                                '025' => 132,
                                '026' => 133,
                                '027' => 134,
                                '030' => 135,
                                '031' => 136,
                                '032' => 137,
                                '033' => 138,
                                '034' => 139,
                                '035' => 140,
                                '036' => 141,
                                '037' => 142,
                                '040' => 143,
                                '041' => 144,
                                '042' => 145,
                                '043' => 146,
                                '044' => 147,
                                '045' => 148,
                                '046' => 149,
                                '047' => 150,
                                '050' => 151,
                                '051' => 152,
                                '052' => 153,
                                '053' => 154,
                                '054' => 155,
                                '055' => 156,
                                '056' => 157,
                                '057' => 158,
                                '060' => 159,
                                '061' => 160,
                                '062' => 161,
                                '063' => 162,
                                '064' => 163,
                                '065' => 164,
                                '066' => 165,
                                '067' => 166,
                                '070' => 167,
                                '071' => 168,
                                '072' => 169,
                                '073' => 170,
                                '074' => 171,
                                '075' => 172,
                                '076' => 173,
                                '077' => 174,
                                '110' => 0,
                                '111' => 1,
                                '210' => 2,
                                '211' => 3,
                                '220' => 4,
                                '221' => 5,
                                '222' => 6,
                                '310' => 7,
                                '311' => 8,
                                '320' => 9,
                                '321' => 10,
                                '322' => 11,
                                '330' => 12,
                                '331' => 13,
                                '332' => 14,
                                '333' => 15,
                                '410' => 16,
                                '411' => 17,
                                '420' => 18,
                                '421' => 19,
                                '422' => 20,
                                '430' => 21,
                                '431' => 22,
                                '432' => 23,
                                '433' => 24,
                                '440' => 25,
                                '441' => 26,
                                '442' => 27,
                                '443' => 28,
                                '444' => 29,
                                '510' => 30,
                                '511' => 31,
                                '520' => 32,
                                '521' => 33,
                                '522' => 34,
                                '530' => 35,
                                '531' => 36,
                                '532' => 37,
                                '533' => 38,
                                '540' => 39,
                                '541' => 40,
                                '542' => 41,
                                '543' => 42,
                                '544' => 43,
                                '550' => 44,
                                '551' => 45,
                                '552' => 46,
                                '553' => 47,
                                '554' => 48,
                                '555' => 49,
                                '610' => 50,
                                '611' => 51,
                                '620' => 52,
                                '621' => 53,
                                '622' => 54,
                                '630' => 55,
                                '631' => 56,
                                '632' => 57,
                                '633' => 58,
                                '640' => 59,
                                '641' => 60,
                                '642' => 61,
                                '643' => 62,
                                '644' => 63,
                                '650' => 64,
                                '651' => 65,
                                '652' => 66,
                                '653' => 67,
                                '654' => 68,
                                '655' => 69,
                                '660' => 70,
                                '661' => 71,
                                '662' => 72,
                                '663' => 73,
                                '664' => 74,
                                '665' => 75,
                                '666' => 76,
                                '710' => 77,
                                '711' => 78,
                                '720' => 79,
                                '721' => 80,
                                '722' => 81,
                                '730' => 82,
                                '731' => 83,
                                '732' => 84,
                                '733' => 85,
                                '740' => 86,
                                '741' => 87,
                                '742' => 88,
                                '743' => 89,
                                '744' => 90,
                                '750' => 91,
                                '751' => 92,
                                '752' => 93,
                                '753' => 94,
                                '754' => 95,
                                '755' => 96,
                                '760' => 97,
                                '761' => 98,
                                '762' => 99,
                                '763' => 100,
                                '764' => 101,
                                '765' => 102,
                                '766' => 103,
                                '770' => 104,
                                '771' => 105,
                                '772' => 106,
                                '773' => 107,
                                '774' => 108,
                                '775' => 109,
                                '776' => 110,
                                '777' => 111);
                $i = 0;
                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();
                $getlokaletyper = array();
                foreach($lokaletyper as $lTyper)
                {
                    // $getlokaletyper[$lTyper->id] = $lTyper->lokale_navn;
                    $getlokaletyper[$lTyper->id] = str_replace(['Å','Æ','Ø','å','æ','ø'],['\\u00c5','\\u00c6','\\u00d8','\\u00e5','\\u00e6','\\u00f8'],$lTyper->lokale_navn);
                }

                $getSkabelon_org = DB::table('skabeloner')
                                    ->where('titel','=', @$id)
                                    ->orderby('id','DESC')
                                    ->first();
                $getSkabelon_org = json_decode(json_encode($getSkabelon_org), true);
                
                $getSkabelon_org['foredit_id'] = $foredit_id;
                $skabeloner_foredit_id = DB::table('skabeloner_foredit')->insertGetId($getSkabelon_org);
                // echo '$skabeloner_foredit_id === '.$skabeloner_foredit_id;
                // echo "<pre>";
                // print_r($getSkabelon_org['indhold']);
                // echo "</pre>";
                // die();
                
                $getSkabelon = DB::table('skabeloner_foredit')
                                    ->where('titel','=', @$id)
                                    ->where('skabeloner_foredit_id','=', $skabeloner_foredit_id)
                                    ->where('foredit_id','=', $foredit_id)
                                    ->orderby('id','DESC')
                                    ->first(array('id','titel','relation','template'));

                $skabeloner = DB::table('skabeloner')
                                ->wherein('company_id',array(@$fetchCompany->id))
                                ->where('dato','!=',0)
                                ->where('type','=',9)
                                ->orderby('titel','ASC')
                                ->get();
                
                $dokumenter = DB::table('dokumenter')
                                ->where('company_id','=', @$fetchCompany->id)
                                ->where('dato','!=',0)
                                ->get();
                // echo "<pre>";
                // print_r($lokalerTotal);
                // echo "</pre>";
                // die();           

                return view('tilbud/gulvretnew', [
                                                    'mainheading'        => @$mainheading,
                                                    'has_admin'          => @$has_admin,
                                                    'menu'               => @$menu,
                                                    'foredit_id'         => @$foredit_id,
                                                    'skabeloner_foredit_id'=> @$skabeloner_foredit_id,
                                                    'id'                 => @$id,
                                                    'fetchCompany'       => @$fetchCompany,
                                                    'trans_check'        => @$trans_check,
                                                    'tilbud'             => @$tilbud,
                                                    'data'               => @$data,
                                                    'defaultLokaleTypes' => @$defaultLokaleTypes,
                                                    'defaultLokaleTypes2' => @$defaultLokaleTypes2,
                                                    'defaultLokaleTypes_type' => @$defaultLokaleTypes_type,
                                                    'defaultLokaleTypes2_type2' => @$defaultLokaleTypes2_type2,
                                                    'kunder'             => @$kunder,
                                                    'koder'              => @$koder,
                                                    'koder_reverse'      => @$koder_reverse,
                                                    'i'                  => @$i,
                                                    'lokaletyper'        => @$lokaletyper,
                                                    'getSkabelon'        => @$getSkabelon,
                                                    'skabeloner'         => @$skabeloner,
                                                    'dokumenter'         => @$dokumenter,
                                                    'paid_translation'   => @$paid_translation,
                                                    'paid_new_feature'   => @$paid_new_feature,
                                                    'paid_basisydelse'   => @$paid_basisydelse,
                                                    'lokalerTotal_count' => @$lokalerTotal_count,
                                                    'lokalerTotal'       => @$lokalerTotal,
                                                    'getlokaletyper'     => @$getlokaletyper,
                                                    'lokalerIndex'       => @$lokalerIndex->row_index + 1
                                                ]);
            }
        }
    }
    
    public function savedLokalerLine(Request $request)
    {  
        //Luqman Arshad code
        try 
        {    
            DB::beginTransaction(); 
        
            $input = array();
            $input = @$request->post();
            
            $fetchCompany = array();
            $fetchCompany = $this->fetchCompany();
            
            $check_index = DB::table('tilbud_details_foredit')
                                ->where('tilbud_id','=',@$input['tilbud_id'])
                                ->where('foredit_id','=', @$input['foredit_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('row_key','<>','lokaltid')
                                ->orderby('id','DESC')
                                ->count();
            
            if($check_index > 0)
            {
                $row_index = $check_index + 1;    
            }
            else 
            {
                $row_index = 1;    
            }

            if(@$input['floortype'] == NULL)
            {
                $input['floortype'] = '';
            }
            
            $check_floorcode = DB::table('tilbud_details_foredit')
                                ->where('tilbud_id','=',@$input['tilbud_id'])
                                ->where('foredit_id','=', @$input['foredit_id'])
                                ->where('row_key','<>','lokaltid')
                                ->where('floortype','=',@$input['floortype'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->orderby('id','DESC')
                                ->count();
            if($check_floorcode > 0)
            {
                $floorcode_counter = $check_floorcode + 1;
            }
            else 
            {
                $floorcode_counter = 1;
            }
            if($floorcode_counter < 10)
            {
                $floorcode = '00'.$floorcode_counter;   
            }
            elseif($floorcode_counter < 100)
            {
                $floorcode = '0'.$floorcode_counter;   
            }
            else 
            {
                $floorcode = $floorcode_counter;
            }
            if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
            {
                $row_index = 1500; 
            }
             
            $td_id = DB::table('tilbud_details_foredit')->insertGetId(array(
                                                        'foredit_id' => @$input['foredit_id'],
                                                        'tilbud_id' => @$input['tilbud_id'],
                                                        'row_index' => $row_index,
                                                        'company_id' => $fetchCompany->id,
                                                        'row_key' => @$input['row_key'],
                                                        'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                                        'lokalebetegnelse_trans'=>@$input['lokalebetegnelse_trans'],
                                                        'lokaletype'=>@$input['lokaletype'],
                                                        'kvm'=>@$input['kvm'],
                                                        'hverdag'=>@$input['hverdag'],
                                                        'procent'=>@$input['procent'],
                                                        'floortype'=>@$input['floortype'],
                                                        'floorcode'=>$floorcode,
                                                        'bemaerkning'=>@$input['bemaerkning'],
                                                        'bemaerkning_trans'=>@$input['bemaerkning_trans'],
                                                        'sideskift'=>@$input['sideskift'],
                                                        'sideskift_val'=>@$input['sideskift_val'],
                                                        'lokalerDays' => ''
                                                    ));
            $check_lokaltid = DB::table('tilbud_details_foredit')
                                ->where('foredit_id','=',@$input['foredit_id'])
                                ->where('tilbud_id','=',@$input['tilbud_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('row_key','=','lokaltid')
                                ->orderby('id','DESC')
                                ->count();
            
            if($check_lokaltid <= 0)
            {
                
                DB::table('tilbud_details_foredit')->insert(array(
                                                            'foredit_id' => @$input['foredit_id'],
                                                            'tilbud_id' => @$input['tilbud_id'],
                                                            'row_index' => 1500,
                                                            'row_key' => 'lokaltid',
                                                            'company_id' => $fetchCompany->id,
                                                            'lokalebetegnelse' => '',
                                                            'lokalebetegnelse_trans'=>'',
                                                            'lokaletype'=>'26',
                                                            'kvm'=>'0.00',
                                                            'hverdag'=>'31',
                                                            'procent'=>'100.00',
                                                            'floortype'=>NULL,
                                                            'floorcode'=>'001',
                                                            'bemaerkning'=>'',
                                                            'bemaerkning_trans'=>'',
                                                            'sideskift_val'=>'0',
                                                            'sideskift'=>NULL,
                                                            'lokalerDays' => ''
                                                        ));
            }
         
            DB::commit();
            if(isset($td_id) && $td_id > 0)
            {
                
                return response()->json([
                    'result' => 'Y',
                    'td_id' => $td_id,
                    'foredit_id' => @$input['foredit_id'],
                    'tilbud_id' => @$input['tilbud_id'],
                    'row_key' => @$input['row_key'],
                    'row_index' => $row_index,
                    'lokalebetegnelse' => @$input['lokalebetegnelse'],
                    'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
                    'lokaletype' => @$input['lokaletype'],
                    'kvm' => @$input['kvm'],
                    'floorcode' => $floorcode,
                    'sideskift' => @$input['sideskift'],
                    'sideskift_val' => @$input['sideskift_val']
                ]);
            }
            else
            {
                return response()->json([
                    'result' => 'N'
                ]);
            }
        }
        catch(\Exception $e)
        {
            
            $myretval = "0__Exception__56__IAJTC__".time();
            Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
            DB::rollBack(); 
            return $myretval;
        }

    }

    public function updatedLokalerLineforedit(Request $request)
    {  
        $input = array();
        $input = @$request->post();
        $fetchCompany = array();
        $fetchCompany = $this->fetchCompany();
        $data = json_decode($input['data']);
        if(isset($input['data_type']) && $input['data_type'] == 'C')
        {
            //Luqman Arshad code
            try 
            { 
                DB::beginTransaction();
             
                foreach($data as $i=>$d)
                {
                    if(!empty($d->data_id) &&  $d->data_id != 'lokaltid')
                    {
                        DB::table('tilbud_details_foredit')
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('row_key','=',@$d->data_key)
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('id','=',@$d->data_id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                ->update(array(
                                                'floortype' => @$d->data_floortype,
                                                'floorcode' => @$d->data_floorcode                  
                                                ));                    
                    }  
                }
                DB::commit();
                return '1__C';
            }
            catch(\Exception $e)
            {
                
                $myretval = "0__C__7__AJTC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                DB::rollBack();  
                return $myretval;
                // Log::channel('custom')->critical('0__C__7__AjaxtilbudController__'.$e->getMessage());
                // return "0__C";
            }
        }
        else
        {
            //Luqman Arshad code
            try 
            { 
                DB::beginTransaction();
                foreach($data as $i=>$d)
                {
                    if(!empty($d->data_id) &&  $d->data_id != 'lokaltid')
                    {
                        DB::table('tilbud_details_foredit')
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('row_key','=',@$d->data_key)
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('id','=',@$d->data_id)
                                ->where('tilbud_id','=',@$input['tilbud_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->update(array(
                                                'floortype' => @$d->data_floortype,
                                                'floorcode' => @$d->data_floorcode                  
                                                ));                    
                    }
                }
                DB::commit();
                return '1__E';
            }
            catch(\Exception $e)
            {
                
                $myretval = "0__E__8__AJTC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                DB::rollBack();
                return $myretval;
                // Log::channel('custom')->critical('0__E__8__AjaxtilbudController__'.$e->getMessage());
                // return "0__E";
            }
        }
                
    }

    public function updatedLokalerLine(Request $request)
    { //Luqman Arshad code
        try 
        { 
            DB::beginTransaction();
         
            $input = array();
            $input = @$request->post();

            $fetchCompany = array();
            $fetchCompany = $this->fetchCompany();

            // echo "<pre>";
            // print_r($input);
            // echo "</pre>";
            // die();
            if(@$input['floortype'] == NULL)
            {
                $input['floortype'] = '';
            }
            if(@$input['lokalerDays'] == NULL || $input['lokalerDays'] == '')
            {
                // echo "<pre>";
                // print_r(array(
                //     'row_key' => @$input['row_key'],
                //     'lokalebetegnelse' => @$input['lokalebetegnelse'],
                //     'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
                //     'lokaletype' => @$input['lokaletype'],
                //     'kvm' => @$input['kvm'],
                //     'row_index' => @$input['rowIndex'],
                //     'hverdag' => @$input['hverdag'],
                //     'procent' => @$input['procent'],
                //     'floortype' => @$input['floortype'],
                //     'floorcode' => @$input['floorcode'],
                //     'bemaerkning' => (string)@$input['bemaerkning'],
                //     'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                //     'sideskift_val' => @$input['sideskift_val'],
                //     'sideskift' => @$input['sideskift'],
                //     'lokalerDays' => null
                // ));
                // echo "</pre>";
                // die('dasdasdasd');
                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                {
                    $input['rowIndex'] = 1500; 
                }
                $count = DB::table('tilbud_details_foredit')
                        ->where('id','=',@$input['lokalerId'])
                        ->where('foredit_id', '=', @$input['foredit_id'])
                        ->where('company_id','=',$fetchCompany->id)
                        ->update(array(
                            'row_key' => @$input['row_key'],
                            'lokalebetegnelse' => @$input['lokalebetegnelse'],
                            'lokalebetegnelse_trans'    => @$input['lokalebetegnelse_trans'],
                            'lokaletype' => @$input['lokaletype'],
                            'kvm' => @$input['kvm'],
                            'row_index' => @$input['rowIndex'],
                            'hverdag' => @$input['hverdag'],
                            'procent' => @$input['procent'],
                            'floortype' => @$input['floortype'],
                            'floorcode' => @$input['floorcode'],
                            'bemaerkning' => (string)@$input['bemaerkning'],
                            'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                            'sideskift_val' => @$input['sideskift_val'],
                            'sideskift' => @$input['sideskift'],
                            'lokalerDays' => null
                        ));  
                // die('11111111111 ==== '.$count);
            }
            else 
            {
                // die('222222222222');
                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                {
                    $input['rowIndex'] = 1500; 
                }
                $count = DB::table('tilbud_details_foredit')
                        ->where('id','=',@$input['lokalerId'])
                        ->where('foredit_id', '=', @$input['foredit_id'])
                        ->where('company_id','=',$fetchCompany->id)
                        ->update(array(
                            'row_key' => @$input['row_key'],
                            'lokalebetegnelse' => @$input['lokalebetegnelse'],
                            'lokalebetegnelse_trans'    => @$input['lokalebetegnelse_trans'],
                            'lokaletype' => @$input['lokaletype'],
                            'kvm' => @$input['kvm'],
                            'row_index' => @$input['rowIndex'],
                            'hverdag' => @$input['hverdag'],
                            'procent' => @$input['procent'],
                            'floortype' => @$input['floortype'],
                            'floorcode' => @$input['floorcode'],
                            'bemaerkning' => (string)@$input['bemaerkning'],
                            'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                            'sideskift_val' => @$input['sideskift_val'],
                            'sideskift' => @$input['sideskift']
                        ));
            }
            DB::commit();
            if(isset($count) && $count > 0)
            {
                return response()->json([
                    'result' => 'Y',
                    'hverdag' => @$input['hverdag'],
                    'row_key' => @$input['row_key']
                ]);
            }
            else 
            {
                return response()->json([
                    'result' => 'N'
                ]);
            }
        }
        catch(\Exception $e)
        {
             
            $myretval = "0__Exception__57__IAJTC__".time();
            Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
            DB::rollBack(); 
            return $myretval;
        }
    }
    
    public function savedLokalerLineTemp(Request $request)
    {
        //Luqman Arshad code
        try 
        { 
            DB::beginTransaction();
            $input = array();
            $input = @$request->post();
            
            $fetchCompany = array();
            $fetchCompany = $this->fetchCompany();

            $check_index = DB::table('tilbud_details')
                                ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('row_key','<>','lokaltid')
                                ->orderby('id','DESC')
                                ->count();
            
            if($check_index > 0)
            {
                $row_index = $check_index + 1;    
            }
            else 
            {
                $row_index = 1;    
            }

            if(@$input['floortype'] == NULL)
            {
                $input['floortype'] = '';
            }
            
            $check_floorcode = DB::table('tilbud_details')
                                ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('row_key','<>','lokaltid')
                                ->where('floortype','=',@$input['floortype'])
                                ->orderby('id','DESC')
                                ->count();
            if($check_floorcode > 0)
            {
                $floorcode_counter = $check_floorcode + 1;
            }
            else 
            {
                $floorcode_counter = 1;
            }
            if($floorcode_counter < 10)
            {
                $floorcode = '00'.$floorcode_counter;   
            }
            elseif($floorcode_counter < 100)
            {
                $floorcode = '0'.$floorcode_counter;   
            }
            else 
            {
                $floorcode = $floorcode_counter;
            }
            if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
            {
                $row_index = 1500; 
            }

            $td_id = DB::table('tilbud_details')->insertGetId(array(
                                                        'tilbud_id' => 0,
                                                        'tilbud_temp_id' => @$input['tilbud_id'],
                                                        'company_id' => $fetchCompany->id,
                                                        'row_index' => $row_index,
                                                        'row_key' => @$input['row_key'],
                                                        'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                                        'lokalebetegnelse_trans'=>@$input['lokalebetegnelse_trans'],
                                                        'lokaletype'=>@$input['lokaletype'],
                                                        'kvm'=>@$input['kvm'],
                                                        'hverdag'=>@$input['hverdag'],
                                                        'procent'=>@$input['procent'],
                                                        'floortype'=>@$input['floortype'],
                                                        'floorcode'=>$floorcode,
                                                        'bemaerkning'=>@$input['bemaerkning'],
                                                        'bemaerkning_trans'=>@$input['bemaerkning_trans'],
                                                        'sideskift'=>@$input['sideskift'],
                                                        'sideskift_val'=>@$input['sideskift_val'],
                                                        'lokalerDays' => ''
                                                    ));
            $check_lokaltid = DB::table('tilbud_details')
                                ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('row_key','=','lokaltid')
                                ->orderby('id','DESC')
                                ->count();
            
            if($check_lokaltid <= 0)
            {
                DB::table('tilbud_details')->insert(array(
                                                            'tilbud_id' => 0,
                                                            'tilbud_temp_id' => @$input['tilbud_id'],
                                                            'company_id' => $fetchCompany->id,
                                                            'row_index' => 1500,
                                                            'row_key' => 'lokaltid',
                                                            'lokalebetegnelse' => '',
                                                            'lokalebetegnelse_trans'=>'',
                                                            'lokaletype'=>'26',
                                                            'kvm'=>'0.00',
                                                            'hverdag'=>'31',
                                                            'procent'=>'100.00',
                                                            'floortype'=>NULL,
                                                            'floorcode'=>'001',
                                                            'bemaerkning'=>'',
                                                            'bemaerkning_trans'=>'',
                                                            'sideskift_val'=>'0',
                                                            'sideskift'=>NULL,
                                                            'lokalerDays' => ''
                                                        ));
            }
            
            DB::commit();
            if(isset($td_id) && $td_id > 0)
            {
                return response()->json([
                    'result' => 'Y',
                    'td_id' => $td_id,
                    'tilbud_id' => @$input['tilbud_id'],
                    'row_key' => @$input['row_key'],
                    'row_index' => $row_index,
                    'lokalebetegnelse' => @$input['lokalebetegnelse'],
                    'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
                    'lokaletype' => @$input['lokaletype'],
                    'kvm' => @$input['kvm'],
                    'floorcode' => $floorcode,
                    'sideskift' => @$input['sideskift'],
                    'sideskift_val' => @$input['sideskift_val'],
                    'hverdag' => @$input['hverdag'],
                ]);
            }
            else
            {
                return response()->json([
                    'result' => 'N'
                ]);
            }
        }
        catch(\Exception $e)
        {
            $myretval = "0__Exception__55__IAJTC__".time();
            Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
            DB::rollBack(); 
            return $myretval;
        }

    }
    public function updatedLokalerLineTemp(Request $request)
    {
        //Luqman Arshad code
        try 
        { 
            DB::beginTransaction();
            $input = array();
            $input = @$request->post();
            $fetchCompany = array();
            $fetchCompany = $this->fetchCompany();
            // echo "<pre>";
            // print_r($input);
            // echo "</pre>";
            // die();
            if(@$input['floortype'] == NULL)
            {
                $input['floortype'] = '';
            }
            if(@$input['lokalerDays'] == NULL || $input['lokalerDays'] == '')
            {
                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                {
                    $input['rowIndex'] = 1500; 
                }
                $count = DB::table('tilbud_details')
                            ->where('id','=',@$input['lokalerId'])
                            ->where('company_id','=',$fetchCompany->id)
                            ->update(array(
                                'row_key' => @$input['row_key'],
                                'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                'lokalebetegnelse_trans'    => @$input['lokalebetegnelse_trans'],
                                'lokaletype' => @$input['lokaletype'],
                                'kvm' => @$input['kvm'],
                                'row_index' => @$input['rowIndex'],
                                'hverdag' => @$input['hverdag'],
                                'procent' => @$input['procent'],
                                'floortype' => @$input['floortype'],
                                'floorcode' => @$input['floorcode'],
                                'bemaerkning' => (string)@$input['bemaerkning'],
                                'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                'sideskift_val' => @$input['sideskift_val'],
                                'sideskift' => @$input['sideskift'],
                                'lokalerDays' => null
                            ));
            }
            else
            {
                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                {
                    $input['rowIndex'] = 1500; 
                }
                $count = DB::table('tilbud_details')
                            ->where('id','=',@$input['lokalerId'])
                            ->where('company_id','=',$fetchCompany->id)
                            ->update(array(
                                'row_key' => @$input['row_key'],
                                'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                'lokalebetegnelse_trans'    => @$input['lokalebetegnelse_trans'],
                                'lokaletype' => @$input['lokaletype'],
                                'kvm' => @$input['kvm'],
                                'row_index' => @$input['rowIndex'],
                                'hverdag' => @$input['hverdag'],
                                'procent' => @$input['procent'],
                                'floortype' => @$input['floortype'],
                                'floorcode' => @$input['floorcode'],
                                'bemaerkning' => (string)@$input['bemaerkning'],
                                'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                'sideskift_val' => @$input['sideskift_val'],
                                'sideskift' => @$input['sideskift']
                            ));
            }
            DB::commit();
            if(isset($count) && $count > 0)
            {
                return response()->json([
                    'result' => 'Y',
                    'hverdag' => @$input['hverdag'],
                    'row_key' => @$input['row_key']
                ]);
            }
            else 
            {
                return response()->json([
                    'result' => 'N'
                ]);
            }
        }
        catch(\Exception $e)
        {
            $myretval = "0__Exception__54__IAJTC__".time();
            Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
            DB::rollBack();  
            return $myretval;
        }
    }
    public function savedLine(Request $request)
    {
        // return response('Hello World', 401);
        try 
        {

            $input = array();
            $input = @$request->post();
            $fetchCompany = array();
            $fetchCompany = $this->fetchCompany();
            // echo "<pre>";
            // print_r($input['data']['doc_type']);
            // echo "</pre>";
            // die();
            $temp = 0;
            if(isset($input['kvm']))
            {
                $input['kvm'] = $this->cnv($input['kvm']);
            }

            if(isset($input['procent']))
            {
                $input['procent'] = $this->cnv($input['procent']);
            }
            // $fetchCompany = $this->fetchCompany();
            if(isset($input['tilbud_id']) && $input['tilbud_id'] <= 0)
            {                
                $txtLokalerId = array();
                $txtLokalerValue = array();
                
                if(isset($input['data']['txtLokalerValue']))
                {
                    foreach($input['data']['txtLokalerValue'] as $tlv)
                    {
                        $tlv_arr = array();
                        $tlv_arr = explode('::', $tlv);
                        $txtLokalerId[$tlv_arr[0]] = $tlv_arr[0];
                        $txtLokalerValue[$tlv_arr[0]] = $tlv_arr[1];
                    }
                }

                $txtLokalerId2 = array();
                $txtProgramCode = array();
                if(isset($input['data']['txtLokalerProgramCode']))
                {                    
                    foreach($input['data']['txtLokalerProgramCode'] as $tlv_pc)
                    {
                        $tlv_pc_arr = array();
                        $tlv_pc_arr = explode('::', $tlv_pc);
                        $txtLokalerId2[$tlv_pc_arr[0]] = $tlv_pc_arr[0];
                        $txtProgramCode[$tlv_pc_arr[0]] = $tlv_pc_arr[1];
                    }
                }

                $tilbud_number = $fetchCompany->tilbud_number+1;

                if($input['data']['kundeNewOrOld'] != "kundeOld")
                {
                    $input['data']['kundeid'] = DB::table('kunder_temp')->insertGetId(array(
                                                        'company_id' => $fetchCompany->id,
                                                        'navn' => @$input['data']["firma"],
                                                        'cvr' => @$input['data']["cvr"],
                                                        'adresse' => @$input['data']["adresse"],
                                                        'postnummer' => @$input['data']["postnummer"],
                                                        'by' => @$input['data']["by"],
                                                        'telefon' => @$input['data']["telefon"],
                                                        'email' => @$input['data']["email"],
                                                        'opretet_tid' => time(),
                                                        'seneste_aktivitet' => time(),
                                                        'deaktiveret' => 0,
                                                        'mobiltelefon' => '',
                                                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                                                    ));
                    if(isset($input['data']["kontaktperson"]) && strlen($input['data']["kontaktperson"]) >= 1)
                    {
                        DB::table('kunder_kontaktperson_temp')->insert(array('kunde_id'=>@$input['data']['kundeid'],'mobiltelefon' =>'','navn'=>@$input['data']["kontaktperson"],'telefon'=>'','email'=>''));
                    }
                }

                
                $tilbud_temp = array();
                if(isset($fetchCompany->id))
                {
                    $tilbud_temp['company_id'] = @$fetchCompany->id;
                }
                if(isset($input['data']['kundeid']))
                {
                    $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
                }
                if(isset($input['data']["dato"]))
                {
                    $datoExplode = explode("-",@$input['data']["dato"]);
                    $tilbud_temp['tilbudOprettet'] = mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]);
                    $tilbud_temp['dato'] = @$input['data']['dato'];
                }
                $tilbud_temp['tilbudRettet'] = time();
                if(isset($input['data']["titel"]))
                {
                    $tilbud_temp['titel'] = @$input['data']["titel"];
                }
                if(isset($tilbud_number))
                {
                    $tilbud_temp['tilbud_number'] = $tilbud_number;
                }
                if(isset($input['data']['status']))
                {
                    $tilbud_temp['status'] = @$input['data']['status'];
                }
                if(isset($input['data']['kundeNewOrOld']))
                {
                    $tilbud_temp['kundeNewOrOld'] = @$input['data']['kundeNewOrOld'];
                }
                if(isset($input['data']['ren_hverdag']))
                {
                    $tilbud_temp['ren_hverdag'] = @$input['data']['ren_hverdag'];
                }
                if(isset($input['data']['timeloen']))
                {
                    $tilbud_temp['timeloen'] = @$input['data']['timeloen'];
                }
                if(isset($input['data']['materiale']))
                {
                    $tilbud_temp['materiale'] = @$input['data']['materiale'];
                }
                if(isset($input['data']['loentillaeg']))
                {
                    $tilbud_temp['loentillaeg'] = @$input['data']['loentillaeg'];
                }
                if(isset($input['data']['medarbjeder']))
                {
                    $tilbud_temp['medarbjeder'] = @$input['data']['medarbjeder'];
                }
                if(isset($input['data']['aften']))
                {
                    $tilbud_temp['aften'] = @$input['data']['aften'];
                }
                if(isset($input['data']['nat']))
                {
                    $tilbud_temp['nat'] = @$input['data']['nat'];
                }
                if(isset($input['data']['weekend']))
                {
                    $tilbud_temp['weekend'] = @$input['data']['weekend'];
                }
                if(isset($input['data']['lokaletypeValue']))
                {
                    $tilbud_temp['lokaletypeValue'] = @$input['data']['lokaletypeValue'];
                }
                
                if(isset($input['data']['extraAntalKvadratmeter']))
                {
                    $tilbud_temp['extraAntalKvadratmeter'] = @$input['data']['extraAntalKvadratmeter'];
                }
                else
                {
                    $tilbud_temp['extraAntalKvadratmeter'] = '';
                }

                if(isset($input['data']['extraKvadratmeterPris']))
                {
                    $tilbud_temp['extraKvadratmeterPris'] = @$input['data']['extraKvadratmeterPris'];
                }
                else
                {
                    $tilbud_temp['extraKvadratmeterPris'] = '';
                }
                if(isset($input['data']['extraTidsforbrug']))
                {
                    $tilbud_temp['extraTidsforbrug'] = @$input['data']['extraTidsforbrug'];
                }
                else
                {
                    $tilbud_temp['extraTidsforbrug'] = '';
                }
                if(isset($input['data']['extraTimepris']))
                {
                    $tilbud_temp['extraTimepris'] = @$input['data']['extraTimepris'];
                }
                else
                {
                    $tilbud_temp['extraTimepris'] = '';
                }
                
                
                if(isset($input['data']['extraHoved']))
                {
                    $tilbud_temp['extraHoved'] = @$input['data']['extraHoved'];
                }
                else
                {
                    $tilbud_temp['extraHoved'] = '';                    
                }
                if(isset($input['data']['extraHovedNote']))
                {
                    $tilbud_temp['extraHovedNote'] = @$input['data']['extraHovedNote'];
                }
                else
                {
                    $tilbud_temp['extraHovedNote'] = '';
                }

                if(isset($input['data']['extraKoersel']))
                {
                    $tilbud_temp['extraKoersel'] = @$input['data']['extraKoersel'];
                }
                else
                {
                    $tilbud_temp['extraKoersel'] = '';
                }
                if(isset($input['data']['extraKoerselNote']))
                {
                    $tilbud_temp['extraKoerselNote'] = @$input['data']['extraKoerselNote'];
                }
                else
                {
                    $tilbud_temp['extraKoerselNote'] = '';
                }
                if(isset($input['data']['extraRent']))
                {
                    $tilbud_temp['extraRent'] = @$input['data']['extraRent'];
                }
                else
                {
                    $tilbud_temp['extraRent'] = '';
                }
                if(isset($input['data']['extraRentNote']))
                {
                    $tilbud_temp['extraRentNote'] = @$input['data']['extraRentNote'];
                }
                else
                {
                    $tilbud_temp['extraRentNote'] = '';
                }
                if(isset($input['data']['extraOevrige']))
                {
                    $tilbud_temp['extraOevrige'] = @$input['data']['extraOevrige'];
                }
                else
                {
                    $tilbud_temp['extraOevrige'] = '';
                }
                if(isset($input['data']['extraOevrigeNote']))
                {
                    $tilbud_temp['extraOevrigeNote'] = @$input['data']['extraOevrigeNote'];
                }
                else
                {
                    $tilbud_temp['extraOevrigeNote'] = '';
                }
                if(isset($input['data']['extraPeriod']))
                {
                    $tilbud_temp['extraPeriod'] = @$input['data']['extraPeriod'];
                }
                else
                {
                    $tilbud_temp['extraPeriod'] = '';
                }
                if(isset($input['data']['extraPeriodNote']))
                {
                    $tilbud_temp['extraPeriodNote'] = @$input['data']['extraPeriodNote'];
                }
                else
                {
                    $tilbud_temp['extraPeriodNote'] = '';
                }
                if(isset($input['data']['extraTime']))
                {
                    $tilbud_temp['extraTime'] = @$input['data']['extraTime'];
                }
                else
                {
                    $tilbud_temp['extraTime'] = '';
                }
                if(isset($input['data']['extraTimeNote']))
                {
                    $tilbud_temp['extraTimeNote'] = @$input['data']['extraTimeNote'];
                }
                else
                {
                    $tilbud_temp['extraTimeNote'] = '';
                }
                if(isset($input['data']['extraWalking']))
                {
                    $tilbud_temp['extraWalking'] = @$input['data']['extraWalking'];
                }
                else
                {
                    $tilbud_temp['extraWalking'] = '';   
                }
                if(isset($input['data']['extraWalkingNote']))
                {
                    $tilbud_temp['extraWalkingNote'] = @$input['data']['extraWalkingNote'];
                }
                else
                {
                    $tilbud_temp['extraWalkingNote'] = '';
                }
                if(isset($input['data']['calculatedtimeHour']))
                {
                    $tilbud_temp['calculatedtimeHour'] = @$input['data']['calculatedtimeHour'];
                }
                if(isset($input['data']['calculatedtimeMin']))
                {
                    $tilbud_temp['calculatedtimeMin'] = @$input['data']['calculatedtimeMin'];
                }
                if(isset($input['data']['timeBonusAften']))
                {
                    $tilbud_temp['timeBonusAften'] = @$input['data']['timeBonusAften'];
                }
                else
                {
                    $tilbud_temp['timeBonusAften'] = '';
                }
                if(isset($input['data']['timeBonusNat']))
                {
                    $tilbud_temp['timeBonusNat'] = @$input['data']['timeBonusNat'];
                }
                else
                {
                    $tilbud_temp['timeBonusNat'] = '';
                }
                if(isset($input['data']['timeBonusWeekend']))
                {
                    $tilbud_temp['timeBonusWeekend'] = @$input['data']['timeBonusWeekend'];
                }
                else
                {
                    $tilbud_temp['timeBonusWeekend'] = '';
                }
                if(isset($input['data']['calculatedprice']))
                {
                    $tilbud_temp['calculatedprice'] = @$input['data']['calculatedprice'];
                }
                else
                {
                    $tilbud_temp['calculatedprice'] = '';
                }
                if(isset($input['data']['skabelon']))
                {
                    $tilbud_temp['skabelon'] = @$input['data']['skabelon'];
                }
                if(isset($input['data']['dokumenterSorted']))
                {
                    $tilbud_temp['dokumenterSorted'] = @$input['data']['dokumenterSorted'];
                }
                if(isset($input['data']['dokumenterSorted_cus']))
                {
                    $tilbud_temp['dokumenterSorted_cus'] = @$input['data']['dokumenterSorted_cus'];
                }
                if(isset($input['data']['old_template_selected']))
                {
                    $tilbud_temp['old_template_selected'] = @$input['data']['old_template_selected'];
                }
                if(isset($input['data']['new_template_selected']))
                {
                    $tilbud_temp['new_template_selected'] = @$input['data']['new_template_selected'];
                }
                if(isset($input['data']['dokumenterSorted_cus_smp_new']))
                {
                    $tilbud_temp['dokumenterSorted_cus_smp_new'] = @$input['data']['dokumenterSorted_cus_smp_new'];
                }
                if(isset($input['data']['priceNormal']))
                {
                    $tilbud_temp['priceNormal'] = @$input['data']['priceNormal'];
                }
                if(isset($input['data']['priceVindueIndvendige']))
                {
                    $tilbud_temp['priceVindueIndvendige'] = @$input['data']['priceVindueIndvendige'];
                }
                if(isset($input['data']['priceVindueUdvendige']))
                {
                    $tilbud_temp['priceVindueUdvendige'] = @$input['data']['priceVindueUdvendige'];
                }
                if(isset($input['data']['priceVindueInterne']))
                {
                    $tilbud_temp['priceVindueInterne'] = @$input['data']['priceVindueInterne'];
                }
                if(isset($input['data']['priceVindueAfrensning']))
                {
                    $tilbud_temp['priceVindueAfrensning'] = @$input['data']['priceVindueAfrensning'];
                }
                if(isset($input['data']['priceVindueAndet']))
                {
                    $tilbud_temp['priceVindueAndet'] = @$input['data']['priceVindueAndet'];
                }
                if(isset($input['data']['priceGulv']))
                {
                    $tilbud_temp['priceGulv'] = @$input['data']['priceGulv'];
                }
                if(isset($input['data']['submit']))
                {
                    $tilbud_temp['submit'] = @$input['data']['submit'];
                }
                if(isset($input['data']['extraVindueFortjeneste']))
                {
                    $tilbud_temp['extraVindueFortjeneste'] = @$input['data']['extraVindueFortjeneste'];
                }
                if(isset($input['data']['extraVindueIndvendige']))
                {
                    $tilbud_temp['extraVindueIndvendige'] = @$input['data']['extraVindueIndvendige'];
                }
                if(isset($input['data']['extraVindueIndvendigecalculatedprice']))
                {
                    $tilbud_temp['extraVindueIndvendigecalculatedprice'] = @$input['data']['extraVindueIndvendigecalculatedprice'];
                }
                if(isset($input['data']['extraVindueUdvendige']))
                {
                    $tilbud_temp['extraVindueUdvendige'] = @$input['data']['extraVindueUdvendige'];
                }
                if(isset($input['data']['extraVindueUdvendigecalculatedprice']))
                {
                    $tilbud_temp['extraVindueUdvendigecalculatedprice'] = @$input['data']['extraVindueUdvendigecalculatedprice'];
                }
                if(isset($input['data']['extraVindueInterne']))
                {
                    $tilbud_temp['extraVindueInterne'] = @$input['data']['extraVindueInterne'];
                }
                if(isset($input['data']['extraVindueInternecalculatedprice']))
                {
                    $tilbud_temp['extraVindueInternecalculatedprice'] = @$input['data']['extraVindueInternecalculatedprice'];
                }
                if(isset($input['data']['extraVindueAfrensning']))
                {
                    $tilbud_temp['extraVindueAfrensning'] = @$input['data']['extraVindueAfrensning'];
                }
                if(isset($input['data']['extraVindueAfrensningcalculatedprice']))
                {
                    $tilbud_temp['extraVindueAfrensningcalculatedprice'] = @$input['data']['extraVindueAfrensningcalculatedprice'];
                }
                if(isset($input['data']['extraVindueAndet']))
                {
                    $tilbud_temp['extraVindueAndet'] = @$input['data']['extraVindueAndet'];
                }
                if(isset($input['data']['extraVindueAndetcalculatedprice']))
                {
                    $tilbud_temp['extraVindueAndetcalculatedprice'] = @$input['data']['extraVindueAndetcalculatedprice'];
                }
                if(isset($input['data']['extraGulvPolish']))
                {
                    $tilbud_temp['extraGulvPolish'] = @$input['data']['extraGulvPolish'];
                }
                if(isset($input['data']['extraGulvOliering']))
                {
                    $tilbud_temp['extraGulvOliering'] = @$input['data']['extraGulvOliering'];
                }

                if(isset($input['data']['extraGulvOpskuring']))
                {
                    $tilbud_temp['extraGulvOpskuring'] = @$input['data']['extraGulvOpskuring'];
                }
                if(isset($input['data']['extraGulvPolering']))
                {
                    $tilbud_temp['extraGulvPolering'] = @$input['data']['extraGulvPolering'];
                }
                if(isset($input['data']['extraGulvAfrensning']))
                {
                    $tilbud_temp['extraGulvAfrensning'] = @$input['data']['extraGulvAfrensning'];
                }
                if(isset($input['data']['extraGulvFortjeneste']))
                {
                    $tilbud_temp['extraGulvFortjeneste'] = @$input['data']['extraGulvFortjeneste'];
                }
                if(isset($input['data']['calculatedpriceGulv']))
                {
                    $tilbud_temp['calculatedpriceGulv'] = @$input['data']['calculatedpriceGulv'];
                }
                if(isset($input['data']['need_lokalekode_val']))
                {
                    $tilbud_temp['need_lokalekode_val'] = @$input['data']['need_lokalekode_val'];
                }

                if(isset($input['data']['txtLokalerValue']))
                {
                    $tilbud_temp['txtLokalerId'] = json_encode(@$txtLokalerId);
                    $tilbud_temp['txtLokalerValue'] = json_encode(@$txtLokalerValue);
                    $tilbud_temp['defaultLokaleProcent'] = json_encode(@$txtLokalerValue);
                }

                if(isset($input['data']['txtLokalerProgramCode']))
                {
                    $tilbud_temp['txtLokalerId2'] = json_encode(@$txtLokalerId2);
                    $tilbud_temp['txtProgramCode'] = json_encode(@$txtProgramCode);
                    $tilbud_temp['defaultLokaleProgramCode'] = json_encode(@$txtProgramCode);
                }
                
                if(isset($input['data']['helligdagstillaeg']))
                {
                    $tilbud_temp['helligdagstillaeg'] = @$input['data']['helligdagstillaeg'];
                }

                if(isset($input['data']['extraHelligdagstillaeg']))
                {
                    $tilbud_temp['extraHelligdagstillaeg'] = @$input['data']['extraHelligdagstillaeg'];
                }
                else
                {
                    $tilbud_temp['extraHelligdagstillaeg'] = '';
                }
                if(isset($input['data']['opretcommentNote']))
                {
                    $tilbud_temp['opretcommentNote'] = @$input['data']['opretcommentNote'];
                }
                else
                {
                    $tilbud_temp['opretcommentNote'] = '';
                }

                if(isset($input['data']['extraHelligdagstillaegNote']))
                {
                    $tilbud_temp['extraHelligdagstillaegNote'] = @$input['data']['extraHelligdagstillaegNote'];
                }
                else
                {
                    $tilbud_temp['extraHelligdagstillaegNote'] = '';
                }

                $indexregulering = '';
                if(isset($input['data']['indexreguleringPercentageArray']) && !empty($input['data']['indexreguleringPercentageArray']))
                {
                    $indexreguleringPercentage = $input['data']['indexreguleringPercentageArray'];
                    $indexreguleringTotal = $input['data']['indexreguleringTotalArray'];
                    $indexreguleringYear = $input['data']['indexreguleringYearArray'];
                    
                    
                    foreach($indexreguleringPercentage as $i_index=>$indexreguleringPercentage2)
                    {
                        if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
                        {
                            if($i_index != 0)
                            {
                                $indexregulering.= ',';
                            }
                            
                            $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                        
                            if(isset($indexreguleringPercentage[$i_index]))
                            {
                                $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
                            }

                            if(isset($indexreguleringTotal[$i_index]))
                            {
                                $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
                            }
                        }                
                    }

                }

                if(isset($indexregulering))
                {
                    $tilbud_temp['indexregulering'] = @$indexregulering;
                }

                if(isset($input['data']['block']))
                {
                    $tilbud_temp['hovedrengoring_type'] = @$input['data']['block'];
                }

                if(isset($tilbud_temp['hovedrengoring_type']) && $tilbud_temp['hovedrengoring_type'] == 1)
                {
                    if(isset($input['data']['extraAntalKvadratmeter']))
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraAntalKvadratmeter'];
                    }
                    else
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = '';
                    }
                    if(isset($input['data']['extraKvadratmeterPris']))
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraKvadratmeterPris'];
                    }
                    else
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = '';
                    }
                    if(isset($input['data']['extraFortjenesteHovedrengoring1']))
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring1'];
                    }
                    else
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = '';
                    }
                    if(isset($input['data']['extraCalculatedHovedrengoring1']))
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring1'];
                    }
                    else
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = '';
                    }
                }
                else 
                {
                    if(isset($input['data']['extraTidsforbrug']))
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraTidsforbrug'];
                    }
                    else
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = '';
                    }
                    if(isset($input['data']['extraTimepris']))
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraTimepris'];
                    }
                    else
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = '';
                    }
                    if(isset($input['data']['extraFortjenesteHovedrengoring2']))
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring2'];
                    }
                    else
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = '';
                    }
                    if(isset($input['data']['extraCalculatedHovedrengoring2']))
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring2'];
                    }
                    else
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = '';
                    }
                }
                if(isset($input['data']['basisydelse1_cb']))
                {
                    $tilbud_temp['basisydelse1_cb'] = @$input['data']['basisydelse1_cb'];
                }
                if(isset($input['data']['basisydelse1_txt']))
                {
                    $tilbud_temp['basisydelse1_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse1_txt']));
                }
                else
                {
                    $tilbud_temp['basisydelse1_txt'] = 0;
                }

                if(isset($input['data']['basisydelse1_detail']))
                {
                    $tilbud_temp['basisydelse1_detail'] = @$input['data']['basisydelse1_detail'];
                }
                if(isset($input['data']['basisydelse2_cb']))
                {
                    $tilbud_temp['basisydelse2_cb'] = @$input['data']['basisydelse2_cb'];
                }
                if(isset($input['data']['basisydelse2_txt']))
                {
                    $tilbud_temp['basisydelse2_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse2_txt']));
                }
                else
                {
                    $tilbud_temp['basisydelse2_txt'] = 0;
                }

                if(isset($input['data']['basisydelse2_detail']))
                {
                    $tilbud_temp['basisydelse2_detail'] = @$input['data']['basisydelse2_detail'];
                }
                if(isset($input['data']['basisydelse3_cb']))
                {
                    $tilbud_temp['basisydelse3_cb'] = @$input['data']['basisydelse3_cb'];
                }
                if(isset($input['data']['basisydelse3_txt']))
                {
                    $tilbud_temp['basisydelse3_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse3_txt']));
                }
                else
                {
                    $tilbud_temp['basisydelse3_txt'] = 0;
                }
                if(isset($input['data']['basisydelse3_detail']))
                {
                    $tilbud_temp['basisydelse3_detail'] = @$input['data']['basisydelse3_detail'];
                }

                if(isset($input['data']['elektriker_cb']))
                {
                    $tilbud_temp['elektriker_cb'] = @$input['data']['elektriker_cb'];
                }
                if(isset($input['data']['vvs_cb']))
                {
                    $tilbud_temp['vvs_cb'] = @$input['data']['vvs_cb'];
                }
                if(isset($input['data']['kloak_service_cb']))
                {
                    $tilbud_temp['kloak_service_cb'] = @$input['data']['kloak_service_cb'];
                }
                if(isset($input['data']['tomrer_cb']))
                {
                    $tilbud_temp['tomrer_cb'] = @$input['data']['tomrer_cb'];
                }
                if(isset($input['data']['ventilation_cb']))
                {
                    $tilbud_temp['ventilation_cb'] = @$input['data']['ventilation_cb'];
                }
                if(isset($input['data']['maler_cb']))
                {
                    $tilbud_temp['maler_cb'] = @$input['data']['maler_cb'];
                }
                if(isset($input['data']['murer_cb']))
                {
                    $tilbud_temp['murer_cb'] = @$input['data']['murer_cb'];
                }
                if(isset($input['data']['facaderensFliserens_cb']))
                {
                    $tilbud_temp['facaderensFliserens_cb'] = @$input['data']['facaderensFliserens_cb'];
                }
                if(isset($input['data']['glarmester_cb']))
                {
                    $tilbud_temp['glarmester_cb'] = @$input['data']['glarmester_cb'];
                }
                if(isset($input['data']['Porte_cb']))
                {
                    $tilbud_temp['Porte_cb'] = @$input['data']['Porte_cb'];
                }
                if(isset($input['data']['gulve_cb']))
                {
                    $tilbud_temp['gulve_cb'] = @$input['data']['gulve_cb'];
                }
                if(isset($input['data']['rengoring_cb']))
                {
                    $tilbud_temp['rengoring_cb'] = @$input['data']['rengoring_cb'];
                }
                if(isset($input['data']['Vicevrt_cb']))
                {
                    $tilbud_temp['Vicevrt_cb'] = @$input['data']['Vicevrt_cb'];
                }
                if(isset($input['data']['materialer_cb']))
                {
                    $tilbud_temp['materialer_cb'] = @$input['data']['materialer_cb'];
                }
                $input['tilbud_id'] = DB::table('tilbud_temp')->insertgetid($tilbud_temp);

                if($input['data']['skabelon'] == "basis" || $input['data']['skabelon'] == "premium")
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('titel','=',$input['data']['skabelon'])
                                    ->where('company_id','=',0)
                                    ->orderby('id','ASC')
                                    ->first(array('id','indhold','custom_template','type'));
                    
                    $selected_template = $input['data']['skabelon'];
                }
                else 
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('id','=',$input['data']['skabelon'])
                                    ->orderby('id','DESC')
                                    ->first(array('id','indhold','titel','custom_template','type'));

                    $selected_template = $skabelon->titel;
                }
                // die('Insert skabeloner_temp');
                DB::table('skabeloner_temp')->insert(array(
                    'company_id' => $fetchCompany->id,
                    'dato' => 0,
                    'titel' => $input['tilbud_id'],
                    'template' => $selected_template,
                    'custom_template'=>$skabelon->custom_template,
                    'type' => $skabelon->type,
                    'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                    'indhold' => $skabelon->indhold,
                    'assign' => ''
                ));

                $check_lokaltid = DB::table('tilbud_details_foredit')
                                    ->where('tilbud_temp_id','=',$input['tilbud_id'])
                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('row_key','=','lokaltid')
                                    ->orderby('id','DESC')
                                    ->count();
                if($check_lokaltid <= 0)
                {
                    $row_index = @$input['row_index'] +1;
                    if(isset($input['call']) && $input['call'] > 0)
                    {
                        DB::table('tilbud_details_foredit')->insert(array(
                                                                    'foredit_id' => @$input['foredit_id'],
                                                                    'tilbud_id' => 0,
                                                                    'tilbud_temp_id' => $input['tilbud_id'],
                                                                    // 'row_index' => $row_index,
                                                                    'row_index' => 1500,
                                                                    'company_id' => $fetchCompany->id,
                                                                    'row_key' => 'lokaltid',
                                                                    'lokalebetegnelse' => '',
                                                                    'lokalebetegnelse_trans'=>'',
                                                                    'lokaletype'=>'26',
                                                                    'kvm'=>'0.00',
                                                                    'hverdag'=>'31',
                                                                    'procent'=>'100.00',
                                                                    'floortype'=>NULL,
                                                                    'floorcode'=>'001',
                                                                    'bemaerkning'=>'',
                                                                    'bemaerkning_trans'=>'',
                                                                    'sideskift_val'=>'0',
                                                                    'sideskift'=>NULL,
                                                                    'lokalerDays' => ''
                                                                ));
                    }
                    else 
                    {
                        
                        DB::table('tilbud_details_foredit')->insert(array(
                                                                    'foredit_id' => @$input['foredit_id'],
                                                                    'tilbud_id' => 0,
                                                                    'tilbud_temp_id' => $input['tilbud_id'],
                                                                    // 'row_index' => $row_index,
                                                                    'row_index' => 1500,
                                                                    'company_id' => $fetchCompany->id,
                                                                    'row_key' => 'lokaltid',
                                                                    'lokalebetegnelse' => '',
                                                                    'lokalebetegnelse_trans'=>'',
                                                                    'lokaletype'=>'26',
                                                                    'kvm'=>'0.00',
                                                                    'hverdag'=>'31',
                                                                    'procent'=>'100.00',
                                                                    'floortype'=>NULL,
                                                                    'floorcode'=>'001',
                                                                    'bemaerkning'=>'',
                                                                    'bemaerkning_trans'=>'',
                                                                    'sideskift_val'=>'0',
                                                                    'sideskift'=>NULL
                                                                ));
                    }
                }
                $temp = 1; 
                // return '0__3211';  
                  
            }
            else 
            {
                // die('Imran Stop 444444444444444444444444444444');
                $txtLokalerId = array();
                $txtLokalerValue = array();
                
                if(isset($input['data']['txtLokalerValue']))
                {
                    foreach($input['data']['txtLokalerValue'] as $tlv)
                    {
                        $tlv_arr = array();
                        $tlv_arr = explode('::', $tlv);
                        $txtLokalerId[$tlv_arr[0]] = $tlv_arr[0];
                        $txtLokalerValue[$tlv_arr[0]] = $tlv_arr[1];
                    }
                }
                
                $txtLokalerId2 = array();
                $txtProgramCode = array();
                if(isset($input['data']['txtLokalerProgramCode']))
                {                    
                    foreach($input['data']['txtLokalerProgramCode'] as $tlv_pc)
                    {
                        $tlv_pc_arr = array();
                        $tlv_pc_arr = explode('::', $tlv_pc);
                        $txtLokalerId2[$tlv_pc_arr[0]] = $tlv_pc_arr[0];
                        $txtProgramCode[$tlv_pc_arr[0]] = $tlv_pc_arr[1];
                    }
                }
                $tilbud_temp = array();
                if(isset($fetchCompany->id))
                {
                    $tilbud_temp['company_id'] = @$fetchCompany->id;
                }
                if(isset($input['data']['kundeid']))
                {
                    $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
                }
                if(isset($input['data']["dato"]))
                {
                    $datoExplode = explode("-",@$input['data']["dato"]);
                    $tilbud_temp['tilbudOprettet'] = mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]);
                    $tilbud_temp['dato'] = @$input['data']['dato'];
                }
                $tilbud_temp['tilbudRettet'] = time();
                if(isset($input['data']["titel"]))
                {
                    $tilbud_temp['titel'] = @$input['data']["titel"];
                }
                if(isset($input['data']['status']))
                {
                    $tilbud_temp['status'] = @$input['data']['status'];
                }
                if(isset($input['data']['kundeNewOrOld']))
                {
                    $tilbud_temp['kundeNewOrOld'] = @$input['data']['kundeNewOrOld'];
                }
                if(isset($input['data']['ren_hverdag']))
                {
                    $tilbud_temp['ren_hverdag'] = @$input['data']['ren_hverdag'];
                }
                if(isset($input['data']['timeloen']))
                {
                    $tilbud_temp['timeloen'] = @$input['data']['timeloen'];
                }
                if(isset($input['data']['materiale']))
                {
                    $tilbud_temp['materiale'] = @$input['data']['materiale'];
                }
                if(isset($input['data']['loentillaeg']))
                {
                    $tilbud_temp['loentillaeg'] = @$input['data']['loentillaeg'];
                }
                if(isset($input['data']['medarbjeder']))
                {
                    $tilbud_temp['medarbjeder'] = @$input['data']['medarbjeder'];
                }
                if(isset($input['data']['aften']))
                {
                    $tilbud_temp['aften'] = @$input['data']['aften'];
                }
                if(isset($input['data']['nat']))
                {
                    $tilbud_temp['nat'] = @$input['data']['nat'];
                }
                if(isset($input['data']['weekend']))
                {
                    $tilbud_temp['weekend'] = @$input['data']['weekend'];
                }
                if(isset($input['data']['lokaletypeValue']))
                {
                    $tilbud_temp['lokaletypeValue'] = @$input['data']['lokaletypeValue'];
                }

                
                if(isset($input['data']['extraAntalKvadratmeter']))
                {
                    $tilbud_temp['extraAntalKvadratmeter'] = @$input['data']['extraAntalKvadratmeter'];
                }
                else
                {
                    $tilbud_temp['extraAntalKvadratmeter'] = '';
                }
                if(isset($input['data']['extraKvadratmeterPris']))
                {
                    $tilbud_temp['extraKvadratmeterPris'] = @$input['data']['extraKvadratmeterPris'];
                }
                else
                {
                    $tilbud_temp['extraKvadratmeterPris'] = '';
                }
                if(isset($input['data']['extraTidsforbrug']))
                {
                    $tilbud_temp['extraTidsforbrug'] = @$input['data']['extraTidsforbrug'];
                }
                else
                {
                    $tilbud_temp['extraTidsforbrug'] = '';
                }
                if(isset($input['data']['extraTimepris']))
                {
                    $tilbud_temp['extraTimepris'] = @$input['data']['extraTimepris'];
                }
                else
                {
                    $tilbud_temp['extraTimepris'] = '';
                }

                if(isset($input['data']['extraHoved']))
                {
                    $tilbud_temp['extraHoved'] = @$input['data']['extraHoved'];
                }
                else
                {
                    $tilbud_temp['extraHoved'] = '';                    
                }

                if(isset($input['data']['extraHovedNote']))
                {
                    $tilbud_temp['extraHovedNote'] = @$input['data']['extraHovedNote'];
                }
                else
                {
                    $tilbud_temp['extraHovedNote'] = '';
                }

                if(isset($input['data']['extraKoersel']))
                {
                    $tilbud_temp['extraKoersel'] = @$input['data']['extraKoersel'];
                }
                else
                {
                    $tilbud_temp['extraKoersel'] = '';
                }
                if(isset($input['data']['extraKoerselNote']))
                {
                    $tilbud_temp['extraKoerselNote'] = @$input['data']['extraKoerselNote'];
                }
                else
                {
                    $tilbud_temp['extraKoerselNote'] = '';
                }
                if(isset($input['data']['extraRent']))
                {
                    $tilbud_temp['extraRent'] = @$input['data']['extraRent'];
                }
                else
                {
                    $tilbud_temp['extraRent'] = '';
                }
                if(isset($input['data']['extraRentNote']))
                {
                    $tilbud_temp['extraRentNote'] = @$input['data']['extraRentNote'];
                }
                else
                {
                    $tilbud_temp['extraRentNote'] = '';
                }
                if(isset($input['data']['extraOevrige']))
                {
                    $tilbud_temp['extraOevrige'] = @$input['data']['extraOevrige'];
                }
                else
                {
                    $tilbud_temp['extraOevrige'] = '';
                }
                if(isset($input['data']['extraOevrigeNote']))
                {
                    $tilbud_temp['extraOevrigeNote'] = @$input['data']['extraOevrigeNote'];
                }
                else
                {
                    $tilbud_temp['extraOevrigeNote'] = '';
                }
                if(isset($input['data']['extraPeriod']))
                {
                    $tilbud_temp['extraPeriod'] = @$input['data']['extraPeriod'];
                }
                else
                {
                    $tilbud_temp['extraPeriod'] = '';
                }
                if(isset($input['data']['extraPeriodNote']))
                {
                    $tilbud_temp['extraPeriodNote'] = @$input['data']['extraPeriodNote'];
                }
                else
                {
                    $tilbud_temp['extraPeriodNote'] = '';
                }
                if(isset($input['data']['extraTime']))
                {
                    $tilbud_temp['extraTime'] = @$input['data']['extraTime'];
                }
                else
                {
                    $tilbud_temp['extraTime'] = '';   
                }
                if(isset($input['data']['extraTimeNote']))
                {
                    $tilbud_temp['extraTimeNote'] = @$input['data']['extraTimeNote'];
                }
                else
                {
                    $tilbud_temp['extraTimeNote'] = '';
                }
                if(isset($input['data']['extraWalking']))
                {
                    $tilbud_temp['extraWalking'] = @$input['data']['extraWalking'];
                }
                else
                {
                    $tilbud_temp['extraWalking'] = '';
                }
                if(isset($input['data']['extraWalkingNote']))
                {
                    $tilbud_temp['extraWalkingNote'] = @$input['data']['extraWalkingNote'];
                }
                else
                {
                    $tilbud_temp['extraWalkingNote'] = '';
                }
                if(isset($input['data']['calculatedtimeHour']))
                {
                    $tilbud_temp['calculatedtimeHour'] = @$input['data']['calculatedtimeHour'];
                }
                if(isset($input['data']['calculatedtimeMin']))
                {
                    $tilbud_temp['calculatedtimeMin'] = @$input['data']['calculatedtimeMin'];
                }
                if(isset($input['data']['timeBonusAften']))
                {
                    $tilbud_temp['timeBonusAften'] = @$input['data']['timeBonusAften'];
                }
                else
                {
                    $tilbud_temp['timeBonusAften'] = '';
                }
                if(isset($input['data']['timeBonusNat']))
                {
                    $tilbud_temp['timeBonusNat'] = @$input['data']['timeBonusNat'];
                }
                else
                {
                    $tilbud_temp['timeBonusNat'] = '';
                }
                if(isset($input['data']['timeBonusWeekend']))
                {
                    $tilbud_temp['timeBonusWeekend'] = @$input['data']['timeBonusWeekend'];
                }
                else
                {
                    $tilbud_temp['timeBonusWeekend'] = '';
                }
                if(isset($input['data']['calculatedprice']))
                {
                    $tilbud_temp['calculatedprice'] = @$input['data']['calculatedprice'];
                }
                else
                {
                    $tilbud_temp['calculatedprice'] = '';   
                }
                if(isset($input['data']['skabelon']))
                {
                    $tilbud_temp['skabelon'] = @$input['data']['skabelon'];
                }
                if(isset($input['data']['dokumenterSorted']))
                {
                    $tilbud_temp['dokumenterSorted'] = @$input['data']['dokumenterSorted'];
                }
                if(isset($input['data']['dokumenterSorted_cus']))
                {
                    $tilbud_temp['dokumenterSorted_cus'] = @$input['data']['dokumenterSorted_cus'];
                }
                if(isset($input['data']['old_template_selected']))
                {
                    $tilbud_temp['old_template_selected'] = @$input['data']['old_template_selected'];
                }
                if(isset($input['data']['new_template_selected']))
                {
                    $tilbud_temp['new_template_selected'] = @$input['data']['new_template_selected'];
                }
                if(isset($input['data']['dokumenterSorted_cus_smp_new']))
                {
                    $tilbud_temp['dokumenterSorted_cus_smp_new'] = @$input['data']['dokumenterSorted_cus_smp_new'];
                }
                if(isset($input['data']['priceNormal']))
                {
                    $tilbud_temp['priceNormal'] = @$input['data']['priceNormal'];
                }
                if(isset($input['data']['priceVindueIndvendige']))
                {
                    $tilbud_temp['priceVindueIndvendige'] = @$input['data']['priceVindueIndvendige'];
                }
                if(isset($input['data']['priceVindueUdvendige']))
                {
                    $tilbud_temp['priceVindueUdvendige'] = @$input['data']['priceVindueUdvendige'];
                }
                if(isset($input['data']['priceVindueInterne']))
                {
                    $tilbud_temp['priceVindueInterne'] = @$input['data']['priceVindueInterne'];
                }
                if(isset($input['data']['priceVindueAfrensning']))
                {
                    $tilbud_temp['priceVindueAfrensning'] = @$input['data']['priceVindueAfrensning'];
                }
                if(isset($input['data']['priceVindueAndet']))
                {
                    $tilbud_temp['priceVindueAndet'] = @$input['data']['priceVindueAndet'];
                }
                if(isset($input['data']['priceGulv']))
                {
                    $tilbud_temp['priceGulv'] = @$input['data']['priceGulv'];
                }
                if(isset($input['data']['submit']))
                {
                    $tilbud_temp['submit'] = @$input['data']['submit'];
                }
                if(isset($input['data']['extraVindueFortjeneste']))
                {
                    $tilbud_temp['extraVindueFortjeneste'] = @$input['data']['extraVindueFortjeneste'];
                }
                if(isset($input['data']['extraVindueIndvendige']))
                {
                    $tilbud_temp['extraVindueIndvendige'] = @$input['data']['extraVindueIndvendige'];
                }
                if(isset($input['data']['extraVindueIndvendigecalculatedprice']))
                {
                    $tilbud_temp['extraVindueIndvendigecalculatedprice'] = @$input['data']['extraVindueIndvendigecalculatedprice'];
                }
                if(isset($input['data']['extraVindueUdvendige']))
                {
                    $tilbud_temp['extraVindueUdvendige'] = @$input['data']['extraVindueUdvendige'];
                }
                if(isset($input['data']['extraVindueUdvendigecalculatedprice']))
                {
                    $tilbud_temp['extraVindueUdvendigecalculatedprice'] = @$input['data']['extraVindueUdvendigecalculatedprice'];
                }
                if(isset($input['data']['extraVindueInterne']))
                {
                    $tilbud_temp['extraVindueInterne'] = @$input['data']['extraVindueInterne'];
                }
                if(isset($input['data']['extraVindueInternecalculatedprice']))
                {
                    $tilbud_temp['extraVindueInternecalculatedprice'] = @$input['data']['extraVindueInternecalculatedprice'];
                }
                if(isset($input['data']['extraVindueAfrensning']))
                {
                    $tilbud_temp['extraVindueAfrensning'] = @$input['data']['extraVindueAfrensning'];
                }
                if(isset($input['data']['extraVindueAfrensningcalculatedprice']))
                {
                    $tilbud_temp['extraVindueAfrensningcalculatedprice'] = @$input['data']['extraVindueAfrensningcalculatedprice'];
                }
                if(isset($input['data']['extraVindueAndet']))
                {
                    $tilbud_temp['extraVindueAndet'] = @$input['data']['extraVindueAndet'];
                }
                if(isset($input['data']['extraVindueAndetcalculatedprice']))
                {
                    $tilbud_temp['extraVindueAndetcalculatedprice'] = @$input['data']['extraVindueAndetcalculatedprice'];
                }
                if(isset($input['data']['extraGulvPolish']))
                {
                    $tilbud_temp['extraGulvPolish'] = @$input['data']['extraGulvPolish'];
                }
                if(isset($input['data']['extraGulvOliering']))
                {
                    $tilbud_temp['extraGulvOliering'] = @$input['data']['extraGulvOliering'];
                }

                if(isset($input['data']['extraGulvOpskuring']))
                {
                    $tilbud_temp['extraGulvOpskuring'] = @$input['data']['extraGulvOpskuring'];
                }
                if(isset($input['data']['extraGulvPolering']))
                {
                    $tilbud_temp['extraGulvPolering'] = @$input['data']['extraGulvPolering'];
                }
                if(isset($input['data']['extraGulvAfrensning']))
                {
                    $tilbud_temp['extraGulvAfrensning'] = @$input['data']['extraGulvAfrensning'];
                }
                if(isset($input['data']['extraGulvFortjeneste']))
                {
                    $tilbud_temp['extraGulvFortjeneste'] = @$input['data']['extraGulvFortjeneste'];
                }
                if(isset($input['data']['calculatedpriceGulv']))
                {
                    $tilbud_temp['calculatedpriceGulv'] = @$input['data']['calculatedpriceGulv'];
                }
                if(isset($input['data']['need_lokalekode_val']))
                {
                    $tilbud_temp['need_lokalekode_val'] = @$input['data']['need_lokalekode_val'];
                }

                if(isset($input['data']['txtLokalerValue']))
                {
                    $tilbud_temp['txtLokalerId'] = json_encode(@$txtLokalerId);
                    $tilbud_temp['txtLokalerValue'] = json_encode(@$txtLokalerValue);
                    $tilbud_temp['defaultLokaleProcent'] = json_encode(@$txtLokalerValue);
                }

                if(isset($input['data']['txtLokalerProgramCode']))
                {
                    $tilbud_temp['txtLokalerId2'] = json_encode(@$txtLokalerId2);
                    $tilbud_temp['txtProgramCode'] = json_encode(@$txtProgramCode);
                    $tilbud_temp['defaultLokaleProgramCode'] = json_encode(@$txtProgramCode);
                }
                
                if(isset($input['data']['helligdagstillaeg']))
                {
                    $tilbud_temp['helligdagstillaeg'] = @$input['data']['helligdagstillaeg'];
                }
                else
                {
                    $tilbud_temp['helligdagstillaeg'] = '';
                }

                if(isset($input['data']['extraHelligdagstillaeg']))
                {
                    $tilbud_temp['extraHelligdagstillaeg'] = @$input['data']['extraHelligdagstillaeg'];
                }
                else
                {
                    $tilbud_temp['extraHelligdagstillaeg'] = '';
                }
                if(isset($input['data']['opretcommentNote']))
                {
                    $tilbud_temp['opretcommentNote'] = @$input['data']['opretcommentNote'];
                }
                else
                {
                    $tilbud_temp['opretcommentNote'] = '';
                }
                
                if(isset($input['data']['extraHelligdagstillaegNote']))
                {
                    $tilbud_temp['extraHelligdagstillaegNote'] = @$input['data']['extraHelligdagstillaegNote'];
                }
                else
                {
                    $tilbud_temp['extraHelligdagstillaegNote'] = '';
                }

                $indexregulering = '';
                if(isset($input['data']['indexreguleringPercentageArray']) && !empty($input['data']['indexreguleringPercentageArray']))
                {
                    $indexreguleringPercentage = $input['data']['indexreguleringPercentageArray'];
                    $indexreguleringTotal = $input['data']['indexreguleringTotalArray'];
                    $indexreguleringYear = $input['data']['indexreguleringYearArray'];
                    
                    
                    foreach($indexreguleringPercentage as $i_index=>$indexreguleringPercentage2)
                    {
                        if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
                        {
                            if($i_index != 0)
                            {
                                $indexregulering.= ',';
                            }
                            
                            $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                        
                            if(isset($indexreguleringPercentage[$i_index]))
                            {
                                $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
                            }

                            if(isset($indexreguleringTotal[$i_index]))
                            {
                                $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
                            }
                        }                
                    }

                }

                if(isset($indexregulering))
                {
                    $tilbud_temp['indexregulering'] = @$indexregulering;
                }

                if(isset($input['data']['block']))
                {
                    $tilbud_temp['hovedrengoring_type'] = @$input['data']['block'];
                }

                if(isset($tilbud_temp['hovedrengoring_type']) && $tilbud_temp['hovedrengoring_type'] == 1)
                {
                    if(isset($input['data']['extraAntalKvadratmeter']))
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraAntalKvadratmeter'];
                    }
                    else
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = '';
                    }
                    if(isset($input['data']['extraKvadratmeterPris']))
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraKvadratmeterPris'];
                    }
                    else
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = '';
                    }
                    if(isset($input['data']['extraFortjenesteHovedrengoring1']))
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring1'];
                    }
                    else
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = '';
                    }
                    if(isset($input['data']['extraCalculatedHovedrengoring1']))
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring1'];
                    }
                    else
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = '';
                    }
                }
                else 
                {
                    if(isset($input['data']['extraTidsforbrug']))
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraTidsforbrug'];
                    }
                    else
                    {
                        $tilbud_temp['extraAntalKvadratmeter1'] = '';
                    }
                    if(isset($input['data']['extraTimepris']))
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraTimepris'];
                    }
                    else
                    {
                        $tilbud_temp['extraKvadratmeterPris1'] = '';
                    }
                    if(isset($input['data']['extraFortjenesteHovedrengoring2']))
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring2'];
                    }
                    else
                    {
                        $tilbud_temp['extraFortjenesteHovedrengoring1'] = '';
                    }
                    if(isset($input['data']['extraCalculatedHovedrengoring2']))
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring2'];
                    }
                    else
                    {
                        $tilbud_temp['extraCalculatedHovedrengoring1'] = '';
                    }
                }

                if($input['data']['skabelon'] == "basis" || $input['data']['skabelon'] == "premium")
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('titel','=',$input['data']['skabelon'])
                                    ->where('company_id','=',0)
                                    ->orderby('id','ASC')
                                    ->first(array('id','indhold','custom_template','type'));
                    
                    $selected_template = $input['data']['skabelon'];
                }
                else 
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('id','=',$input['data']['skabelon'])
                                    ->orderby('id','DESC')
                                    ->first(array('id','indhold','titel','custom_template','type'));

                    $selected_template = $skabelon->titel;
                }
    // die('EEEEEEEEEEEEEEEEEEE === '.$selected_template);

                if($input['tilbud_type'] == 'E')
                {
                    // die('Imran stop 555555555555555555555555555');
                     if(isset($input['data']['basisydelse1_cb']))
                    {
                        $tilbud_temp['basisydelse1_cb'] = @$input['data']['basisydelse1_cb'];
                    }
                    if(isset($input['data']['basisydelse1_txt']))
                    {
                        $tilbud_temp['basisydelse1_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse1_txt']));
                    }
                    else
                    {
                        $tilbud_temp['basisydelse1_txt'] = 0;
                    }
                    if(isset($input['data']['basisydelse1_detail']))
                    {
                        $tilbud_temp['basisydelse1_detail'] = @$input['data']['basisydelse1_detail'];
                    }
                    if(isset($input['data']['basisydelse2_cb']))
                    {
                        $tilbud_temp['basisydelse2_cb'] = @$input['data']['basisydelse2_cb'];
                    }
                    if(isset($input['data']['basisydelse2_txt']))
                    {
                        $tilbud_temp['basisydelse2_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse2_txt']));
                    }
                    else
                    {
                        $tilbud_temp['basisydelse2_txt'] = 0;
                    }
                    if(isset($input['data']['basisydelse2_detail']))
                    {
                        $tilbud_temp['basisydelse2_detail'] = @$input['data']['basisydelse2_detail'];
                    }
                    if(isset($input['data']['basisydelse3_cb']))
                    {
                        $tilbud_temp['basisydelse3_cb'] = @$input['data']['basisydelse3_cb'];
                    }
                    if(isset($input['data']['basisydelse3_txt']))
                    {
                        $tilbud_temp['basisydelse3_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse3_txt']));
                    }
                    else
                    {
                        $tilbud_temp['basisydelse3_txt'] = 0;
                    }
                    if(isset($input['data']['basisydelse3_detail']))
                    {
                        $tilbud_temp['basisydelse3_detail'] = @$input['data']['basisydelse3_detail'];
                    }

                    if(isset($input['data']['elektriker_cb']))
                    {
                        $tilbud_temp['elektriker_cb'] = @$input['data']['elektriker_cb'];
                    }
                    if(isset($input['data']['vvs_cb']))
                    {
                        $tilbud_temp['vvs_cb'] = @$input['data']['vvs_cb'];
                    }
                    if(isset($input['data']['kloak_service_cb']))
                    {
                        $tilbud_temp['kloak_service_cb'] = @$input['data']['kloak_service_cb'];
                    }
                    if(isset($input['data']['tomrer_cb']))
                    {
                        $tilbud_temp['tomrer_cb'] = @$input['data']['tomrer_cb'];
                    }
                    if(isset($input['data']['ventilation_cb']))
                    {
                        $tilbud_temp['ventilation_cb'] = @$input['data']['ventilation_cb'];
                    }
                    if(isset($input['data']['maler_cb']))
                    {
                        $tilbud_temp['maler_cb'] = @$input['data']['maler_cb'];
                    }
                    if(isset($input['data']['murer_cb']))
                    {
                        $tilbud_temp['murer_cb'] = @$input['data']['murer_cb'];
                    }
                    if(isset($input['data']['facaderensFliserens_cb']))
                    {
                        $tilbud_temp['facaderensFliserens_cb'] = @$input['data']['facaderensFliserens_cb'];
                    }
                    if(isset($input['data']['glarmester_cb']))
                    {
                        $tilbud_temp['glarmester_cb'] = @$input['data']['glarmester_cb'];
                    }
                    if(isset($input['data']['Porte_cb']))
                    {
                        $tilbud_temp['Porte_cb'] = @$input['data']['Porte_cb'];
                    }
                    if(isset($input['data']['gulve_cb']))
                    {
                        $tilbud_temp['gulve_cb'] = @$input['data']['gulve_cb'];
                    }
                    if(isset($input['data']['rengoring_cb']))
                    {
                        $tilbud_temp['rengoring_cb'] = @$input['data']['rengoring_cb'];
                    }
                    if(isset($input['data']['Vicevrt_cb']))
                    {
                        $tilbud_temp['Vicevrt_cb'] = @$input['data']['Vicevrt_cb'];
                    }
                    if(isset($input['data']['materialer_cb']))
                    {
                        $tilbud_temp['materialer_cb'] = @$input['data']['materialer_cb'];
                    }
                    DB::table('tilbud_foredit')
                        ->where('id','=',@$input['tilbud_id'])
                        ->where('foredit_id', '=', @$input['foredit_id'])
                        ->where('company_id','=',$fetchCompany->id)
                        ->update($tilbud_temp);
                    if(isset($input['update_skabeloner']) && $input['update_skabeloner'] == 1)
                    {
                        if(@$input['data']['old_template_selected'] != @$input['data']['new_template_selected'])
                        {
                            DB::table('skabeloner_foredit')->where('titel','=',@$input['tilbud_id'])
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->update(array(
                                                                    'company_id' => @$fetchCompany->id,
                                                                    'dato' => 0,
                                                                    'titel' => @$input['tilbud_id'],
                                                                    'template' => @$selected_template,
                                                                    'custom_template'=> @$skabelon->custom_template,
                                                                    'type' => @$skabelon->type,
                                                                    'relation'=> (!empty(@$skabelon->custom_template)) ? @$skabelon->custom_template : 0,
                                                                    'indhold' => @$skabelon->indhold,
                                                                    'assign' => ''
                                                                ));
                        }
                        else
                        {                            // die('Update skabeloner');
                                if($input['data']['doc_type'] != 'DB')
                                    DB::table('skabeloner_foredit')->where('titel','=',@$input['tilbud_id'])
                                                            ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->update(array(
                                                                    'company_id' => @$fetchCompany->id,
                                                                    'dato' => 0,
                                                                    'titel' => @$input['tilbud_id'],
                                                                    'template' => @$selected_template,
                                                                    'custom_template'=> @$skabelon->custom_template,
                                                                    'type' => @$skabelon->type,
                                                                    'relation'=> (!empty(@$skabelon->custom_template)) ? @$skabelon->custom_template : 0,
                                                                    'indhold' => @$skabelon->indhold,
                                                                    'assign' => ''
                                                                ));
                        }
                        // }
                    }
                }
                else 
                {
                   
                    if(isset($input['data']['basisydelse1_cb']))
                    {
                        $tilbud_temp['basisydelse1_cb'] = @$input['data']['basisydelse1_cb'];
                    }
                    if(isset($input['data']['basisydelse1_txt']))
                    {
                        $tilbud_temp['basisydelse1_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse1_txt']));
                    }
                    else
                    {
                        $tilbud_temp['basisydelse1_txt'] = 0;
                    }
                    if(isset($input['data']['basisydelse1_detail']))
                    {
                        $tilbud_temp['basisydelse1_detail'] = @$input['data']['basisydelse1_detail'];
                    }
                    if(isset($input['data']['basisydelse2_cb']))
                    {
                        $tilbud_temp['basisydelse2_cb'] = @$input['data']['basisydelse2_cb'];
                    }
                    if(isset($input['data']['basisydelse2_txt']))
                    {
                        $tilbud_temp['basisydelse2_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse2_txt']));
                    }
                    else
                    {
                        $tilbud_temp['basisydelse2_txt'] = 0;
                    }
                    if(isset($input['data']['basisydelse2_detail']))
                    {
                        $tilbud_temp['basisydelse2_detail'] = @$input['data']['basisydelse2_detail'];
                    }
                    if(isset($input['data']['basisydelse3_cb']))
                    {
                        $tilbud_temp['basisydelse3_cb'] = @$input['data']['basisydelse3_cb'];
                    }
                    if(isset($input['data']['basisydelse3_txt']))
                    {
                        $tilbud_temp['basisydelse3_txt'] = str_replace(',', '.',str_replace('.', '',@$input['data']['basisydelse3_txt']));
                    }
                    else
                    {
                        $tilbud_temp['basisydelse3_txt'] = 0;
                    }
                    if(isset($input['data']['basisydelse3_detail']))
                    {
                        $tilbud_temp['basisydelse3_detail'] = @$input['data']['basisydelse3_detail'];
                    }


                    if(isset($input['data']['elektriker_cb']))
                    {
                        $tilbud_temp['elektriker_cb'] = @$input['data']['elektriker_cb'];
                    }
                    if(isset($input['data']['vvs_cb']))
                    {
                        $tilbud_temp['vvs_cb'] = @$input['data']['vvs_cb'];
                    }
                    if(isset($input['data']['kloak_service_cb']))
                    {
                        $tilbud_temp['kloak_service_cb'] = @$input['data']['kloak_service_cb'];
                    }
                    if(isset($input['data']['tomrer_cb']))
                    {
                        $tilbud_temp['tomrer_cb'] = @$input['data']['tomrer_cb'];
                    }
                    if(isset($input['data']['ventilation_cb']))
                    {
                        $tilbud_temp['ventilation_cb'] = @$input['data']['ventilation_cb'];
                    }
                    if(isset($input['data']['maler_cb']))
                    {
                        $tilbud_temp['maler_cb'] = @$input['data']['maler_cb'];
                    }
                    if(isset($input['data']['murer_cb']))
                    {
                        $tilbud_temp['murer_cb'] = @$input['data']['murer_cb'];
                    }
                    if(isset($input['data']['facaderensFliserens_cb']))
                    {
                        $tilbud_temp['facaderensFliserens_cb'] = @$input['data']['facaderensFliserens_cb'];
                    }
                    if(isset($input['data']['glarmester_cb']))
                    {
                        $tilbud_temp['glarmester_cb'] = @$input['data']['glarmester_cb'];
                    }
                    if(isset($input['data']['Porte_cb']))
                    {
                        $tilbud_temp['Porte_cb'] = @$input['data']['Porte_cb'];
                    }
                    if(isset($input['data']['gulve_cb']))
                    {
                        $tilbud_temp['gulve_cb'] = @$input['data']['gulve_cb'];
                    }
                    if(isset($input['data']['rengoring_cb']))
                    {
                        $tilbud_temp['rengoring_cb'] = @$input['data']['rengoring_cb'];
                    }
                    if(isset($input['data']['Vicevrt_cb']))
                    {
                        $tilbud_temp['Vicevrt_cb'] = @$input['data']['Vicevrt_cb'];
                    }
                    if(isset($input['data']['materialer_cb']))
                    {
                        $tilbud_temp['materialer_cb'] = @$input['data']['materialer_cb'];
                    }

                    DB::table('tilbud_temp')
                        ->where('id','=',@$input['tilbud_id'])
                        ->where('foredit_id', '=', @$input['foredit_id'])
                        ->where('company_id','=',$fetchCompany->id)
                        ->update($tilbud_temp);
                    if(isset($input['update_skabeloner']) && $input['update_skabeloner'] == 1)
                    {
                        // die('Update skabeloner_temp');
                        DB::table('skabeloner_temp')->where('titel','=',@$input['tilbud_id'])
                                                    ->update(array(
                                                                    'company_id' => @$fetchCompany->id,
                                                                    'dato' => 0,
                                                                    'titel' => @$input['tilbud_id'],
                                                                    'template' => @$selected_template,
                                                                    'custom_template'=> @$skabelon->custom_template,
                                                                    'type' => @$skabelon->type,
                                                                    'relation'=> (!empty(@$skabelon->custom_template)) ? @$skabelon->custom_template : 0,
                                                                    'indhold' => @$skabelon->indhold,
                                                                    'assign' => ''
                                                                ));
                    }
                }
                $temp = 0; 
                // die('Stop___111');
            }

            if(isset($input['tdid']) && $input['tdid'] > 0 )
            {
                // die('Imran stop 111111111111111111111111111');
                if(isset($input['row_key']))
                {
                    if(isset($input['call']) && $input['call'] > 0)
                    {
                        
                        DB::table('tilbud_details_foredit')
                            ->where('id','=',@$input['tdid'])
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->where('company_id','=',$fetchCompany->id)
                            ->update(array(
                                'row_key' => @$input['row_key'],
                                'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                'lokalebetegnelse_trans'    => @$input['lokalebetegnelse_trans'],
                                'lokaletype' => @$input['lokaletype'],
                                'kvm' => @$input['kvm'],
                                'hverdag' => @$input['hverdag'],
                                'procent' => @$input['procent'],
                                'floortype' => @$input['floortype'],
                                'floorcode' => @$input['floorcode'],
                                'bemaerkning' => (string)@$input['bemaerkning'],
                                'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                'sideskift_val' => @$input['sideskift_val'],
                                'sideskift' => @$input['sideskift'],
                                'lokalerDays' => ''
                            ));

                    }
                    else 
                    {
                        DB::table('tilbud_details_foredit')
                            ->where('id','=',@$input['tdid'])
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->where('company_id','=',$fetchCompany->id)
                            ->update(array(
                                'row_key' => @$input['row_key'],
                                'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                'lokalebetegnelse_trans'    => @$input['lokalebetegnelse_trans'],
                                'lokaletype' => @$input['lokaletype'],
                                'kvm' => @$input['kvm'],
                                'hverdag' => @$input['hverdag'],
                                'procent' => @$input['procent'],
                                'floortype' => @$input['floortype'],
                                'floorcode' => @$input['floorcode'],
                                'bemaerkning' => (string)@$input['bemaerkning'],
                                'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                'sideskift_val' => @$input['sideskift_val'],
                                'sideskift' => @$input['sideskift'],
                                'lokalerDays' => ''
                            ));
                    }

                    if($temp == 0 && $input['tilbud_type'] == 'E')
                    {
                        $check_lokaltid = DB::table('tilbud_details_foredit')
                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('row_key','=','lokaltid')
                                    ->orderby('id','DESC')
                                    ->count();
                        
                        
                        if($check_lokaltid <= 0)
                        {
                            $get_lokaltid = DB::table('tilbud_details_foredit')
                                        ->where('tilbud_id','=',@$input['tilbud_id'])
                                        ->where('foredit_id', '=', @$input['foredit_id'])
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->where('row_key','<>','lokaltid')
                                        ->orderby('row_index','DESC')
                                        ->first();
                            
                            DB::table('tilbud_details_foredit')->insert(array(
                                'foredit_id' => @$input['foredit_id'],
                                'tilbud_id' => $input['tilbud_id'],
                                'tilbud_temp_id' => 0,
                                // 'row_index' => $get_lokaltid->row_index+1,
                                'row_index' => 1500,
                                'row_key' => 'lokaltid',
                                'company_id' => $fetchCompany->id,
                                'lokalebetegnelse' => '',
                                'lokalebetegnelse_trans'=>'',
                                'lokaletype'=>'26',
                                'kvm'=>'0.00',
                                'hverdag'=>'31',
                                'procent'=>'100.00',
                                'floortype'=>NULL,
                                'floorcode'=>'001',
                                'bemaerkning'=>'',
                                'bemaerkning_trans'=>'',
                                'sideskift_val'=>'0',
                                'sideskift'=>NULL,
                                'lokalerDays' => ''
                            ));

                        }
                    }
                    else 
                    {
                        $check_lokaltid = DB::table('tilbud_details_foredit')
                                    ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('row_key','=','lokaltid')
                                    ->orderby('id','DESC')
                                    ->count();
                        
                        
                        if($check_lokaltid <= 0)
                        {
                            $get_lokaltid = DB::table('tilbud_details_foredit')
                                        ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                        ->where('foredit_id', '=', @$input['foredit_id'])
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->where('row_key','<>','lokaltid')
                                        ->orderby('row_index','DESC')
                                        ->first();
                            
                            DB::table('tilbud_details_foredit')->insert(array(
                                'foredit_id' => @$input['foredit_id'],
                                'tilbud_id' => $input['tilbud_id'],
                                'tilbud_temp_id' => 0,
                                // 'row_index' => $get_lokaltid->row_index+1,
                                'row_index' => 1500,
                                'company_id' => $fetchCompany->id,
                                'row_key' => 'lokaltid',
                                'lokalebetegnelse' => '',
                                'lokalebetegnelse_trans'=>'',
                                'lokaletype'=>'26',
                                'kvm'=>'0.00',
                                'hverdag'=>'31',
                                'procent'=>'100.00',
                                'floortype'=>NULL,
                                'floorcode'=>'001',
                                'bemaerkning'=>'',
                                'bemaerkning_trans'=>'',
                                'sideskift_val'=>'0',
                                'sideskift'=>NULL,
                                'lokalerDays' => ''
                            ));

                        }
                    }
                }
                return "1__".@$input['tdid']."__edit__".$input['tilbud_id'];
            

            }
            else 
            {
                // die('Imran stop 222222222222222222222222222222222');
                if($temp == 0 && $input['tilbud_type'] == 'E')
                {
                    if(isset($input['row_key']))
                    {
                        if(isset($input['call']) && $input['call'] > 0)
                        {
                            $check_lokaltid_key = DB::table('tilbud_details_foredit')
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=',@$input['row_key'])
                                                    ->orderby('row_index','DESC')
                                                    ->count();


                            if($check_lokaltid_key > 0)
                            {
                                $myretval = "0__4__1__AJTC__".time();
                                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                                return $myretval;
                                // Log::channel('custom')->critical('0__4__1__AjaxtilbudController__'.$e->getMessage());
                                // return '0__4';
                            }   
                            else
                            {
                                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                                {
                                    $input['row_index'] = 1500; 
                                }
                                $tilbud_id = DB::table('tilbud_details_foredit')
                                        ->insertgetid(array(
                                                            'foredit_id' => @$input['foredit_id'],
                                                            'tilbud_id' => @$input['tilbud_id'],
                                                            'row_index' => @$input['row_index'],
                                                            'row_key' => @$input['row_key'],
                                                            'company_id' => $fetchCompany->id,
                                                            'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                                            'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
                                                            'lokaletype' => @$input['lokaletype'],
                                                            'kvm' => @$input['kvm'],
                                                            'hverdag' => @$input['hverdag'],
                                                            'procent' => @$input['procent'],
                                                            'floortype' => @$input['floortype'],
                                                            'floorcode' => @$input['floorcode'],
                                                            'bemaerkning' => (string)@$input['bemaerkning'],
                                                            'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                                            'sideskift_val' => @$input['sideskift_val'],
                                                            'sideskift' => @$input['sideskift'],
                                                            'lokalerDays' => ''
                                                        ));

                                $check_lokaltid = DB::table('tilbud_details_foredit')
                                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=','lokaltid')
                                                    ->orderby('id','DESC')
                                                    ->count();
            
                                if($check_lokaltid <= 0)
                                { 
                                    $e_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')->insert(array(
                                                                                'foredit_id' => @$input['foredit_id'],
                                                                                'tilbud_id' => $input['tilbud_id'],
                                                                                'tilbud_temp_id' => 0,
                                                                                // 'row_index' => $e_row_index,
                                                                                'row_index' => 1500,
                                                                                'company_id' => $fetchCompany->id,
                                                                                'row_key' => 'lokaltid',
                                                                                'lokalebetegnelse' => '',
                                                                                'lokalebetegnelse_trans'=>'',
                                                                                'lokaletype'=>'26',
                                                                                'kvm'=>'0.00',
                                                                                'hverdag'=>'31',
                                                                                'procent'=>'100.00',
                                                                                'floortype'=>NULL,
                                                                                'floorcode'=>'001',
                                                                                'bemaerkning'=>'',
                                                                                'bemaerkning_trans'=>'',
                                                                                'sideskift_val'=>'0',
                                                                                'sideskift'=>NULL,
                                                                                'lokalerDays' => ''
                                                                            ));
                                }
                                else 
                                {
                                    $e_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')
                                            ->where('tilbud_id','=',@$input['tilbud_id'])
                                            ->where('foredit_id', '=', @$input['foredit_id'])
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->where('row_key','=','lokaltid')
                                            ->update(array(
                                                // 'row_index' => $e_row_index,
                                                'row_index' => 1500,
                                                'lokalerDays' => ''
                                            ));    
                                }
                            }
                            return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 4444444444444';
                        }
                        else 
                        {
                            $check_lokaltid_key = DB::table('tilbud_details_foredit')
                                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=',@$input['row_key'])
                                                    ->orderby('row_index','DESC')
                                                    ->count();


                            if($check_lokaltid_key > 0)
                            {
                                $myretval = "0__4__2__AJTC__".time();
                                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                                return $myretval;
                                // Log::channel('custom')->critical('0__4__2__AjaxtilbudController__'.$e->getMessage());
                                // return '0__4';
                            }   
                            else
                            {
                                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                                {
                                    $input['row_index'] = 1500; 
                                }                            
                                $tilbud_id = DB::table('tilbud_details_foredit')
                                            ->insertgetid(array(
                                                                'foredit_id' => @$input['foredit_id'],
                                                                'tilbud_id' => @$input['tilbud_id'],
                                                                'row_index' => @$input['row_index'],
                                                                'row_key' => @$input['row_key'],
                                                                'company_id' => $fetchCompany->id,
                                                                'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                                                'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
                                                                'lokaletype' => @$input['lokaletype'],
                                                                'kvm' => @$input['kvm'],
                                                                'hverdag' => @$input['hverdag'],
                                                                'procent' => @$input['procent'],
                                                                'floortype' => @$input['floortype'],
                                                                'floorcode' => @$input['floorcode'],
                                                                'bemaerkning' => (string)@$input['bemaerkning'],
                                                                'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                                                'sideskift_val' => @$input['sideskift_val'],
                                                                'sideskift' => @$input['sideskift']
                                                            ));

                                $check_lokaltid = DB::table('tilbud_details_foredit')
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=','lokaltid')
                                                    ->orderby('id','DESC')
                                                    ->count();
            
                                if($check_lokaltid <= 0)
                                {
                                    $e_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')->insert(array(
                                                                                'foredit_id' => @$input['foredit_id'],
                                                                                'tilbud_id' => @$input['tilbud_id'],
                                                                                'tilbud_temp_id' => 0,
                                                                                // 'row_index' => $e_row_index,
                                                                                'row_index' => 1500,
                                                                                'company_id' => $fetchCompany->id,
                                                                                'row_key' => 'lokaltid',
                                                                                'lokalebetegnelse' => '',
                                                                                'lokalebetegnelse_trans'=>'',
                                                                                'lokaletype'=>'26',
                                                                                'kvm'=>'0.00',
                                                                                'hverdag'=>'31',
                                                                                'procent'=>'100.00',
                                                                                'floortype'=>NULL,
                                                                                'floorcode'=>'001',
                                                                                'bemaerkning'=>'',
                                                                                'bemaerkning_trans'=>'',
                                                                                'sideskift_val'=>'0',
                                                                                'sideskift'=>NULL,
                                                                                'lokalerDays' => ''
                                                                            ));

                                }
                                else 
                                {
                                    $e_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')
                                            ->where('foredit_id', '=', @$input['foredit_id'])
                                            ->where('tilbud_id','=',@$input['tilbud_id'])
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->where('row_key','=','lokaltid')
                                            ->update(array(
                                                // 'row_index' => $e_row_index
                                                'row_index' => 1500
                                            ));   
                                }
                            }
                            return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 33333333';
                        }
                        return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 111111';
                    }
                    return "1__".$input['tilbud_id']."__add__".$input['tilbud_id'].'__T am here 2222222';
                }
                else 
                {
                    if(isset($input['row_key']))
                    {
                        if(isset($input['call']) && $input['call'] > 0)
                        {
                            $check_lokaltid_key = DB::table('tilbud_details_foredit')
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=',@$input['row_key'])
                                                    ->orderby('row_index','DESC')
                                                    ->count();


                            if($check_lokaltid_key > 0)
                            {
                                $myretval = "0__4__3__AJTC__".time();
                                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                                return $myretval;
                                // Log::channel('custom')->critical('0__4__3__AjaxtilbudController__'.$e->getMessage());
                                // return '0__4';
                            }   
                            else
                            {
                                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                                {
                                    $input['row_index'] = 1500; 
                                }
                                $tilbud_id = DB::table('tilbud_details_foredit')
                                        ->insertgetid(array(
                                                            'foredit_id' => @$input['foredit_id'],
                                                            'tilbud_temp_id' => @$input['tilbud_id'],
                                                            'row_index' => @$input['row_index'],
                                                            'row_key' => @$input['row_key'],
                                                            'company_id' => $fetchCompany->id,
                                                            'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                                            'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
                                                            'lokaletype' => @$input['lokaletype'],
                                                            'kvm' => @$input['kvm'],
                                                            'hverdag' => @$input['hverdag'],
                                                            'procent' => @$input['procent'],
                                                            'floortype' => @$input['floortype'],
                                                            'floorcode' => @$input['floorcode'],
                                                            'bemaerkning' => (string)@$input['bemaerkning'],
                                                            'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                                            'sideskift_val' => @$input['sideskift_val'],
                                                            'sideskift' => @$input['sideskift'],
                                                            'lokalerDays' => ''
                                                        ));
                                $check_lokaltid = DB::table('tilbud_details_foredit')
                                                        ->where('foredit_id', '=', @$input['foredit_id'])
                                                        ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                                        ->where('company_id','=',$fetchCompany->id)
                                                        ->where('row_key','=','lokaltid')
                                                        ->orderby('id','DESC')
                                                        ->count();
                
                                if($check_lokaltid <= 0)
                                {
                                    $c_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')->insert(array(
                                                                                'foredit_id' => @$input['foredit_id'],
                                                                                'tilbud_id' => 0,
                                                                                'tilbud_temp_id' => @$input['tilbud_id'],
                                                                                // 'row_index' => $c_row_index,
                                                                                'row_index' => 1500,
                                                                                'company_id' => $fetchCompany->id,
                                                                                'row_key' => 'lokaltid',
                                                                                'lokalebetegnelse' => '',
                                                                                'lokalebetegnelse_trans'=>'',
                                                                                'lokaletype'=>'26',
                                                                                'kvm'=>'0.00',
                                                                                'hverdag'=>'31',
                                                                                'procent'=>'100.00',
                                                                                'floortype'=>NULL,
                                                                                'floorcode'=>'001',
                                                                                'bemaerkning'=>'',
                                                                                'bemaerkning_trans'=>'',
                                                                                'sideskift_val'=>'0',
                                                                                'sideskift'=>NULL,
                                                                                'lokalerDays' => ''
                                                                            ));
                                }
                                else 
                                {
                                    $c_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')
                                            ->where('foredit_id', '=', @$input['foredit_id'])
                                            ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->where('row_key','=','lokaltid')
                                            ->update(array(
                                                // 'row_index' => $c_row_index,
                                                'row_index' => 1500,
                                                'lokalerDays' => ''
                                            ));
                                }
                            }
                        }
                        else 
                        {
                            $check_lokaltid_key = DB::table('tilbud_details_foredit')
                                                    ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=',@$input['row_key'])
                                                    ->orderby('row_index','DESC')
                                                    ->count();


                            if($check_lokaltid_key > 0)
                            {
                                $myretval = "0__4__4__AJTC__".time();
                                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                                return $myretval;
                                // Log::channel('custom')->critical('0__4__4__AjaxtilbudController__'.$e->getMessage());
                                // return '0__4';
                            }   
                            else
                            {
                                if(isset($input['row_key']) && $input['row_key'] == 'lokaltid')
                                {
                                    $input['row_index'] = 1500; 
                                }
                                $tilbud_id = DB::table('tilbud_details_foredit')
                                        ->insertgetid(array(
                                                            'foredit_id' => @$input['foredit_id'],
                                                            'tilbud_temp_id' => @$input['tilbud_id'],
                                                            'row_index' => @$input['row_index'],
                                                            'row_key' => @$input['row_key'],
                                                            'lokalebetegnelse' => @$input['lokalebetegnelse'],
                                                            'company_id' => $fetchCompany->id,
                                                            'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
                                                            'lokaletype' => @$input['lokaletype'],
                                                            'kvm' => @$input['kvm'],
                                                            'hverdag' => @$input['hverdag'],
                                                            'procent' => @$input['procent'],
                                                            'floortype' => @$input['floortype'],
                                                            'floorcode' => @$input['floorcode'],
                                                            'bemaerkning' => (string)@$input['bemaerkning'],
                                                            'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
                                                            'sideskift_val' => @$input['sideskift_val'],
                                                            'sideskift' => @$input['sideskift']
                                                        ));
                                $check_lokaltid = DB::table('tilbud_details_foredit')
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=','lokaltid')
                                                    ->orderby('id','DESC')
                                                    ->count();
                
                                if($check_lokaltid <= 0)
                                {
                                    $c_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')->insert(array(
                                                                                'foredit_id' => @$input['foredit_id'],
                                                                                'tilbud_id' => 0,
                                                                                'tilbud_temp_id' => @$input['tilbud_id'],
                                                                                // 'row_index' => $c_row_index,
                                                                                'row_index' => 1500,
                                                                                'company_id' => $fetchCompany->id,
                                                                                'row_key' => 'lokaltid',
                                                                                'lokalebetegnelse' => '',
                                                                                'lokalebetegnelse_trans'=>'',
                                                                                'lokaletype'=>'26',
                                                                                'kvm'=>'0.00',
                                                                                'hverdag'=>'31',
                                                                                'procent'=>'100.00',
                                                                                'floortype'=>NULL,
                                                                                'floorcode'=>'001',
                                                                                'bemaerkning'=>'',
                                                                                'bemaerkning_trans'=>'',
                                                                                'sideskift_val'=>'0',
                                                                                'sideskift'=>NULL,
                                                                                'lokalerDays' => ''
                                                                            ));

                                }
                                else 
                                {
                                    $c_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details_foredit')
                                        ->where('foredit_id', '=', @$input['foredit_id'])
                                        ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->where('row_key','=','lokaltid')
                                        ->update(array(
                                                // 'row_index' => $c_row_index
                                                'row_index' => 1500
                                            ));    
                                }

                            }
                        }
                        
                        return "1__".$tilbud_id."__add__".$input['tilbud_id'];
                    }
                    return "1__".$input['tilbud_id']."__add__".$input['tilbud_id'];
                }  
                            
            }
        } 
        catch(\Exception $e)
        {
            $myretval = "0__Exception__5__AJTC__".time();
            Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
            return $myretval;
        }
    
    }

   
    public function deletedLine(Request $request)
    {
        $input = array();
        $input = @$request->input();

        $fetchCompany = array();
                $fetchCompany =DB::table('companies')
                                    ->join('users_companies','users_companies.company_id','=','companies.id')
                                    ->where('users_companies.user_id','=',Auth::user()->id)
                                    ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.c_city',
                                                'companies.c_zip',
                                                'companies.c_adress',
                                                'companies.tilbud_number',
                                                'companies.setting_payment',
                                                'companies.c_modul_basisydelse'));
        
            $lokaler = DB::table('tilbud_details_foredit')
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->where('id','=', @$input['tdid'])
                            ->where('company_id','=',@$fetchCompany->id)
                            ->orderBy('row_index', 'DESC')
                            ->first(); 
            if(@$lokaler->row_index != '')
            {
                
                if(@$input['tilbud_type'] == 'C')
                {

                    $tilbud_counter = DB::table('tilbud_temp')
                                        ->where('id','=',$lokaler->tilbud_temp_id)
                                        ->where('company_id','=',@$fetchCompany->id)
                                        ->count();
                }
                else
                {
                    $tilbud_counter = DB::table('tilbud_foredit')
                                        ->where('foredit_id', '=', @$input['foredit_id'])
                                        ->where('id','=',$lokaler->tilbud_id)
                                        ->where('company_id','=',@$fetchCompany->id)
                                        ->count();
                }
                if($tilbud_counter <= 0)
                {
                    abort(403, 'Unauthorized access.');
                }
                elseif($tilbud_counter > 0)
                {
                    try 
                    { 

                        if(@$input['tilbud_type'] == 'C')
                        {
                            DB::table('tilbud_details')
                                ->where('id','=',@$input['tdid'])
                                ->where('company_id','=',@$fetchCompany->id)
                                ->delete();

                            $lokaler_count = DB::table('tilbud_details')
                                                ->where('id','=', @$input['tdid'])
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->count();
                        }
                        else
                        {
                            DB::table('tilbud_details_foredit')
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('id','=',@$input['tdid'])
                                ->where('company_id','=',@$fetchCompany->id)
                                ->delete();
                            $lokaler_count = DB::table('tilbud_details_foredit')
                                                ->where('foredit_id', '=', @$input['foredit_id'])
                                                ->where('id','=', @$input['tdid'])
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->count();
                        }
                        if($lokaler_count <= 0)
                        {
                            if(@$input['tilbud_type'] == 'C')
                            {
                                $lokaler_index = DB::table('tilbud_details')
                                                    ->where('tilbud_temp_id','=', $lokaler->tilbud_id)
                                                    ->where('company_id','=',@$fetchCompany->id)
                                                    ->where('row_key','<>', 'lokaltid')
                                                    ->orderBy('row_index', 'DESC')
                                                    ->first();
                            }
                            else 
                            {
                                $lokaler_index = DB::table('tilbud_details_foredit')
                                                    ->where('foredit_id', '=', @$input['foredit_id'])
                                                    ->where('tilbud_id','=', $lokaler->tilbud_id)
                                                    ->where('company_id','=',@$fetchCompany->id)
                                                    ->where('row_key','<>', 'lokaltid')
                                                    ->orderBy('row_index', 'DESC')
                                                    ->first();
                                
                            }
                            
                            $row_index = @$lokaler_index->row_index;
                            if(!empty($row_index))
                            {
                                return "1__".@$row_index++; 
                            }
                            else 
                            {
                                return "1__0";    
                            }
                        }
                        else 
                        {
                            return "0";    
                        }
                    }
                    catch(\Exception $e)
                    {
                        $myretval = "0__E__6__AJTC__".time();
                        Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                        return $myretval;
                    }
                }
                
            }
            else 
            {
                return '0';
            }
            // 
            // return 1;
        
    }

    public function retTilbud(Request $request, $id)
    { 
        $input = array();
        $input = @$request->post();
        $drag_value = TilbudController::getTemplateType($input['skabelon']);
        $drag_value['type'];
        $old_name = $drag_value['val'];
        $new_name = $input['dokumenterSorted_cus_smp_new'];
        $oldArray = explode(',', $old_name);
        $newArray = explode(',', $new_name);

        // Get values that are in old but not in new
        $removedValues = array_diff($oldArray, $newArray);
        $removedString = implode(', ', $removedValues);
 
        if(isset($input['txtLokalerType']))
        {
            $txtLokalerId = array();
            $txtLokalerValue = array();
            $input['txtLokalerId'] = array();
            $input['txtLokalerValue'] = array();
            foreach($input['txtLokalerType'] as $txtLokalerType)
            {
                $explode_txtLokalerType = array();
                $explode_txtLokalerType = explode('::',$txtLokalerType);
                $input['txtLokalerId'][$explode_txtLokalerType['0']] = $explode_txtLokalerType['0'];
                $input['txtLokalerValue'][$explode_txtLokalerType['0']] = $explode_txtLokalerType['1'];
            }
        }
        else
        {
            unset($input['txtLokalerId']);
            unset($input['txtLokalerValue']);
        }

        if(isset($input['txtLokalerType2']))
        {
            $input['txtLokalerId2'] = array();
            $input['txtProgramCode'] = array();

            foreach($input['txtLokalerType2'] as $txtLokalerType2)
            {
                $explode_txtLokalerType2 = array();
                $explode_txtLokalerType2 = explode('::',$txtLokalerType2);
                $input['txtLokalerId2'][$explode_txtLokalerType2['0']] = $explode_txtLokalerType2['0'];
                $input['txtProgramCode'][$explode_txtLokalerType2['0']] = $explode_txtLokalerType2['1'];
            }
        }
        else
        {
            unset($input['txtLokalerId2']);
            unset($input['txtProgramCode']);
        }

        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.c_cvr',
                                        'companies.c_email',
                                        'companies.c_phone',
                                        'companies.member_ship',
                                        'companies.c_city',
                                        'companies.c_zip',
                                        'companies.c_adress',
                                        'companies.tilbud_number',
                                        'companies.setting_payment',
                                        'companies.c_modul_basisydelse'));
        if($fetchCompany->member_ship == 'pro')
        {                    
            $input['basisydelse1_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse1_txt']));
            $input['basisydelse2_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse2_txt']));
            $input['basisydelse3_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse3_txt']));
        }
        else
        {
            $input['basisydelse1_txt'] = 0;
            $input['basisydelse2_txt'] = 0;
            $input['basisydelse3_txt'] = 0;
        }

        
        // echo "Ajax:<br><br><pre>";
        // print_r($input);
        // echo "</pre>";
        // die();  
        $indexregulering = '';
        if(isset($input['indexreguleringPercentage']) && !empty($input['indexreguleringPercentage']))
        {
            $indexreguleringPercentage = $input['indexreguleringPercentage'];
            $indexreguleringTotal = $input['indexreguleringTotal'];
            $indexreguleringYear = $input['indexreguleringYear'];
            
            foreach($input['indexreguleringPercentage'] as $i_index=>$indexreguleringPercentage2)
            {
                if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
                {
                    if($i_index != 0)
                    {
                        $indexregulering.= ',';
                    }
                    
                    $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                
                    if(isset($indexreguleringPercentage[$i_index]))
                    {
                        $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
                    }

                    if(isset($indexreguleringTotal[$i_index]))
                    {
                        $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
                    }
                }                
            }

        }
        if(!isset($input['need_lokalekode_val']))
        {
            $need_lokalekode_val = 0;
        }
        else 
        {
            $need_lokalekode_val = 1;
        }
        if(isset($input['lokalebetegnelse']))
        {
            foreach($input['lokalebetegnelse'] as $k=>$post_lokalebetegnelse)
            {
                $input['lokalebetegnelse'][$k] = str_replace("'","`",$post_lokalebetegnelse);
            }
        }
        if(isset($input['lokalebetegnelse_trans']))
        {
            foreach($input['lokalebetegnelse_trans'] as $k=>$post_lokalebetegnelse_trans)
            {
                $input['lokalebetegnelse_trans'][$k] = str_replace("'","`",$post_lokalebetegnelse_trans);
            }
        }
        if(isset($input['bemaerkning']))
        {
            foreach($input['bemaerkning'] as $k=>$post_bemaerkning)
            {
                $input['bemaerkning'][$k] = str_replace("'","`",$post_bemaerkning);
            }
        }
        if(isset($input['bemaerkning_trans']))
        {
            foreach($input['bemaerkning_trans'] as $k=>$post_bemaerkning_trans)
            {
                $input['bemaerkning_trans'][$k] = str_replace("'","`",$post_bemaerkning_trans);
            }
        }
        
        $tilbud = DB::table('tilbud_foredit')
                    ->where('id', '=', @$id)
                    ->where('foredit_id', '=', @$input['foredit_id'])
                    ->where('company_id','=',$fetchCompany->id)
                    ->where('kundeid', '!=', 0)
                    ->first();
        if($fetchCompany->member_ship == 'pro')
        {
            if(!empty($input['txtLokalerValue']))
            {
                $defaultLokaleVal = @$input['txtLokalerValue'];
            }
            else 
            {
                $defaultLokaleVal = '';
            }

            if(!empty($input['txtProgramCode']))
            {
                $defaultLokaleProgramCode = @$input['txtProgramCode'];
            }
            else 
            {
                $defaultLokaleProgramCode = '';
            }
        }
        $oldOffer = DB::table('tilbud_foredit')
                        ->where('id','=',@$id)
                        ->where('foredit_id', '=', @$input['foredit_id'])
                        ->where('company_id','=',$fetchCompany->id)
                        ->first(array('tilbudsData'));
        $data = json_decode(@$tilbud->tilbudsData);

        if(@$input["skabelon"] == "premium" || @$input["skabelon"] == "basis")
        {
            $skabelon_count = DB::table('skabeloner_foredit')
                            ->where('titel','=',@$input["skabelon"])
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->where('company_id','=',0)
                            ->where('dato','=',0)
                            ->orderby('id','ASC')
                            ->count();
            if(!empty($skabelon_count) && $skabelon_count > 0)
            {
                $skabelon = DB::table('skabeloner_foredit')
                                ->where('titel','=',@$input["skabelon"])
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('company_id','=',0)
                                ->where('dato','=',0)
                                ->orderby('id','ASC')
                                ->first(array('indhold','titel','custom_template','type'));
            }
            else
            {
                $skabelon = DB::table('skabeloner')
                            ->where('titel','=',@$input["skabelon"])
                            ->where('company_id','=',0)
                            ->where('dato','=',0)
                            ->orderby('id','ASC')
                            ->first(array('indhold','titel','custom_template','type'));

            }
            $custom_template    =   0;
            $selected_template=@$input["skabelon"];
            $relation   =   0;
        }
        else
        {
            $skabelon_count = DB::table('skabeloner_foredit')
                            ->where('id','=',@$input["skabelon"])
                            ->where('company_id','=',@$fetchCompany->id)
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->orderby('id','DESC')
                            ->count();
            if(!empty($skabelon_count) && $skabelon_count > 0)
            {
                $skabelon = DB::table('skabeloner_foredit')
                            ->where('id','=',@$input["skabelon"])
                            ->where('company_id','=',@$fetchCompany->id)
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->orderby('id','DESC')
                            ->first(array('indhold','titel','custom_template','type'));
            }
            else
            {
                $skabelon = DB::table('skabeloner')
                            ->where('id','=',@$input["skabelon"])
                            ->where('company_id','=',@$fetchCompany->id)
                            ->orderby('id','DESC')
                            ->first(array('indhold','titel','custom_template','type'));

            }
            $selected_template=@$skabelon->titel;
            if(@$skabelon->custom_template!=3 && @$skabelon->custom_template!=4 && @$skabelon->custom_template!=5 && @$skabelon->custom_template!=6 && @$skabelon->custom_template!=7 && @$skabelon->custom_template!=8 && @$skabelon->custom_template!=9 && @$skabelon->custom_template!=10 )
            {
                if(@$skabelon->custom_template==1)
                {
                    $relation           =   1;
                    $custom_template    =   1;
                }
                else
                {
                    $relation           =   0;
                    $custom_template    =   0;
                }
            }
            else if(@$skabelon->custom_template!=3 && @$skabelon->custom_template==4)
            {
                $relation           =   4;
                $custom_template    =   4;
            }
            else if(@$skabelon->custom_template!=3 && @$skabelon->custom_template==5)
            {
                $relation           =   5;
                $custom_template    =   5;
            }
            else if(@$skabelon->custom_template!=3 && @$skabelon->custom_template==6)
            {
                $relation           =   6;
                $custom_template    =   6;
            }
            else if(@$skabelon->custom_template!=3 && @$skabelon->custom_template==7)
            {
                $relation           =   7;
                $custom_template    =   7;
            }
            else if(@$skabelon->custom_template!=3 && @$skabelon->custom_template==8)
            {
                $relation           =   8;
                $custom_template    =   8;
            }
            else if(@$skabelon->custom_template!=3 && @$skabelon->custom_template==9)
            {
                $relation           =   9;
                $custom_template    =   9;
            }
            else if(@$skabelon->custom_template!=3 && @$skabelon->custom_template==10)
            {
                $relation           =   10;
                $custom_template    =   10;
            }
            else
            {
                $relation           =   3;
                $custom_template    =   3;
            }
        }
        // Luqman arshad code
        try {
            DB::beginTransaction();
                if(@$input['old_template_selected']==@$input['new_template_selected'])
                {
                    if(@$input['openPopup'] == 1 || @$input['openPopup'] == 2)
                    {
                        DB::table('skabeloner')
                            ->where('company_id','=',@$fetchCompany->id)
                            ->where('titel','=',@$id)
                            ->update(array(
                                'template' => @$selected_template,
                                'relation' => @$relation,
                                'custom_template'   => @$custom_template,
                                'type' => @$skabelon->type
                            ));
                    }
                    else
                    {
                        $skabelon_check = DB::table('skabeloner')
                                    ->where('titel','=',$id)
                                    ->where('company_id','=',@$fetchCompany->id)
                                    ->orderby('id','DESC')
                                    ->first(array('indhold','titel','custom_template','type', 'template'));
                        // echo $selected_template.' == '.$skabelon_check->template;
                        // die();
                        if($selected_template == $skabelon_check->template)
                        {
                            DB::table('skabeloner')
                            ->where('company_id','=',@$fetchCompany->id)
                            ->where('titel','=',@$id)
                            ->update(array(
                                'template' => @$selected_template,
                                'relation' => @$relation,
                                'custom_template'   => @$custom_template,
                                'type' => @$skabelon->type,
                            ));
                        }
                        else
                        {
                            DB::table('skabeloner')
                            ->where('company_id','=',@$fetchCompany->id)
                            ->where('titel','=',@$id)
                            ->update(array(
                                'template' => @$selected_template,
                                'relation' => @$relation,
                                'indhold'   => @$skabelon->indhold,
                                'custom_template'   => @$custom_template,
                                'type' => @$skabelon->type
                            ));
                        }

                        
                    }
                }
                else
                {
                    if(!empty(@$input['openPopup']) && @$input['openPopup'] == 2)
                    {
                        DB::table('skabeloner')
                            ->where('company_id','=',@$fetchCompany->id)
                            ->where('titel','=',@$id)
                            ->update(array(
                                'template'  => @$selected_template,
                                'relation'  => @$relation,
                                'custom_template'   => @$custom_template,
                                'type' => @$skabelon->type
                            ));
                    }
                    else
                    {
                        DB::table('skabeloner')
                            ->where('company_id','=',@$fetchCompany->id)
                            ->where('titel','=',@$id)
                            ->update(array(
                                'template'  => @$selected_template,
                                'indhold'   => @$skabelon->indhold,
                                'relation'  => @$relation,
                                'custom_template'   => @$custom_template,
                                'type' => @$skabelon->type
                            ));
                    }
                        // die('Updated');
                }
                // die('Not Updated');
                $datoExplode = explode("-",@$input["dato"]);
                //Opdater database
                if($fetchCompany->member_ship == 'pro')
                {
                    $input['defaultLokaleProcent'] = @$defaultLokaleVal;
                    $input['defaultLokaleProgramCode'] = @$defaultLokaleProgramCode;
                }
                // echo "Ajax:<br><br><pre>";
                // print_r($input);
                // echo "</pre>";
                // die();
                if(!empty($input['block']) && $input['block'] == 1)
                {
                    $hovedrengoring_type = @$input['block'];
                    $extraAntalKvadratmeter1 = @$input['extraAntalKvadratmeter'];
                    $extraKvadratmeterPris1 = @$input['extraKvadratmeterPris'];
                    $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring1'];
                    $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring1'];
                }
                else 
                {
                    $hovedrengoring_type = @$input['block'];
                    $extraAntalKvadratmeter1 = @$input['extraTidsforbrug'];
                    $extraKvadratmeterPris1 = @$input['extraTimepris'];
                    $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring2'];
                    $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring2'];
                }
        
            // DB::beginTransaction();
            // try 
            // {
            DB::table('tilbud')
                ->where('id','=',$id)
                ->where('company_id','=',$fetchCompany->id)
                ->delete();
            $offerId = DB::table('tilbud')
                        ->insertGetId(array('id' => @$id,
                                            'company_id' => $fetchCompany->id,
                                            'kundeid' => @$input["kunde"],
                                            'tilbudRettet' => time(),
                                            'tilbudOprettet' => mktime(0,0, 0, @$datoExplode[1], @$datoExplode[0], @$datoExplode[2]),
                                            'titel' => @$input["titel"],
                                            'tilbud_number' => (isset($tilbud->tilbud_number) && $tilbud->tilbud_number != null)?$tilbud->tilbud_number:0,
                                            'status' => @$input["status"],
                                            'being_user' => $tilbud->being_user,
                                            'tilbudsData' => json_encode(@$input),
                                            'kundeNewOrOld' => @$input["kundeNewOrOld"],
                                            'ren_hverdag' => @$input["ren_hverdag"],
                                            'dato' => @$input["dato"],
                                            'opretcommentNote' => @$input["opretcommentNote"],  
                                            'timeloen' => @$input["timeloen"],
                                            'materiale' => @$input["materiale"],
                                            'loentillaeg' => @$input["loentillaeg"],
                                            'medarbjeder' => @$input["medarbjeder"], 
                                            'aften' => @$input["aften"],
                                            'nat' => @$input["nat"],
                                            'weekend' => @$input["weekend"],
                                            'lokaletypeValue' => @$input["lokaletypeValue"],
                                            'extraTidsforbrug' => @$input["extraTidsforbrug"],
                                            'extraTimepris' => @$input["extraTimepris"],
                                            'extraHoved' => @$input["extraHoved"],
                                            'extraHovedNote' => @$input["extraHovedNote"],
                                            'extraKoersel' => @$input["extraKoersel"],
                                            'extraKoerselNote' => @$input["extraKoerselNote"],
                                            'extraRent' => @$input["extraRent"],
                                            'extraRentNote' => @$input["extraRentNote"],
                                            'extraOevrige' => @$input["extraOevrige"],
                                            'extraOevrigeNote' => @$input["extraOevrigeNote"],
                                            'extraPeriod' => @$input["extraPeriod"],
                                            'extraPeriodNote' => @$input["extraPeriodNote"],
                                            'extraTime' => @$input["extraTime"],
                                            'extraTimeNote' => @$input["extraTimeNote"],
                                            'extraWalking' => @$input["extraWalking"],
                                            'extraWalkingNote' => @$input["extraWalkingNote"],
                                            'calculatedtimeHour' => @$input["calculatedtimeHour"],
                                            'calculatedtimeMin' => @$input["calculatedtimeMin"],
                                            'timeBonusAften' => @$input["timeBonusAften"],
                                            'timeBonusNat' => @$input["timeBonusNat"],
                                            'timeBonusWeekend' => @$input["timeBonusWeekend"],
                                            'calculatedprice' => @$input["calculatedprice"],
                                            'skabelon' => @$input["skabelon"],
                                            'dokumenterSorted' => @$input["dokumenterSorted"],
                                            'dokumenterSorted_cus' => @$input["dokumenterSorted_cus"],
                                            'old_template_selected' => @$input["old_template_selected"],
                                            'new_template_selected' => @$input["new_template_selected"],
                                            'dokumenterSorted_cus_smp_new' => @$input["dokumenterSorted_cus_smp_new"],
                                            'dokumenterSorted_cus_smp_old_remove'=> @$removedString,
                                            'priceNormal' => @$input["priceNormal"],
                                            'priceVindueIndvendige' => @$input["priceVindueIndvendige"],
                                            'priceVindueUdvendige' => @$input["priceVindueUdvendige"],
                                            'priceVindueInterne' => @$input["priceVindueInterne"],
                                            'priceVindueAfrensning' => @$input["priceVindueAfrensning"],
                                            'priceVindueAndet' => @$input["priceVindueAndet"],
                                            'priceGulv' => @$input["priceGulv"],
                                            'submit' => @$input["submit"],
                                            'extraVindueFortjeneste' => @$input["extraVindueFortjeneste"],
                                            'extraVindueIndvendige' => @$input["extraVindueIndvendige"],
                                            'extraVindueIndvendigecalculatedprice' => @$input["extraVindueIndvendigecalculatedprice"],
                                            'extraVindueUdvendige' => @$input["extraVindueUdvendige"],
                                            'extraVindueUdvendigecalculatedprice' => @$input["extraVindueUdvendigecalculatedprice"],
                                            'extraVindueInterne' => @$input["extraVindueInterne"],
                                            'extraVindueInternecalculatedprice' => @$input["extraVindueInternecalculatedprice"],
                                            'extraVindueAfrensning' => @$input["extraVindueAfrensning"],
                                            'extraVindueAfrensningcalculatedprice' => @$input["extraVindueAfrensningcalculatedprice"],
                                            'extraVindueAndet' => @$input["extraVindueAndet"],
                                            'extraVindueAndetcalculatedprice' => @$input["extraVindueAndetcalculatedprice"],
                                            'extraGulvPolish' => @$input["extraGulvPolish"],
                                            'extraGulvOliering' => @$input["extraGulvOliering"],
                                            'extraGulvOpskuring' => @$input["extraGulvOpskuring"],
                                            'extraGulvPolering' => @$input["extraGulvPolering"],
                                            'extraGulvAfrensning' => @$input["extraGulvAfrensning"],
                                            'extraGulvFortjeneste' => @$input["extraGulvFortjeneste"],
                                            'calculatedpriceGulv' => @$input["calculatedpriceGulv"],
                                            'txtLokalerId' => json_encode(@$input["txtLokalerId"]),
                                            'txtLokalerValue' => json_encode(@$input["txtLokalerValue"]),
                                            'defaultLokaleProcent' => json_encode(@$input["txtLokalerValue"]),
                                            'txtLokalerId2' => json_encode(@$input["txtLokalerId2"]),
                                            'txtProgramCode' => json_encode(@$input["txtProgramCode"]),
                                            'defaultLokaleProgramCode' => json_encode(@$input["txtProgramCode"]),
                                            'need_lokalekode_val' => @$need_lokalekode_val,
                                            'indexregulering' => @$indexregulering,
                                            'extraHelligdagstillaegNote' => @$input["extraHelligdagstillaegNote"],
                                            'extraHelligdagstillaeg' => @$input["extraHelligdagstillaeg"],
                                            'helligdagstillaeg' => @$input["helligdagstillaeg"],
                                            'hovedrengoring_type' => @$hovedrengoring_type,
                                            'extraAntalKvadratmeter1' => @$extraAntalKvadratmeter1,
                                            'extraKvadratmeterPris1' => @$extraKvadratmeterPris1,
                                            'extraFortjenesteHovedrengoring1' => @$extraFortjenesteHovedrengoring1,
                                            'extraCalculatedHovedrengoring1' => @$extraCalculatedHovedrengoring1,
                                            'basisydelse1_cb' => 1,
                                            'basisydelse1_txt' => str_replace(',', '.',@$input["basisydelse1_txt"]),
                                            'basisydelse1_detail' => @$input["basisydelse1_detail"],
                                            'basisydelse2_cb' => @$input["basisydelse2_cb"],
                                            'basisydelse2_txt' => str_replace(',', '.',@$input["basisydelse2_txt"]),
                                            'basisydelse2_detail' => @$input["basisydelse2_detail"],
                                            'basisydelse3_cb' => @$input["basisydelse3_cb"],
                                            'basisydelse3_txt' => str_replace(',', '.',@$input["basisydelse3_txt"]),
                                            'basisydelse3_detail' => @$input["basisydelse3_detail"],
                                            'offer_name' => @$input["offer_name"],
                                            'elektriker_cb' => @$input["elektriker_cb"],
                                            'vvs_cb' => @$input["vvs_cb"],
                                            'kloak_service_cb' => @$input["kloak_service_cb"],
                                            'tomrer_cb' => @$input["tomrer_cb"],
                                            'ventilation_cb' => @$input["ventilation_cb"],
                                            'maler_cb' => @$input["maler_cb"],
                                            'murer_cb' => @$input["murer_cb"],
                                            'facaderensFliserens_cb' => @$input["facaderensFliserens_cb"],
                                            'glarmester_cb' => @$input["glarmester_cb"],
                                            'Porte_cb' => @$input["Porte_cb"],
                                            'gulve_cb' => @$input["gulve_cb"],
                                            'rengoring_cb' => @$input["rengoring_cb"],
                                            'Vicevrt_cb' => @$input["Vicevrt_cb"],
                                            'materialer_cb' => @$input["materialer_cb"]
                                        ));
                
                DB::table('tilbud_details')
                    ->where('tilbud_id','=',$id)
                    ->where('company_id','=',$fetchCompany->id)
                    ->delete();
                $tilbud_details_foredit = [];
                $tilbud_details_foredit = DB::table('tilbud_details_foredit')
                                            ->where('foredit_id', '=', @$input['foredit_id'])
                                            ->where('tilbud_id', '=', $id)
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->get();
                foreach($tilbud_details_foredit as $i=>$data_details_foredit)
                {
                    // 'id' => @$data_details_foredit->id,
                     DB::table('tilbud_details')
                        ->insert(array( 'tilbud_id' => @$data_details_foredit->tilbud_id,
                                        'tilbud_temp_id' => @$data_details_foredit->tilbud_temp_id,
                                        'company_id' => $fetchCompany->id,
                                        'row_index' => @$data_details_foredit->row_index,
                                        'row_key'=> @$data_details_foredit->row_key,
                                        'lokalebetegnelse' => @$data_details_foredit->lokalebetegnelse,
                                        'lokalebetegnelse_trans' => @$data_details_foredit->lokalebetegnelse_trans,
                                        'lokaletype' => @$data_details_foredit->lokaletype,
                                        'kvm' => @$data_details_foredit->kvm,
                                        'hverdag' => @$data_details_foredit->hverdag,
                                        'procent' => @$data_details_foredit->procent,
                                        'floortype' => @$data_details_foredit->floortype,
                                        'floorcode' => @$data_details_foredit->floorcode,
                                        'bemaerkning' => @$data_details_foredit->bemaerkning,
                                        'bemaerkning_trans' => @$data_details_foredit->bemaerkning_trans,
                                        'sideskift_val' => @$data_details_foredit->sideskift_val,
                                        'sideskift' => @$data_details_foredit->sideskift,
                                        'lokalerDays' => @$data_details_foredit->lokalerDays
                                    ));
                }
                DB::table('tilbud_foredit')
                    ->where('foredit_id', '=', @$input['foredit_id'])
                    ->where('id','=',$id)
                    ->where('company_id','=',$fetchCompany->id)
                    ->delete();
                DB::table('tilbud_details_foredit')
                    ->where('foredit_id', '=', @$input['foredit_id'])
                    ->where('tilbud_id','=',$id)
                    ->where('company_id','=',$fetchCompany->id)
                    ->delete();
                DB::commit();
                return Redirect::to('tilbud/tekstnew/'.@$id.'/e');

            } catch (\Exception $e) {
                DB::rollBack();  
                // Log the exception if needed
                \Log::error('Error creating tilbud: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Something went wrong. Please try again.');
            }
        // } 
        // catch (\Exception $e) 
        // {
        //     DB::rollback();
        //     // something went wrong
        // }
            
    }
    public function tekstTilbud($id, $type='')
    {
        
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {

            $fetchCompany = array();
                
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
            
            $tilbud = DB::table('tilbud')
                        ->where('company_id','=',$fetchCompany->id)
                        ->where('id','=',$id)
                        ->first();
            if(count((array)$tilbud) <= 0)
            {
                // return response('<h1>Unauthorized Access</h1>', 402);
                abort(403, 'Unauthorized access.');
            }

            if($this->isTilbud($id) && isset($id))
            {
                
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;
                
                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
                
                
                // if($fetchCompany->member_ship == 'basis')
                // {
                //     $tilbud_kunde_exist = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                //                             ->where('id', '=', $id)->where('kundeid', '!=', 0)->first(array('id'));
                    
                //     if($tilbud_kunde_exist){
                //         if(is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_kunde_exist->id))){
                //             return Redirect::back()->with('warning', __('member.cannot_edit_subscribe', array('subs_link' => URL('member/kunder/subscribe'))));
                //         }
                //     }
                // }
                
                return view('tilbud/tilbudtekstnew', [
                                                        'mainheading' => @$mainheading, 
                                                        'fetchCompany' => @$fetchCompany,
                                                        'has_admin' => @$has_admin,
                                                        'menu' => @$menu,
                                                        'id' => @$id,
                                                        'type' => @$type
                                                        //'randomDate' => $randomDate
                                                    ]);
            }
        }
    }


    public function tekstTilbud2($id, $type='')
    {
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
                
            $tilbud = DB::table('tilbud')
                        ->where('company_id','=',$fetchCompany->id)
                        ->where('id','=',$id)
                        ->first();
            if(count((array)$tilbud) <= 0)
            {
                // return response('<h1>Unauthorized Access</h1>', 402);
                abort(403, 'Unauthorized access.');
            }
            if($this->isTilbud($id) && isset($id))
            {
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
               
                // if($fetchCompany->member_ship == 'basis')
                // {
                //     $tilbud_kunde_exist = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                //                             ->where('id', '=', $id)->where('kundeid', '!=', 0)->first(array('id'));
                    
                //     if($tilbud_kunde_exist){
                //         if(is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_kunde_exist->id))){
                //             return Redirect::back()->with('warning', __('member.cannot_edit_subscribe', array('subs_link' => URL('member/kunder/subscribe'))));
                //         }
                //     }
                // }

                return view('tilbud/tilbudtekstnew2', [
                                                        'mainheading' => @$mainheading, 
                                                        'fetchCompany' => @$fetchCompany,
                                                        'has_admin' => @$has_admin,
                                                        'menu' => @$menu,
                                                        'id' => @$id,
                                                        'type' => @$type
                                                        //'randomDate' => $randomDate
                                                    ]);
            }
        }
    }

    public function tekstPopupTilbud($id, $ptype)
    {
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
            $tilbud = DB::table('tilbud')
                        ->where('company_id','=',$fetchCompany->id)
                        ->where('id','=',$id)
                        ->first();
            if((count((array)$tilbud) <= 0) && @$ptype == 'E')
            {
                // return response('<h1>Unauthorized Access</h1>', 402);
                abort(403, 'Unauthorized access.');
            }
            
            if($this->isTilbud($id) && isset($id))
            {
                $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
                Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

                $mainheading = 'Tilbud';
                $has_admin = @$this->has_access('is_admin');
                $menu = 'tilbud';
               
                // if($fetchCompany->member_ship == 'basis')
                // {
                //     $tilbud_kunde_exist = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                //                             ->where('id', '=', $id)->where('kundeid', '!=', 0)->first(array('id'));
                    
                //     if($tilbud_kunde_exist){
                //         if(is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$tilbud_kunde_exist->id))){
                //             return Redirect::back()->with('warning', __('member.cannot_edit_subscribe', array('subs_link' => URL('member/kunder/subscribe'))));
                //         }
                //     }
                // }

                return view('tilbud/tilbudtekstpopup', [
                                                        'mainheading' => @$mainheading, 
                                                        'fetchCompany' => @$fetchCompany,
                                                        'has_admin' => @$has_admin,
                                                        'menu' => @$menu,
                                                        'id' => @$id,
                                                        'ptype' => @$ptype
                                                        //'randomDate' => $randomDate
                                                    ]);
            }
        }
    }

    public function tekstPopupTilbudAutoSaved()
    {
        
        $userMetaData = DB::table('users_metadata')
                            ->where('user_id','=',Auth::user()->id)
                            ->first();
        Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

        $mainheading = 'Tilbud';
        $has_admin = @$this->has_access('is_admin');
        $menu = 'tilbud';
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
        
        return view('tilbud/tilbudtekstpopup_autosave', [
                                                'mainheading' => @$mainheading, 
                                                'fetchCompany' => @$fetchCompany,
                                                'has_admin' => @$has_admin,
                                                'menu' => @$menu
                                                //'randomDate' => $randomDate
                                            ]);
            
    }

    

    public function iframepopup()
    {
        $userMetaData = DB::table('users_metadata')
                                    ->where('user_id','=',Auth::user()->id)
                                    ->first();
        Auth::user()->name = @$userMetaData->first_name.' '.@$userMetaData->last_name;

        $mainheading = 'Tilbud';
        $has_admin = @$this->has_access('is_admin');
        $menu = 'tilbud';
        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
        
        return view('tilbud/iframepopup', [
                                                'mainheading' => @$mainheading, 
                                                'fetchCompany' => @$fetchCompany,
                                                'has_admin' => @$has_admin,
                                                'menu' => @$menu
                                            ]);
    }
    

    public function updatedIndexLineforedit(Request $request)
    {  
        $input = array();
        $input = @$request->post();
        $fetchCompany = array();
        $fetchCompany = $this->fetchCompany();
        $data = json_decode($input['data']);
        foreach($data as $i=>$d)
        {
            if(!empty($data[$i]->data_id) && $data[$i]->data_id == 'lokaltid')
            {
                try 
                {
                    if(isset($input['data_type']) && $input['data_type'] == 'C')
                    {
                        if(isset($data[$i]->data_key) && $data[$i]->data_key == 'lokaltid')
                        {
                            $data[$i]->data_index = 1500;
                        }
                        DB::table('tilbud_details_foredit')
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->where('row_key','=',@$data[$i]->data_key)
                            ->where('tilbud_temp_id','=',@$data[$i]->tilbud_id)
                            ->where('company_id','=',$fetchCompany->id)
                            ->update(array(
                                            'row_index' => @$data[$i]->data_index                  
                                            ));
                    }
                    else 
                    {
                        if(isset($data[$i]->data_key) && $data[$i]->data_key == 'lokaltid')
                        {
                            $data[$i]->data_index = 1500;
                        }
                        DB::table('tilbud_details_foredit')
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->where('row_key','=',@$data[$i]->data_key)
                            ->where('tilbud_id','=',@$data[$i]->tilbud_id)
                            ->where('company_id','=',$fetchCompany->id)
                            ->update(array(
                                            'row_index' => @$data[$i]->data_index                  
                                            ));   
                    }
                    // echo @$data[$i]->data_id.' === '.@$data[$i]->tilbud_id.' === '.@$data[$i]->data_index.'<br>';
                }
                catch(\Exception $e)
                {
                    $myretval = "0__E__9__AJTC__".time();
                    Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                    return $myretval;
                }
            }
            else 
            {
                try 
                {
                    
                    if(isset($input['data_type']) && $input['data_type'] == 'C')
                    {
                        if(isset($data[$i]->data_key) && $data[$i]->data_key == 'lokaltid')
                        {
                            $data[$i]->data_index = 1500;
                        }
                        DB::table('tilbud_details_foredit')
                            ->where('foredit_id', '=', @$input['foredit_id'])
                            ->where('id','=',@$data[$i]->data_id)
                            ->where('tilbud_temp_id','=',@$data[$i]->tilbud_id)
                            ->where('company_id','=',$fetchCompany->id)
                            ->update(array(
                                            'row_index' => @$data[$i]->data_index                  
                                            ));
                    }
                    else 
                    {
                        if(isset($data[$i]->data_key) && $data[$i]->data_key == 'lokaltid')
                        {
                            $data[$i]->data_index = 1500;
                        }
                        DB::table('tilbud_details_foredit')
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('id','=',@$data[$i]->data_id)
                                ->where('tilbud_id','=',@$data[$i]->tilbud_id)
                                ->where('company_id','=',$fetchCompany->id)
                                ->update(array(
                                                'row_index' => @$data[$i]->data_index                  
                                                ));
                    }
                }
                catch(\Exception $e)
                {
                    $myretval = "0__E__10__AJTC__".time();
                    Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                    return $myretval;
                }
            }   
        }
        return 1;                
    }

    

    public function opret(Request $request, $kunde=0)
    {
         
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            // date_default_timezone_set('Europe/Copenhagen');
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $input = array();
            $input = $request->input();
            $input['kunde'] = $kunde;
            $mainheading = 'Tilbud';
            $has_admin = $this->has_access('is_admin');
            $menu = 'tilbud';
            $fetchCompany = array();
            $fetchCompany = DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'companies.setting_payment',
                                                'companies.setting_lokaletypes',
                                                'companies.c_modul_translate',
                                                'companies.setting_lokaletypes_programcode',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'));
            // echo "<pre>";
            // print_r($fetchCompany);
            // echo "</pre>";
            // die();
            $paid_translation = [];
            $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
            $paid_new_feature = [];
            $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
            $paid_basisydelse = [];
            $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                        
            $verify_tilbud = 0;
            if($this->has_access('is_admin'))
            {
                $verify_tilbud = 1;
            }
            else
            {
                
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                    // echo "<pre>";
                    // print_r($subs);
                    // echo "</pre>";
                    // die();
                    if(!empty($subs))
                    {
                        $verify_tilbud = 1;
                    }
                }
                else
                {
                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //  CHECKING BY TABLE COUNT
                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                    $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                    $tilbud_month_count = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                                                                ->where('tilbudRettet', '>', $month_start_datetime)
                                                                ->where('tilbudRettet', '<', $month_end_datetime)
                                                                ->count();
                    $verify_tilbud = 0;
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    if($tilbud_month_count < Config::get('stripe.company_monthly_tilbud_limit'))
                    {
                        
                        $verify_tilbud = 1;
                    }
                    else
                    {
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
                        // die();
                        if(!empty($verify))
                        {
                            $verify_tilbud = 1;
                        }
                        // die($fetchCompany->member_ship);
                    }
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    
                }
            }
            if($verify_tilbud == 1)
            {
                $trans_check = $fetchCompany->c_modul_translate;
                $tilbud = json_decode($fetchCompany->setting_offers);
                // echo "<pre>";
                // print_r($tilbud);
                // echo "</pre>";
                // die();
                $lokaletypes = array();
                $lokaletypesstatus = array();
                $lokaletypes2 = array();
                $lokaletypesstatus2 = array();
                
                
                if($fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];

                    if(count($setting_lokaletypes) > 0)
                    {
                        
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $lokaletypes[$index] = $setting_lokaletype;
                            $lokaletypesstatus[$index] = 'global';
                        }
                    }

                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $lokaletypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $lokaletypesstatus2[$index_programcode] = 'global';
                            }
                        }
                    }
                }
                // echo $fetchCompany->id;
                // echo "<pre>";
                // print_r($lokaletypes2);
                // echo "</pre>";
                // die();
                $kunde  = array();
                $kunder = array();
                if(isset($input['kunde']))
                {
                    if(@$input['kunde'] != '')
                    {
                        $kunde = DB::table('kunder')
                                    ->where('id','=',$input['kunde'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->first();
                        if(count((array)$kunde) <= 0)
                        {
                            // return response('<h1>Unauthorized Access</h1>', 402);
                            abort(403, 'Unauthorized access.');
                        }
                    }
                    
                    $kunder = DB::table('kunder')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('deaktiveret','=',0)
                                    ->where('id', '=', $input['kunde'])
                                    ->get();
                    // echo "<pre>";
                    // // print_r(Auth::user()->all());
                    // print_r($kunde);
                    // echo "</pre>";
                    // die();
                }
                $koder = array(175 => '0xx',            
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777'
                            );
                $i = 0;

                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();

                $excludedTypes = [7, 8, 9];

                $skabeloner = DB::table('skabeloner')
                    ->where('company_id', $fetchCompany->id)
                    ->where('dato', '!=', 0)
                    ->whereNotIn('type', $excludedTypes)  // Exclude type 7, 8, 9
                    ->orderBy('titel', 'ASC')
                    ->get();
             
                $dokumenter = DB::table('dokumenter')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('dato','!=',0)
                                    ->get();
 
                return view('tilbud/tilbudopretnewimpr', [
                                                    'mainheading' => $mainheading, 
                                                    'has_admin'    => $has_admin,
                                                    'menu'         => $menu,
                                                    'input'        => $input,
                                                    'fetchCompany' => $fetchCompany,
                                                    'tilbud'       => $tilbud,
                                                    'trans_check'  => $trans_check,
                                                    'kunde'        => $kunde,
                                                    'kunder'       => $kunder,
                                                    'koder'        => $koder,
                                                    'i'            => $i,
                                                    'lokaletypes'  => $lokaletypes,
                                                    'lokaletypesstatus' => $lokaletypesstatus,
                                                    'lokaletypes2' => $lokaletypes2,
                                                    'lokaletypesstatus2' => $lokaletypesstatus2,
                                                    'lokaletyper'  => $lokaletyper,
                                                    'skabeloner'   => $skabeloner,
                                                    'dokumenter'   => $dokumenter,
                                                    'paid_translation' => @$paid_translation,
                                                    'paid_new_feature' => @$paid_new_feature,
                                                    'paid_basisydelse' => @$paid_basisydelse
                                                ]);
            }
            //  IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
            return Redirect::to('kunder/subscribe?e=1')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
        }
    }

    public function opretVinduespolering(Request $request, $kunde=0)
    {
         
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            // date_default_timezone_set('Europe/Copenhagen');
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $input = array();
            $input = $request->input();
            $input['kunde'] = $kunde;
            $mainheading = 'Tilbud';
            $has_admin = $this->has_access('is_admin');
            $menu = 'tilbud';
            $fetchCompany = array();
            $fetchCompany = DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'companies.setting_payment',
                                                'companies.setting_lokaletypes',
                                                'companies.c_modul_translate',
                                                'companies.setting_lokaletypes_programcode',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'));
            // echo "<pre>";
            // print_r($fetchCompany);
            // echo "</pre>";
            // die();
            $paid_translation = [];
            $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
            $paid_new_feature = [];
            $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
            $paid_basisydelse = [];
            $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                        
            $verify_tilbud = 0;
            if($this->has_access('is_admin'))
            {
                $verify_tilbud = 1;
            }
            else
            {
                
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                    // echo "<pre>";
                    // print_r($subs);
                    // echo "</pre>";
                    // die();
                    if(!empty($subs))
                    {
                        $verify_tilbud = 1;
                    }
                }
                else
                {
                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //  CHECKING BY TABLE COUNT
                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                    $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                    $tilbud_month_count = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                                                                ->where('tilbudRettet', '>', $month_start_datetime)
                                                                ->where('tilbudRettet', '<', $month_end_datetime)
                                                                ->count();
                    $verify_tilbud = 0;
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    if($tilbud_month_count < Config::get('stripe.company_monthly_tilbud_limit'))
                    {
                        
                        $verify_tilbud = 1;
                    }
                    else
                    {
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
                        // die();
                        if(!empty($verify))
                        {
                            $verify_tilbud = 1;
                        }
                        // die($fetchCompany->member_ship);
                    }
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    
                }
            }
            if($verify_tilbud == 1)
            {
                $trans_check = $fetchCompany->c_modul_translate;
                $tilbud = json_decode($fetchCompany->setting_offers);
                // echo "<pre>";
                // print_r($tilbud);
                // echo "</pre>";
                // die();
                $lokaletypes = array();
                $lokaletypesstatus = array();
                $lokaletypes2 = array();
                $lokaletypesstatus2 = array();
                
                
                if($fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];

                    if(count($setting_lokaletypes) > 0)
                    {
                        
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $lokaletypes[$index] = $setting_lokaletype;
                            $lokaletypesstatus[$index] = 'global';
                        }
                    }

                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $lokaletypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $lokaletypesstatus2[$index_programcode] = 'global';
                            }
                        }
                    }
                }
                // echo $fetchCompany->id;
                // echo "<pre>";
                // print_r($lokaletypes2);
                // echo "</pre>";
                // die();
                $kunde  = array();
                $kunder = array();
                if(isset($input['kunde']))
                {
                    if(@$input['kunde'] != '')
                    {
                        $kunde = DB::table('kunder')
                                    ->where('id','=',$input['kunde'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->first();
                        if(count((array)$kunde) <= 0)
                        {
                            // return response('<h1>Unauthorized Access</h1>', 402);
                            abort(403, 'Unauthorized access.');
                        }
                    }
                    
                    $kunder = DB::table('kunder')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('deaktiveret','=',0)
                                    ->where('id', '=', $input['kunde'])
                                    ->get();
                    // echo "<pre>";
                    // // print_r(Auth::user()->all());
                    // print_r($kunde);
                    // echo "</pre>";
                    // die();
                }
                $koder = array(175 => '0xx',            
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777'
                            );
                $i = 0;

                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();

                $skabeloner = DB::table('skabeloner')
                                    ->wherein('company_id',array($fetchCompany->id))
                                    ->where('dato','!=',0)
                                    ->where('type','7')
                                    ->orderby('titel','ASC')
                                    ->get();
                
                $dokumenter = DB::table('dokumenter')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('dato','!=',0)
                                    ->get();
                $tilbud_shift =array();  
                return view('tilbud/tilbudvinduespolering', [
                                                    'tilbud_shift'       =>$tilbud_shift,
                                                    'mainheading' => $mainheading, 
                                                    'has_admin'    => $has_admin,
                                                    'menu'         => $menu,
                                                    'input'        => $input,
                                                    'fetchCompany' => $fetchCompany,
                                                    'tilbud'       => $tilbud,
                                                    'trans_check'  => $trans_check,
                                                    'kunde'        => $kunde,
                                                    'kunder'       => $kunder,
                                                    'koder'        => $koder,
                                                    'i'            => $i,
                                                    'lokaletypes'  => $lokaletypes,
                                                    'lokaletypesstatus' => $lokaletypesstatus,
                                                    'lokaletypes2' => $lokaletypes2,
                                                    'lokaletypesstatus2' => $lokaletypesstatus2,
                                                    'lokaletyper'  => $lokaletyper,
                                                    'skabeloner'   => $skabeloner,
                                                    'dokumenter'   => $dokumenter,
                                                    'paid_translation' => @$paid_translation,
                                                    'paid_new_feature' => @$paid_new_feature,
                                                    'paid_basisydelse' => @$paid_basisydelse
                                                ]);
            }
            //  IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
            return Redirect::to('kunder/subscribe?e=1')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
        }
    }
    public function opretHovedrengoring(Request $request, $kunde=0)
    {
         
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            // date_default_timezone_set('Europe/Copenhagen');
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $input = array();
            $input = $request->input();
            $input['kunde'] = $kunde;
            $mainheading = 'Tilbud';
            $has_admin = $this->has_access('is_admin');
            $menu = 'tilbud';
            $fetchCompany = array();
            $fetchCompany = DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'companies.setting_payment',
                                                'companies.setting_lokaletypes',
                                                'companies.c_modul_translate',
                                                'companies.setting_lokaletypes_programcode',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'));
            // echo "<pre>";
            // print_r($fetchCompany);
            // echo "</pre>";
            // die();
            $paid_translation = [];
            $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
            $paid_new_feature = [];
            $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
            $paid_basisydelse = [];
            $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                        
            $verify_tilbud = 0;
            if($this->has_access('is_admin'))
            {
                $verify_tilbud = 1;
            }
            else
            {
                
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                    // echo "<pre>";
                    // print_r($subs);
                    // echo "</pre>";
                    // die();
                    if(!empty($subs))
                    {
                        $verify_tilbud = 1;
                    }
                }
                else
                {
                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //  CHECKING BY TABLE COUNT
                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                    $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                    $tilbud_month_count = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                                                                ->where('tilbudRettet', '>', $month_start_datetime)
                                                                ->where('tilbudRettet', '<', $month_end_datetime)
                                                                ->count();
                    $verify_tilbud = 0;
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    if($tilbud_month_count < Config::get('stripe.company_monthly_tilbud_limit'))
                    {
                        
                        $verify_tilbud = 1;
                    }
                    else
                    {
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
                        // die();
                        if(!empty($verify))
                        {
                            $verify_tilbud = 1;
                        }
                        // die($fetchCompany->member_ship);
                    }
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    
                }
            }
            if($verify_tilbud == 1)
            {
                $trans_check = $fetchCompany->c_modul_translate;
                $tilbud = json_decode($fetchCompany->setting_offers);
                // echo "<pre>";
                // print_r($tilbud);
                // echo "</pre>";
                // die();
                $lokaletypes = array();
                $lokaletypesstatus = array();
                $lokaletypes2 = array();
                $lokaletypesstatus2 = array();
                
                
                if($fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];

                    if(count($setting_lokaletypes) > 0)
                    {
                        
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $lokaletypes[$index] = $setting_lokaletype;
                            $lokaletypesstatus[$index] = 'global';
                        }
                    }

                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $lokaletypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $lokaletypesstatus2[$index_programcode] = 'global';
                            }
                        }
                    }
                }
                // echo $fetchCompany->id;
                // echo "<pre>";
                // print_r($lokaletypes2);
                // echo "</pre>";
                // die();
                $kunde  = array();
                $kunder = array();
                if(isset($input['kunde']))
                {
                    if(@$input['kunde'] != '')
                    {
                        $kunde = DB::table('kunder')
                                    ->where('id','=',$input['kunde'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->first();
                        if(count((array)$kunde) <= 0)
                        {
                            // return response('<h1>Unauthorized Access</h1>', 402);
                            abort(403, 'Unauthorized access.');
                        }
                    }
                    
                    $kunder = DB::table('kunder')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('deaktiveret','=',0)
                                    ->where('id', '=', $input['kunde'])
                                    ->get();
                    // echo "<pre>";
                    // // print_r(Auth::user()->all());
                    // print_r($kunde);
                    // echo "</pre>";
                    // die();
                }
                $koder = array(175 => '0xx',            
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777'
                            );
                $i = 0;

                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();

                $skabeloner = DB::table('skabeloner')
                                    ->wherein('company_id',array($fetchCompany->id))
                                    ->where('dato','!=',0)
                                    ->where('type','8')
                                    ->orderby('titel','ASC')
                                    ->get();
                
                $dokumenter = DB::table('dokumenter')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('dato','!=',0)
                                    ->get();
                $tilbud_shift =array();  
                return view('tilbud/tilbudhovedrengoring', [
                                                    'tilbud_shift'       =>$tilbud_shift,
                                                    'mainheading' => $mainheading, 
                                                    'has_admin'    => $has_admin,
                                                    'menu'         => $menu,
                                                    'input'        => $input,
                                                    'fetchCompany' => $fetchCompany,
                                                    'tilbud'       => $tilbud,
                                                    'trans_check'  => $trans_check,
                                                    'kunde'        => $kunde,
                                                    'kunder'       => $kunder,
                                                    'koder'        => $koder,
                                                    'i'            => $i,
                                                    'lokaletypes'  => $lokaletypes,
                                                    'lokaletypesstatus' => $lokaletypesstatus,
                                                    'lokaletypes2' => $lokaletypes2,
                                                    'lokaletypesstatus2' => $lokaletypesstatus2,
                                                    'lokaletyper'  => $lokaletyper,
                                                    'skabeloner'   => $skabeloner,
                                                    'dokumenter'   => $dokumenter,
                                                    'paid_translation' => @$paid_translation,
                                                    'paid_new_feature' => @$paid_new_feature,
                                                    'paid_basisydelse' => @$paid_basisydelse
                                                ]);
            }
            //  IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
            return Redirect::to('kunder/subscribe?e=1')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
        }
    }
    public function opretGulv(Request $request, $kunde=0)
    {
         
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            // date_default_timezone_set('Europe/Copenhagen');
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $input = array();
            $input = $request->input();
            $input['kunde'] = $kunde;
            $mainheading = 'Tilbud';
            $has_admin = $this->has_access('is_admin');
            $menu = 'tilbud';
            $fetchCompany = array();
            $fetchCompany = DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'companies.setting_payment',
                                                'companies.setting_lokaletypes',
                                                'companies.c_modul_translate',
                                                'companies.setting_lokaletypes_programcode',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'));
            // echo "<pre>";
            // print_r($fetchCompany);
            // echo "</pre>";
            // die();
            $paid_translation = [];
            $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
            $paid_new_feature = [];
            $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
            $paid_basisydelse = [];
            $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                
                        
            $verify_tilbud = 0;
            if($this->has_access('is_admin'))
            {
                $verify_tilbud = 1;
            }
            else
            {
                
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                    // echo "<pre>";
                    // print_r($subs);
                    // echo "</pre>";
                    // die();
                    if(!empty($subs))
                    {
                        $verify_tilbud = 1;
                    }
                }
                else
                {
                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //  CHECKING BY TABLE COUNT
                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                    $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                    $tilbud_month_count = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                                                                ->where('tilbudRettet', '>', $month_start_datetime)
                                                                ->where('tilbudRettet', '<', $month_end_datetime)
                                                                ->count();
                    $verify_tilbud = 0;
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    if($tilbud_month_count < Config::get('stripe.company_monthly_tilbud_limit'))
                    {
                        
                        $verify_tilbud = 1;
                    }
                    else
                    {
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
                        // die();
                        if(!empty($verify))
                        {
                            $verify_tilbud = 1;
                        }
                        // die($fetchCompany->member_ship);
                    }
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    
                }
            }
            if($verify_tilbud == 1)
            {
                $trans_check = $fetchCompany->c_modul_translate;
                $tilbud = json_decode($fetchCompany->setting_offers);
                // echo "<pre>";
                // print_r($tilbud);
                // echo "</pre>";
                // die();
                $lokaletypes = array();
                $lokaletypesstatus = array();
                $lokaletypes2 = array();
                $lokaletypesstatus2 = array();
                
                
                if($fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];

                    if(count($setting_lokaletypes) > 0)
                    {
                        
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $lokaletypes[$index] = $setting_lokaletype;
                            $lokaletypesstatus[$index] = 'global';
                        }
                    }

                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $lokaletypes2[$index_programcode] = $setting_lokaletypes_programcode;
                                $lokaletypesstatus2[$index_programcode] = 'global';
                            }
                        }
                    }
                }
                // echo $fetchCompany->id;
                // echo "<pre>";
                // print_r($lokaletypes2);
                // echo "</pre>";
                // die();
                $kunde  = array();
                $kunder = array();
                if(isset($input['kunde']))
                {
                    if(@$input['kunde'] != '')
                    {
                        $kunde = DB::table('kunder')
                                    ->where('id','=',$input['kunde'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->first();
                        if(count((array)$kunde) <= 0)
                        {
                            // return response('<h1>Unauthorized Access</h1>', 402);
                            abort(403, 'Unauthorized access.');
                        }
                    }
                    
                    $kunder = DB::table('kunder')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('deaktiveret','=',0)
                                    ->where('id', '=', $input['kunde'])
                                    ->get();
                    // echo "<pre>";
                    // // print_r(Auth::user()->all());
                    // print_r($kunde);
                    // echo "</pre>";
                    // die();
                }
                $koder = array(175 => '0xx',            
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777'
                            );
                $i = 0;

                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();

                $skabeloner = DB::table('skabeloner')
                                    ->wherein('company_id',array($fetchCompany->id))
                                    ->where('dato','!=',0)
                                    ->where('type','9')
                                    ->orderby('titel','ASC')
                                    ->get();
                
                $dokumenter = DB::table('dokumenter')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('dato','!=',0)
                                    ->get();
                $tilbud_shift =array();  
                return view('tilbud/tilbudgulv', [
                                                    'tilbud_shift'       =>$tilbud_shift,
                                                    'mainheading' => $mainheading, 
                                                    'has_admin'    => $has_admin,
                                                    'menu'         => $menu,
                                                    'input'        => $input,
                                                    'fetchCompany' => $fetchCompany,
                                                    'tilbud'       => $tilbud,
                                                    'trans_check'  => $trans_check,
                                                    'kunde'        => $kunde,
                                                    'kunder'       => $kunder,
                                                    'koder'        => $koder,
                                                    'i'            => $i,
                                                    'lokaletypes'  => $lokaletypes,
                                                    'lokaletypesstatus' => $lokaletypesstatus,
                                                    'lokaletypes2' => $lokaletypes2,
                                                    'lokaletypesstatus2' => $lokaletypesstatus2,
                                                    'lokaletyper'  => $lokaletyper,
                                                    'skabeloner'   => $skabeloner,
                                                    'dokumenter'   => $dokumenter,
                                                    'paid_translation' => @$paid_translation,
                                                    'paid_new_feature' => @$paid_new_feature,
                                                    'paid_basisydelse' => @$paid_basisydelse
                                                ]);
            }
            //  IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
            return Redirect::to('kunder/subscribe?e=1')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
        }
    }
    public function opretimprove(Request $request, $kunde=0)
    {
       
        if ($this->isActive() == true) 
        {
            echo $this->isActive();
        } 
        else 
        {
            // date_default_timezone_set('Europe/Copenhagen');
            $userMetaData = DB::table('users_metadata')
                                ->where('user_id','=',Auth::user()->id)
                                ->first();
            Auth::user()->name = $userMetaData->first_name.' '.$userMetaData->last_name;

            $input = array();
            $input = $request->input();
            $input['kunde'] = $kunde;
            $mainheading = 'Tilbud';
            $has_admin = $this->has_access('is_admin');
            $menu = 'tilbud';
            $fetchCompany = array();
            $fetchCompany = DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id',
                                                'companies.c_name',
                                                'companies.c_cvr',
                                                'companies.c_email',
                                                'companies.c_adress',
                                                'companies.c_zip',
                                                'companies.c_city',
                                                'companies.c_phone',
                                                'companies.member_ship',
                                                'companies.setting_offers',
                                                'companies.setting_payment',
                                                'companies.setting_lokaletypes',
                                                'companies.c_modul_translate',
                                                'companies.setting_lokaletypes_programcode',
                                                'companies.c_modul_new_feature',
                                                'companies.c_modul_basisydelse'));
            // echo "<pre>";
            // print_r($fetchCompany);
            // echo "</pre>";
            // die();
            $paid_translation = [];
            $paid_translation = $this->verifyProductModule($fetchCompany->id, 'prod_translation');
            $paid_new_feature = [];
            $paid_new_feature = $this->verifyProductModule($fetchCompany->id, 'prod_updated_feature');
            $paid_basisydelse = [];
            $paid_basisydelse = $this->verifyProductModule($fetchCompany->id, 'prod_basisydelse');
                        
            $verify_tilbud = 0;
            if($this->has_access('is_admin'))
            {
                $verify_tilbud = 1;
            }
            else
            {
                
                if($fetchCompany->member_ship == "pro")
                {
                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                    // echo "<pre>";
                    // print_r($subs);
                    // echo "</pre>";
                    // die();
                    if(!empty($subs))
                    {
                        $verify_tilbud = 1;
                    }
                }
                else
                {
                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //  CHECKING BY TABLE COUNT
                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                    $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                    $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                    $tilbud_month_count = DB::table('tilbud')->where('company_id', '=', $fetchCompany->id)
                                                                ->where('tilbudRettet', '>', $month_start_datetime)
                                                                ->where('tilbudRettet', '<', $month_end_datetime)
                                                                ->count();
                    $verify_tilbud = 0;
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    if($tilbud_month_count < Config::get('stripe.company_monthly_tilbud_limit'))
                    {
                        
                        $verify_tilbud = 1;
                    }
                    else
                    {
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');
                        // echo "<pre>";
                        // print_r($verify);
                        // echo "</pre>";
                        // die();
                        if(!empty($verify))
                        {
                            $verify_tilbud = 1;
                        }
                        // die($fetchCompany->member_ship);
                    }
                    // die($verify_tilbud.' === '.$tilbud_month_count.' ===== '.$month_start_datetime. ' ====== ' .$month_end_datetime);
                    
                }
            }
            if($verify_tilbud == 1)
            {
                $trans_check = $fetchCompany->c_modul_translate;
                $tilbud = json_decode($fetchCompany->setting_offers);
                // echo "<pre>";
                // print_r($tilbud);
                // echo "</pre>";
                // die();
                $lokaletypes = array();
                $lokaletypes2 = array();
                
                
                if($fetchCompany->member_ship == 'pro')
                {
                    $setting_lokaletypes = (!empty($fetchCompany->setting_lokaletypes)) ? json_decode($fetchCompany->setting_lokaletypes, true) : [];
                    if(count($setting_lokaletypes) > 0)
                    {
                        foreach($setting_lokaletypes as $index=>$setting_lokaletype)
                        {
                            $lokaletypes[$index] = $setting_lokaletype;
                        }
                    }

                    $setting_lokaletypes_programcodes = (!empty($fetchCompany->setting_lokaletypes_programcode)) ? json_decode($fetchCompany->setting_lokaletypes_programcode, true) : [];
                    
                    if(count($setting_lokaletypes_programcodes) > 0)
                    {
                        foreach($setting_lokaletypes_programcodes as $index_programcode=>$setting_lokaletypes_programcode)
                        {
                            if($setting_lokaletypes_programcode != null)
                            {
                                $lokaletypes2[$index_programcode] = $setting_lokaletypes_programcode;
                            }
                        }
                    }
                }
                // echo $fetchCompany->id;
                // echo "<pre>";
                // print_r($lokaletypes2);
                // echo "</pre>";
                // die();
                $kunde  = array();
                $kunder = array();
                if(isset($input['kunde']))
                {
                    if(@$input['kunde'] != '')
                    {
                        $kunde = DB::table('kunder')
                                    ->where('id','=',$input['kunde'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->first();
                        if(count((array)$kunde) <= 0)
                        {
                            // return response('<h1>Unauthorized Access</h1>', 402);
                            abort(403, 'Unauthorized access.');
                        }
                    }
                    
                    $kunder = DB::table('kunder')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('deaktiveret','=',0)
                                    ->where('id', '=', $input['kunde'])
                                    ->get();
                    // echo "<pre>";
                    // // print_r(Auth::user()->all());
                    // print_r($kunde);
                    // echo "</pre>";
                    // die();
                }
                $koder = array(175 => '0xx',            
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777'
                            );
                $i = 0;

                $lokaletyper = DB::table('setting_lokaler')
                                    ->orderby('lokale_navn','ASC')
                                    ->get();

                $skabeloner = DB::table('skabeloner')
                                    ->wherein('company_id',array($fetchCompany->id))
                                    ->where('dato','!=',0)
                                    ->orderby('titel','ASC')
                                    ->get();
                
                $dokumenter = DB::table('dokumenter')
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('dato','!=',0)
                                    ->get();

                return view('tilbud/tilbudopretnewimprove', [
                                                    'mainheading' => $mainheading, 
                                                    'has_admin'    => $has_admin,
                                                    'menu'         => $menu,
                                                    'input'        => $input,
                                                    'fetchCompany' => $fetchCompany,
                                                    'tilbud'       => $tilbud,
                                                    'trans_check'  => $trans_check,
                                                    'kunde'        => $kunde,
                                                    'kunder'       => $kunder,
                                                    'koder'        => $koder,
                                                    'i'            => $i,
                                                    'lokaletypes'  => $lokaletypes,
                                                    'lokaletypes2' => $lokaletypes2,
                                                    'lokaletyper'  => $lokaletyper,
                                                    'skabeloner'   => $skabeloner,
                                                    'dokumenter'   => $dokumenter,
                                                    'paid_translation' => @$paid_translation,
                                                    'paid_new_feature' => @$paid_new_feature,
                                                    'paid_basisydelse' => @$paid_basisydelse
                                                ]);
            }
            //  IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
            return Redirect::to('kunder/subscribe?e=1')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
        }
    }
    public function savedTempTilbud(Request $request)
    {
        try
        {
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.tilbud_number','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));

            $input = array();
            $input = $request->post();
            if(@$input['tilbud_id'] == 0)
            {
                $tilbud_id = DB::table('tilbud_temp')->insertgetid(array(
                    'company_id' => @$fetchCompany->id,
                    'titel' => @$input['txttitel'],
                    'kundeid' => @$input['kunde_select'],
                    'status' => @$input['selStatus'],
                    'ren_hverdag' => @$input['hverdageBase'],
                    'tilbud_number' => $fetchCompany->tilbud_number+1,
                    'tilbudOprettet' => mktime(0,0, 0, @date('m'), @date('d'), @date('Y')),
                    'tilbudRettet' => mktime(0,0, 0, @date('m'), @date('d'), @date('Y')),
                ));
                if($input['skabelon'] == "basis" || $input['skabelon'] == "premium")
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('titel','=',$input['skabelon'])
                                    ->where('company_id','=',0)
                                    ->orderby('id','ASC')
                                    ->first(array('id','indhold','custom_template','type'));
                    
                    $selected_template = $input['skabelon'];
                }
                else 
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('id','=',$input['skabelon'])
                                    ->orderby('id','DESC')
                                    ->first(array('id','indhold','titel','custom_template','type'));

                    $selected_template = $skabelon->titel;
                }
            
                DB::table('skabeloner_temp')->insert(array(
                    'company_id' => $fetchCompany->id,
                    'dato' => 0,
                    'titel' => $tilbud_id,
                    'template' => $selected_template,
                    'custom_template'=>$skabelon->custom_template,
                    'type' => $skabelon->type,
                    'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                    'indhold' => $skabelon->indhold,
                    'assign' => ''
                ));

                return '1__add__'.$tilbud_id;
            }
            else 
            {
                DB::table('tilbud_temp')->where('tilbud_temp.id','=', @$input['tilbud_id'])->update(array(
                    'company_id' => @$fetchCompany->id,
                    'titel' => @$input['txttitel'],
                    'kundeid' => @$input['kunde_select'],
                    'status' => @$input['selStatus'],
                    'ren_hverdag' => @$input['hverdageBase'],
                    'tilbudRettet' => mktime(0,0, 0, @date('m'), @date('d'), @date('Y')),
                ));

                if($input['skabelon'] == "basis" || $input['skabelon'] == "premium")
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('titel','=',$input['skabelon'])
                                    ->where('company_id','=',0)
                                    ->orderby('id','ASC')
                                    ->first(array('id','indhold','custom_template','type'));
                    
                    $selected_template = $input['skabelon'];
                }
                else 
                {
                    $skabelon = DB::table('skabeloner')
                                    ->where('id','=',$input['skabelon'])
                                    ->orderby('id','DESC')
                                    ->first(array('id','indhold','titel','custom_template','type'));

                    $selected_template = $skabelon->titel;
                }
            
                DB::table('skabeloner_temp')
                    ->where('titel', '=', @$input['tilbud_id'])
                    ->update(array(
                        'company_id' => $fetchCompany->id,
                        'dato' => 0,
                        'template' => $selected_template,
                        'custom_template'=>$skabelon->custom_template,
                        'type' => $skabelon->type,
                        'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                        'indhold' => $skabelon->indhold,
                        'assign' => ''
                    ));

                return '1__edit__'.@$input['tilbud_id'];
            }
        }
        catch(\Exception $e)
        {
            $myretval = "0__Exception__savedTempTilbud__11__AJTC__".time();
            Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
            return $myretval;

            // Log::channel('custom')->critical('0__Exception__savedTempTilbud__11__AjaxtilbudController__'.$e->getMessage());
            // return '0__Exception';
        }
        
    }   
    public function opretTilbud(Request $request)
    {
        
        $input = array();
        $input = $request->post();

        $fetchCompany = array();
        $fetchCompany =DB::table('companies')
                            ->join('users_companies','users_companies.company_id','=','companies.id')
                            ->where('users_companies.user_id','=',Auth::user()->id)
                            ->first(array('companies.id',
                                        'companies.c_name',
                                        'companies.c_cvr',
                                        'companies.c_email',
                                        'companies.c_phone',
                                        'companies.member_ship',
                                        'companies.c_city',
                                        'companies.c_zip',
                                        'companies.c_adress',
                                        'companies.tilbud_number',
                                        'companies.setting_lokaletypes_programcode',
                                        'companies.setting_payment',
                                        'companies.c_modul_basisydelse'));
        if($fetchCompany->member_ship == 'pro')
        {
            $input['basisydelse1_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse1_txt']));
            $input['basisydelse2_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse2_txt']));
            $input['basisydelse3_txt'] = str_replace(',', '.',str_replace('.', '',@$input['basisydelse3_txt']));
        }
        else
        {
            $input['basisydelse1_txt'] = 0;
            $input['basisydelse2_txt'] = 0;
            $input['basisydelse3_txt'] = 0;   
        }
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();
        $indexregulering = '';
        if(isset($input['indexreguleringPercentage']) && !empty($input['indexreguleringPercentage']))
        {
            $indexreguleringPercentage = $input['indexreguleringPercentage'];
            $indexreguleringTotal = $input['indexreguleringTotal'];
            $indexreguleringYear = $input['indexreguleringYear'];
            
            foreach($input['indexreguleringPercentage'] as $i_index=>$indexreguleringPercentage2)
            {
                if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
                {
                    if($i_index != 0)
                    {
                        $indexregulering.= ',';
                    }
                    
                    $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                
                    if(isset($indexreguleringPercentage[$i_index]))
                    {
                        $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
                    }

                    if(isset($indexreguleringTotal[$i_index]))
                    {
                        $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
                    }  
                }              
            }

        }
        else 
        {
            $indexregulering = '';
        }
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();
        // echo "<pre>";
        // print_r($indexregulering);
        // echo "</pre>";
        // die();

        if(!isset($input['need_lokalekode_val']))
        {
            $need_lokalekode_val = 0;
        }
        else 
        {
            $need_lokalekode_val = 1;
        }

        if(isset($input['lokalebetegnelse']))
        {
            foreach($input['lokalebetegnelse'] as $k=>$post_lokalebetegnelse)
            {
                $input['lokalebetegnelse'][$k] = str_replace("'","`",$post_lokalebetegnelse);
            }
        }
        if(isset($input['lokalebetegnelse_trans']))
        {
            foreach($input['lokalebetegnelse_trans'] as $k=>$post_lokalebetegnelse_trans)
            {
                $input['lokalebetegnelse_trans'][$k] = str_replace("'","`",$post_lokalebetegnelse_trans);
            }
        }
        if(isset($input['bemaerkning']))
        {
            foreach($input['bemaerkning'] as $k=>$post_bemaerkning)
            {
                $input['bemaerkning'][$k] = str_replace("'","`",$post_bemaerkning);
            }
        }
        if(isset($input['bemaerkning_trans']))
        {
            foreach($input['bemaerkning_trans'] as $k=>$post_bemaerkning_trans)
            {
                $input['bemaerkning_trans'][$k] = str_replace("'","`",$post_bemaerkning_trans);
            }
        }

        
        if($this->has_access('is_admin'))
        {
            if($fetchCompany->member_ship == 'pro')
            {
                $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                $defaultLokaleProgramCode= (isset($input['txtProgramCode']))?$input['txtProgramCode']:'';
            }
            DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                array(
                    'tilbud_number' => $fetchCompany->tilbud_number+1));
            /*
            * 1. Opret eller sæt kontakt ID
            * 2. Fjern ikke brugbare felter (fra kontakt)
            * 3. Tilføj til database ;)
            */

            if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
            {
                $selected_template=$input["skabelon"];
            }
            else
            {
                $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                $selected_template=$skabelon->titel;
            }
            
            if($input["kundeNewOrOld"] == "kundeOld")
            {
                if(isset($input["kunde"]))
                    $kunde = $input["kunde"];
                else 
                    $kunde = 0;
                
            }
            else
            {
                
                

                $verify_kunder = 0;

                if($this->has_access('is_admin'))
                {
                    $verify_kunder = 1;
                }
                else
                {
                    //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                    if($fetchCompany->member_ship == "pro")
                    {
                        $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                        
                        if(!empty($subs))
                            $verify_kunder = 1;
                    }
                    else
                    {
                        //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                        //  CHECKING BY TABLE COUNT
                        //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                        $kunder_count = DB::table('kunder')
                                            ->where('company_id', '=', $fetchCompany->id)
                                            ->count();
                        
                        if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            
                            //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                            $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                            // echo $verify;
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
                    $kunde = DB::table('kunder')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'navn' => $input["firma"],
                        'cvr' => $input["cvr"],
                        'adresse' => $input["adresse"],
                        'postnummer' => $input["postnummer"],
                        'by' => $input["by"],
                        'telefon' => $input["telefon"],
                        'email' => $input["email"],
                        'opretet_tid' => time(),
                        'seneste_aktivitet' => time(),
                        'deaktiveret' => 0,
                        'mobiltelefon' => '',
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                    ));

                    //Se om der skal oprettes kontakt person
                    //kontaktperson
                    if(strlen($input["kontaktperson"]) >= 1)
                    {
                        DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                    }
                    if($kunde)
                    {
                        if(isset($verify->usubs_kunde_create) && count((array)$verify->usubs_kunde_create) > 0)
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
                        }
                    }
                    
                }
                else
                {
                    return Redirect::to('kunder/subscribe?e=2')
                            ->with( 'company', $fetchCompany )
                            ->with( 'user_email', Auth::user()->email )
                            ->with( 'warning', 'You do not have any Subscription or Quota' );
                }
            }

            
            
            $titel =  $input["titel"];
            $status =  $input["status"];

            $datoExplode = explode("-",$input["dato"]);
            if($fetchCompany->member_ship == 'pro')
            {
                $input['defaultLokaleProcent'] = $defaultLokaleVal;
                $input['defaultLokaleProgramCode'] = $defaultLokaleProgramCode;
            }
            unset($input['_token']);
            if(!empty($input['block']) && $input['block'] == 1)
            {
                $hovedrengoring_type = @$input['block'];
                $extraAntalKvadratmeter1 = @$input['extraAntalKvadratmeter'];
                $extraKvadratmeterPris1 = @$input['extraKvadratmeterPris'];
                $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring1'];
                $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring1'];
            }
            else 
            {
                $hovedrengoring_type = @$input['block'];
                $extraAntalKvadratmeter1 = @$input['extraTidsforbrug'];
                $extraKvadratmeterPris1 = @$input['extraTimepris'];
                $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring2'];
                $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring2'];
            }
            $offerId = DB::table('tilbud')->insertGetId(array(
                'company_id' => $fetchCompany->id,
                'kundeid' => $kunde,
                'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                'tilbudRettet' => time(),
                'titel' => $titel,
                'status' => $status,
                'tilbud_number' => $fetchCompany->tilbud_number+1,
                'tilbudsData' => json_encode($input),
                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:'',
                'kundeNewOrOld' => @$input["kundeNewOrOld"],
                'ren_hverdag' => @$input["ren_hverdag"],
                'dato' => @$input["dato"],
                'opretcommentNote' => @$input["opretcommentNote"],
                'timeloen' => @$input["timeloen"],
                'materiale' => @$input["materiale"],
                'loentillaeg' => @$input["loentillaeg"],
                'medarbjeder' => @$input["medarbjeder"], 
                'aften' => @$input["aften"],
                'nat' => @$input["nat"],
                'weekend' => @$input["weekend"],
                'lokaletypeValue' => @$input["lokaletypeValue"],
                'extraAntalKvadratmeter' => @$input["extraAntalKvadratmeter"],
                'extraKvadratmeterPris' => @$input["extraKvadratmeterPris"],
                'extraTidsforbrug' => @$input["extraTidsforbrug"],
                'extraTimepris' => @$input["extraTimepris"],
                'extraHoved' => @$input["extraHoved"],
                'extraHovedNote' => @$input["extraHovedNote"],
                'extraKoersel' => @$input["extraKoersel"],
                'extraKoerselNote' => @$input["extraKoerselNote"],
                'extraRent' => @$input["extraRent"],
                'extraRentNote' => @$input["extraRentNote"],
                'extraOevrige' => @$input["extraOevrige"],
                'extraOevrigeNote' => @$input["extraOevrigeNote"],
                'extraPeriod' => @$input["extraPeriod"],
                'extraPeriodNote' => @$input["extraPeriodNote"],
                'extraTime' => @$input["extraTime"],
                'extraTimeNote' => @$input["extraTimeNote"],
                'extraWalking' => @$input["extraWalking"],
                'extraWalkingNote' => @$input["extraWalkingNote"],
                'calculatedtimeHour' => @$input["calculatedtimeHour"],
                'calculatedtimeMin' => @$input["calculatedtimeMin"],
                'timeBonusAften' => @$input["timeBonusAften"],
                'timeBonusNat' => @$input["timeBonusNat"],
                'timeBonusWeekend' => @$input["timeBonusWeekend"],
                'calculatedprice' => @$input["calculatedprice"],
                'skabelon' => @$input["skabelon"],
                'dokumenterSorted' => @$input["dokumenterSorted"],
                'dokumenterSorted_cus' => @$input["dokumenterSorted_cus"],
                'old_template_selected' => @$input["old_template_selected"],
                'new_template_selected' => @$input["new_template_selected"],
                'dokumenterSorted_cus_smp_new' => @$input["dokumenterSorted_cus_smp_new"],
                'priceNormal' => @$input["priceNormal"],
                'priceVindueIndvendige' => @$input["priceVindueIndvendige"],
                'priceVindueUdvendige' => @$input["priceVindueUdvendige"],
                'priceVindueInterne' => @$input["priceVindueInterne"],
                'priceVindueAfrensning' => @$input["priceVindueAfrensning"],
                'priceVindueAndet' => @$input["priceVindueAndet"],
                'priceGulv' => @$input["priceGulv"],
                'submit' => @$input["submit"],
                'extraVindueFortjeneste' => @$input["extraVindueFortjeneste"],
                'extraVindueIndvendige' => @$input["extraVindueIndvendige"],
                'extraVindueIndvendigecalculatedprice' => @$input["extraVindueIndvendigecalculatedprice"],
                'extraVindueUdvendige' => @$input["extraVindueUdvendige"],
                'extraVindueUdvendigecalculatedprice' => @$input["extraVindueUdvendigecalculatedprice"],
                'extraVindueInterne' => @$input["extraVindueInterne"],
                'extraVindueInternecalculatedprice' => @$input["extraVindueInternecalculatedprice"],
                'extraVindueAfrensning' => @$input["extraVindueAfrensning"],
                'extraVindueAfrensningcalculatedprice' => @$input["extraVindueAfrensningcalculatedprice"],
                'extraVindueAndet' => @$input["extraVindueAndet"],
                'extraVindueAndetcalculatedprice' => @$input["extraVindueAndetcalculatedprice"],
                'extraGulvPolish' => @$input["extraGulvPolish"],
                'extraGulvOliering' => @$input["extraGulvOliering"],
                'extraGulvOpskuring' => @$input["extraGulvOpskuring"],
                'extraGulvPolering' => @$input["extraGulvPolering"],
                'extraGulvAfrensning' => @$input["extraGulvAfrensning"],
                'extraGulvFortjeneste' => @$input["extraGulvFortjeneste"],
                'calculatedpriceGulv' => @$input["calculatedpriceGulv"],
                'txtLokalerId' => json_encode(@$input["txtLokalerId"]),
                'txtLokalerValue' => json_encode(@$input["txtLokalerValue"]),
                'defaultLokaleProcent' => json_encode(@$input["txtLokalerValue"]),
                'txtLokalerId2' => json_encode(@$input["txtLokalerId2"]),
                'txtProgramCode' => json_encode(@$input["txtProgramCode"]),
                'defaultLokaleProgramCode' => json_encode(@$input["txtProgramCode"]),
                'need_lokalekode_val' => @$need_lokalekode_val,
                'indexregulering' => @$indexregulering,
                'extraHelligdagstillaegNote' => @$input["extraHelligdagstillaegNote"],
                'extraHelligdagstillaeg' => @$input["extraHelligdagstillaeg"],
                'helligdagstillaeg' => @$input["helligdagstillaeg"],
                'hovedrengoring_type' => @$hovedrengoring_type,
                'extraAntalKvadratmeter1' => @$extraAntalKvadratmeter1,
                'extraKvadratmeterPris1' => @$extraKvadratmeterPris1,
                'extraFortjenesteHovedrengoring1' => @$extraFortjenesteHovedrengoring1,
                'extraCalculatedHovedrengoring1' => @$extraCalculatedHovedrengoring1
            ));
            
            if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
            {
                $skabelon = DB::table('skabeloner')
                                ->where('titel','=',$input["skabelon"])
                                ->where('company_id','=',0)
                                ->orderby('id','ASC')
                                ->first(array('id','indhold','custom_template','type'));

            }
            else 
            {
                $skabelon = DB::table('skabeloner')
                                ->where('id','=',$input["skabelon"])
                                ->orderby('id','DESC')
                                ->first(array('id','indhold','titel','custom_template','type'));
            }
            
            DB::table('skabeloner')->insert(array(
                'company_id' => $fetchCompany->id,
                'dato' => 0,
                'titel' => $offerId,
                'template' => $selected_template,
                'custom_template'=>$skabelon->custom_template,
                'type' => $skabelon->type,
                'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                'indhold' => $skabelon->indhold,
                'assign' => ''
            ));


            $tilbudId = $input['tilbudId'];
            $kundeNewOrOld = $input['kundeNewOrOld'];
            if($kundeNewOrOld == 'kundeNew')
            {
                $tilbud_for_delete = DB::table('tilbud_temp')->where('id','=', $tilbudId)->first();
                $tilbud_kunde_id = $tilbud_for_delete->kundeid;
                DB::table('kunder_temp')->where('id','=',$tilbud_kunde_id)->delete();
                DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',$tilbud_kunde_id)->delete();
            }
            
            DB::table('tilbud_temp')->where('id','=',$tilbudId)->delete();
            // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
            DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
            DB::table('tilbud_details')
                ->where('tilbud_temp_id','=',$tilbudId)
                ->update(array(
                                'tilbud_temp_id' => 0,
                                'tilbud_id' => $offerId
                                ));
            
            return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');
        }
        else
        {
            //  IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
            if($fetchCompany->member_ship == "pro")
            {
                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                
                if(!empty($subs))
                {
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                        $defaultLokaleProgramCode= (isset($input['txtProgramCode']))?$input['txtProgramCode']:'';
                    }
                    DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                        array(
                            'tilbud_number' => $fetchCompany->tilbud_number+1));
                    /*
                    * 1. Opret eller sæt kontakt ID
                    * 2. Fjern ikke brugbare felter (fra kontakt)
                    * 3. Tilføj til database ;)
                    */

                    if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                    {
                        $selected_template=$input["skabelon"];
                    }
                    else
                    {
                        $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                        $selected_template=$skabelon->titel;
                    }
                    if($input["kundeNewOrOld"] == "kundeOld")
                    {
                        if(isset($input["kunde"]))
                            $kunde = $input["kunde"];
                        else 
                            $kunde = 0;
                        
                    }
                    else
                    {
                        $verify_kunder = 0;

                        if($this->has_access('is_admin'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //  CHECKING BY TABLE COUNT
                                //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                    // echo $verify;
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

                            $kunde = DB::table('kunder')->insertGetId(array(
                                'company_id' => $fetchCompany->id,
                                'navn' => $input["firma"],
                                'cvr' => $input["cvr"],
                                'adresse' => $input["adresse"],
                                'postnummer' => $input["postnummer"],
                                'by' => $input["by"],
                                'telefon' => $input["telefon"],
                                'email' => $input["email"],
                                'opretet_tid' => time(),
                                'seneste_aktivitet' => time(),
                                'deaktiveret' => 0,
                                'mobiltelefon' => '',
                                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                            ));

                            //Se om der skal oprettes kontakt person
                            //kontaktperson
                            if(strlen($input["kontaktperson"]) >= 1)
                            {
                                DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                            }
                            if($kunde)
                            {
                                if(isset($verify->usubs_kunde_create) && count((array)$verify->usubs_kunde_create) > 0)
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
                                }
                            }
                        }
                        else
                        {
                            return Redirect::to('kunder/subscribe?e=2')
                                    ->with( 'company', $fetchCompany )
                                    ->with( 'user_email', Auth::user()->email )
                                    ->with( 'warning', 'You do not have any Subscription or Quota' );
                        }
                    }

                    
                    
                    $titel =  $input["titel"];
                    $status =  $input["status"];

                    $datoExplode = explode("-",$input["dato"]);
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $input['defaultLokaleProcent'] = $defaultLokaleVal;
                        $input['defaultLokaleProgramCode'] = $defaultLokaleProgramCode;
                    }
                    unset($input['_token']);
                    if(!empty($input['block']) && $input['block'] == 1)
                    {
                        $hovedrengoring_type = @$input['block'];
                        $extraAntalKvadratmeter1 = @$input['extraAntalKvadratmeter'];
                        $extraKvadratmeterPris1 = @$input['extraKvadratmeterPris'];
                        $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring1'];
                        $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring1'];
                    }
                    else 
                    {
                        $hovedrengoring_type = @$input['block'];
                        $extraAntalKvadratmeter1 = @$input['extraTidsforbrug'];
                        $extraKvadratmeterPris1 = @$input['extraTimepris'];
                        $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring2'];
                        $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring2'];
                    }
                    $offerId = DB::table('tilbud')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'kundeid' => $kunde,
                        'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                        'tilbudRettet' => time(),
                        'titel' => $titel,
                        'status' => $status,
                        'tilbud_number' => $fetchCompany->tilbud_number+1,
                        'tilbudsData' => json_encode($input),
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:'',
                        'kundeNewOrOld' => @$input["kundeNewOrOld"],
                        'ren_hverdag' => @$input["ren_hverdag"],
                        'dato' => @$input["dato"],
                        'opretcommentNote' => @$input["opretcommentNote"],
                        'timeloen' => @$input["timeloen"],
                        'materiale' => @$input["materiale"],
                        'loentillaeg' => @$input["loentillaeg"],
                        'medarbjeder' => @$input["medarbjeder"], 
                        'aften' => @$input["aften"],
                        'nat' => @$input["nat"],
                        'weekend' => @$input["weekend"],
                        'lokaletypeValue' => @$input["lokaletypeValue"],
                        'extraAntalKvadratmeter' => @$input["extraAntalKvadratmeter"],
                        'extraKvadratmeterPris' => @$input["extraKvadratmeterPris"],
                        'extraTidsforbrug' => @$input["extraTidsforbrug"],
                        'extraTimepris' => @$input["extraTimepris"],
                        'extraHoved' => @$input["extraHoved"],
                        'extraHovedNote' => @$input["extraHovedNote"],
                        'extraKoersel' => @$input["extraKoersel"],
                        'extraKoerselNote' => @$input["extraKoerselNote"],
                        'extraRent' => @$input["extraRent"],
                        'extraRentNote' => @$input["extraRentNote"],
                        'extraOevrige' => @$input["extraOevrige"],
                        'extraOevrigeNote' => @$input["extraOevrigeNote"],
                        'extraPeriod' => @$input["extraPeriod"],
                        'extraPeriodNote' => @$input["extraPeriodNote"],
                        'extraTime' => @$input["extraTime"],
                        'extraTimeNote' => @$input["extraTimeNote"],
                        'extraWalking' => @$input["extraWalking"],
                        'extraWalkingNote' => @$input["extraWalkingNote"],
                        'calculatedtimeHour' => @$input["calculatedtimeHour"],
                        'calculatedtimeMin' => @$input["calculatedtimeMin"],
                        'timeBonusAften' => @$input["timeBonusAften"],
                        'timeBonusNat' => @$input["timeBonusNat"],
                        'timeBonusWeekend' => @$input["timeBonusWeekend"],
                        'calculatedprice' => @$input["calculatedprice"],
                        'skabelon' => @$input["skabelon"],
                        'dokumenterSorted' => @$input["dokumenterSorted"],
                        'dokumenterSorted_cus' => @$input["dokumenterSorted_cus"],
                        'old_template_selected' => @$input["old_template_selected"],
                        'new_template_selected' => @$input["new_template_selected"],
                        'dokumenterSorted_cus_smp_new' => @$input["dokumenterSorted_cus_smp_new"],
                        'priceNormal' => @$input["priceNormal"],
                        'priceVindueIndvendige' => @$input["priceVindueIndvendige"],
                        'priceVindueUdvendige' => @$input["priceVindueUdvendige"],
                        'priceVindueInterne' => @$input["priceVindueInterne"],
                        'priceVindueAfrensning' => @$input["priceVindueAfrensning"],
                        'priceVindueAndet' => @$input["priceVindueAndet"],
                        'priceGulv' => @$input["priceGulv"],
                        'submit' => @$input["submit"],
                        'extraVindueFortjeneste' => @$input["extraVindueFortjeneste"],
                        'extraVindueIndvendige' => @$input["extraVindueIndvendige"],
                        'extraVindueIndvendigecalculatedprice' => @$input["extraVindueIndvendigecalculatedprice"],
                        'extraVindueUdvendige' => @$input["extraVindueUdvendige"],
                        'extraVindueUdvendigecalculatedprice' => @$input["extraVindueUdvendigecalculatedprice"],
                        'extraVindueInterne' => @$input["extraVindueInterne"],
                        'extraVindueInternecalculatedprice' => @$input["extraVindueInternecalculatedprice"],
                        'extraVindueAfrensning' => @$input["extraVindueAfrensning"],
                        'extraVindueAfrensningcalculatedprice' => @$input["extraVindueAfrensningcalculatedprice"],
                        'extraVindueAndet' => @$input["extraVindueAndet"],
                        'extraVindueAndetcalculatedprice' => @$input["extraVindueAndetcalculatedprice"],
                        'extraGulvPolish' => @$input["extraGulvPolish"],
                        'extraGulvOliering' => @$input["extraGulvOliering"],
                        'extraGulvOpskuring' => @$input["extraGulvOpskuring"],
                        'extraGulvPolering' => @$input["extraGulvPolering"],
                        'extraGulvAfrensning' => @$input["extraGulvAfrensning"],
                        'extraGulvFortjeneste' => @$input["extraGulvFortjeneste"],
                        'calculatedpriceGulv' => @$input["calculatedpriceGulv"],
                        'txtLokalerId' => json_encode(@$input["txtLokalerId"]),
                        'txtLokalerValue' => json_encode(@$input["txtLokalerValue"]),
                        'defaultLokaleProcent' => json_encode(@$input["txtLokalerValue"]),
                        'txtLokalerId2' => json_encode(@$input["txtLokalerId2"]),
                        'txtProgramCode' => json_encode(@$input["txtProgramCode"]),
                        'defaultLokaleProgramCode' => json_encode(@$input["txtProgramCode"]),
                        'need_lokalekode_val' => @$need_lokalekode_val,
                        'indexregulering' => @$indexregulering,
                        'extraHelligdagstillaegNote' => @$input["extraHelligdagstillaegNote"],
                        'extraHelligdagstillaeg' => @$input["extraHelligdagstillaeg"],
                        'helligdagstillaeg' => @$input["helligdagstillaeg"],
                        'hovedrengoring_type' => @$hovedrengoring_type,
                        'extraAntalKvadratmeter1' => @$extraAntalKvadratmeter1,
                        'extraKvadratmeterPris1' => @$extraKvadratmeterPris1,
                        'extraFortjenesteHovedrengoring1' => @$extraFortjenesteHovedrengoring1,
                        'extraCalculatedHovedrengoring1' => @$extraCalculatedHovedrengoring1
                    ));
                    
                    if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('titel','=',$input["skabelon"])
                                        ->where('company_id','=',0)
                                        ->orderby('id','ASC')
                                        ->first(array('id','indhold','custom_template','type'));

                    }
                    else 
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('id','=',$input["skabelon"])
                                        ->orderby('id','DESC')
                                        ->first(array('id','indhold','titel','custom_template','type'));
                    }
                    
                    DB::table('skabeloner')->insert(array(
                        'company_id' => $fetchCompany->id,
                        'dato' => 0,
                        'titel' => $offerId,
                        'template' => $selected_template,
                        'custom_template'=>$skabelon->custom_template,
                        'type' => $skabelon->type,
                        'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                        'indhold' => $skabelon->indhold,
                        'assign' => ''
                    ));
                    if($offerId)
                    {
                        $tilbudId = $input['tilbudId'];
                        $kundeNewOrOld = $input['kundeNewOrOld'];
                        if($kundeNewOrOld == 'kundeNew')
                        {
                            $tilbud_for_delete = DB::table('tilbud_temp')->where('id','=', $tilbudId)->first();
                            $tilbud_kunde_id = $tilbud_for_delete->kundeid;
                            DB::table('kunder_temp')->where('id','=',$tilbud_kunde_id)->delete();
                            DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',$tilbud_kunde_id)->delete();
                        }
                        
                        DB::table('tilbud_temp')->where('id','=',$tilbudId)->delete();
                        // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
                        DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
                        DB::table('tilbud_details')
                            ->where('tilbud_temp_id','=',$tilbudId)
                            ->update(array(
                                            'tilbud_temp_id' => 0,
                                            'tilbud_id' => $offerId
                                            ));

                        return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');
                    }
                }
            }
            else
            {
                // die('333333333333333333333333333333');
                //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                //  CHECKING BY TABLE COUNT
                //  IF COMPANY CREATE ANY TILBUD AS PER REQUIREMENTS
                $month_start_datetime = strtotime(date('d-M-Y 00:00:00',strtotime('first day of this month')));
                $month_end_datetime = strtotime(date('d-M-Y 23:59:59',strtotime('last day of this month')));
                $tilbud_count = DB::table('tilbud')
                                    ->where('company_id', '=', $fetchCompany->id)
                                    ->where('tilbudRettet', '>', $month_start_datetime)
                                    ->where('tilbudRettet', '<', $month_end_datetime)
                                    ->count();

                if($tilbud_count < Config::get('stripe.company_monthly_tilbud_limit'))
                {
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                        $defaultLokaleProgramCode = (isset($input['txtProgramCode']))?$input['txtProgramCode']:'';
                    }
                    DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                        array(
                            'tilbud_number' => $fetchCompany->tilbud_number+1));
                    /*
                    * 1. Opret eller sæt kontakt ID
                    * 2. Fjern ikke brugbare felter (fra kontakt)
                    * 3. Tilføj til database ;)
                    */

                    if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                    {
                        $selected_template=$input["skabelon"];
                    }
                    else
                    {
                        $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                        $selected_template=$skabelon->titel;
                    }
                    if($input["kundeNewOrOld"] == "kundeOld")
                    {
                        if(isset($input["kunde"]))
                            $kunde = $input["kunde"];
                        else 
                            $kunde = 0;
                        
                    }
                    else
                    {
                        
                        $verify_kunder = 0;

                        if($this->has_access('is_admin'))
                        {
                            $verify_kunder = 1;
                        }
                        else
                        {
                            //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                            if($fetchCompany->member_ship == "pro")
                            {
                                $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                
                                if(!empty($subs))
                                    $verify_kunder = 1;
                            }
                            else
                            {
                                //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                //  CHECKING BY TABLE COUNT
                                //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                $kunder_count = DB::table('kunder')
                                                    ->where('company_id', '=', $fetchCompany->id)
                                                    ->count();
                                
                                if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                {
                                    $verify_kunder = 1;
                                }
                                else
                                {
                                    
                                    //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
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

                            $kunde = DB::table('kunder')->insertGetId(array(
                                'company_id' => $fetchCompany->id,
                                'navn' => $input["firma"],
                                'cvr' => $input["cvr"],
                                'adresse' => $input["adresse"],
                                'postnummer' => $input["postnummer"],
                                'by' => $input["by"],
                                'telefon' => $input["telefon"],
                                'email' => $input["email"],
                                'opretet_tid' => time(),
                                'seneste_aktivitet' => time(),
                                'deaktiveret' => 0,
                                'mobiltelefon' => '',
                                'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                            ));

                            //Se om der skal oprettes kontakt person
                            //kontaktperson
                            if(strlen($input["kontaktperson"]) >= 1)
                            {
                                DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                            }
                            if($kunde)
                            {   
                                // echo "<pre>";
                                // print_r($verify);
                                // echo "</pre>";
                                // die();
                                if(isset($verify->usubs_kunde_create) && count((array)$verify->usubs_kunde_create) > 0)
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
                                }
                            }
                        }
                        else
                        {
                            return Redirect::to('kunder/subscribe?e=2')
                                    ->with( 'company', $fetchCompany )
                                    ->with( 'user_email', Auth::user()->email )
                                    ->with( 'warning', 'You do not have any Subscription or Quota' );
                        }
                    }

                    
                    
                    $titel =  $input["titel"];
                    $status =  $input["status"];

                    $datoExplode = explode("-",$input["dato"]);
                    if($fetchCompany->member_ship == 'pro')
                    {
                        $input['defaultLokaleProcent'] = $defaultLokaleVal;
                        $input['defaultLokaleProgramCode'] = $defaultLokaleProgramCode;
                    }
                    unset($input['_token']);
                    if(!empty($input['block']) && $input['block'] == 1)
                    {
                        $hovedrengoring_type = @$input['block'];
                        $extraAntalKvadratmeter1 = @$input['extraAntalKvadratmeter'];
                        $extraKvadratmeterPris1 = @$input['extraKvadratmeterPris'];
                        $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring1'];
                        $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring1'];
                    }
                    else 
                    {
                        $hovedrengoring_type = @$input['block'];
                        $extraAntalKvadratmeter1 = @$input['extraTidsforbrug'];
                        $extraKvadratmeterPris1 = @$input['extraTimepris'];
                        $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring2'];
                        $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring2'];
                    }
                    $offerId = DB::table('tilbud')->insertGetId(array(
                        'company_id' => $fetchCompany->id,
                        'kundeid' => $kunde,
                        'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                        'tilbudRettet' => time(),
                        'titel' => $titel,
                        'status' => $status,
                        'tilbud_number' => $fetchCompany->tilbud_number+1,
                        'tilbudsData' => json_encode($input),
                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:'',
                        'kundeNewOrOld' => @$input["kundeNewOrOld"],
                        'ren_hverdag' => @$input["ren_hverdag"],
                        'dato' => @$input["dato"],
                        'opretcommentNote' => @$input["opretcommentNote"],
                        'timeloen' => @$input["timeloen"],
                        'materiale' => @$input["materiale"],
                        'loentillaeg' => @$input["loentillaeg"],
                        'medarbjeder' => @$input["medarbjeder"], 
                        'aften' => @$input["aften"],
                        'nat' => @$input["nat"],
                        'weekend' => @$input["weekend"],
                        'lokaletypeValue' => @$input["lokaletypeValue"],
                        'extraAntalKvadratmeter' => @$input["extraAntalKvadratmeter"],
                        'extraKvadratmeterPris' => @$input["extraKvadratmeterPris"],
                        'extraTidsforbrug' => @$input["extraTidsforbrug"],
                        'extraTimepris' => @$input["extraTimepris"],
                        'extraHoved' => @$input["extraHoved"],
                        'extraHovedNote' => @$input["extraHovedNote"],
                        'extraKoersel' => @$input["extraKoersel"],
                        'extraKoerselNote' => @$input["extraKoerselNote"],
                        'extraRent' => @$input["extraRent"],
                        'extraRentNote' => @$input["extraRentNote"],
                        'extraOevrige' => @$input["extraOevrige"],
                        'extraOevrigeNote' => @$input["extraOevrigeNote"],
                        'extraPeriod' => @$input["extraPeriod"],
                        'extraPeriodNote' => @$input["extraPeriodNote"],
                        'extraTime' => @$input["extraTime"],
                        'extraTimeNote' => @$input["extraTimeNote"],
                        'extraWalking' => @$input["extraWalking"],
                        'extraWalkingNote' => @$input["extraWalkingNote"],
                        'calculatedtimeHour' => @$input["calculatedtimeHour"],
                        'calculatedtimeMin' => @$input["calculatedtimeMin"],
                        'timeBonusAften' => @$input["timeBonusAften"],
                        'timeBonusNat' => @$input["timeBonusNat"],
                        'timeBonusWeekend' => @$input["timeBonusWeekend"],
                        'calculatedprice' => @$input["calculatedprice"],
                        'skabelon' => @$input["skabelon"],
                        'dokumenterSorted' => @$input["dokumenterSorted"],
                        'dokumenterSorted_cus' => @$input["dokumenterSorted_cus"],
                        'old_template_selected' => @$input["old_template_selected"],
                        'new_template_selected' => @$input["new_template_selected"],
                        'dokumenterSorted_cus_smp_new' => @$input["dokumenterSorted_cus_smp_new"],
                        'priceNormal' => @$input["priceNormal"],
                        'priceVindueIndvendige' => @$input["priceVindueIndvendige"],
                        'priceVindueUdvendige' => @$input["priceVindueUdvendige"],
                        'priceVindueInterne' => @$input["priceVindueInterne"],
                        'priceVindueAfrensning' => @$input["priceVindueAfrensning"],
                        'priceVindueAndet' => @$input["priceVindueAndet"],
                        'priceGulv' => @$input["priceGulv"],
                        'submit' => @$input["submit"],
                        'extraVindueFortjeneste' => @$input["extraVindueFortjeneste"],
                        'extraVindueIndvendige' => @$input["extraVindueIndvendige"],
                        'extraVindueIndvendigecalculatedprice' => @$input["extraVindueIndvendigecalculatedprice"],
                        'extraVindueUdvendige' => @$input["extraVindueUdvendige"],
                        'extraVindueUdvendigecalculatedprice' => @$input["extraVindueUdvendigecalculatedprice"],
                        'extraVindueInterne' => @$input["extraVindueInterne"],
                        'extraVindueInternecalculatedprice' => @$input["extraVindueInternecalculatedprice"],
                        'extraVindueAfrensning' => @$input["extraVindueAfrensning"],
                        'extraVindueAfrensningcalculatedprice' => @$input["extraVindueAfrensningcalculatedprice"],
                        'extraVindueAndet' => @$input["extraVindueAndet"],
                        'extraVindueAndetcalculatedprice' => @$input["extraVindueAndetcalculatedprice"],
                        'extraGulvPolish' => @$input["extraGulvPolish"],
                        'extraGulvOliering' => @$input["extraGulvOliering"],
                        'extraGulvOpskuring' => @$input["extraGulvOpskuring"],
                        'extraGulvPolering' => @$input["extraGulvPolering"],
                        'extraGulvAfrensning' => @$input["extraGulvAfrensning"],
                        'extraGulvFortjeneste' => @$input["extraGulvFortjeneste"],
                        'calculatedpriceGulv' => @$input["calculatedpriceGulv"],
                        'txtLokalerId' => json_encode(@$input["txtLokalerId"]),
                        'txtLokalerValue' => json_encode(@$input["txtLokalerValue"]),
                        'defaultLokaleProcent' => json_encode(@$input["txtLokalerValue"]),
                        'txtLokalerId2' => json_encode(@$input["txtLokalerId2"]),
                        'txtProgramCode' => json_encode(@$input["txtProgramCode"]),
                        'defaultLokaleProgramCode' => json_encode(@$input["txtProgramCode"]),
                        'need_lokalekode_val' => @$need_lokalekode_val,
                        'indexregulering' => @$indexregulering,
                        'extraHelligdagstillaegNote' => @$input["extraHelligdagstillaegNote"],
                        'extraHelligdagstillaeg' => @$input["extraHelligdagstillaeg"],
                        'helligdagstillaeg' => @$input["helligdagstillaeg"],
                        'hovedrengoring_type' => @$hovedrengoring_type,
                        'extraAntalKvadratmeter1' => @$extraAntalKvadratmeter1,
                        'extraKvadratmeterPris1' => @$extraKvadratmeterPris1,
                        'extraFortjenesteHovedrengoring1' => @$extraFortjenesteHovedrengoring1,
                        'extraCalculatedHovedrengoring1' => @$extraCalculatedHovedrengoring1
                    ));
                    
                    if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('titel','=',$input["skabelon"])
                                        ->where('company_id','=',0)
                                        ->orderby('id','ASC')
                                        ->first(array('id','indhold','custom_template','type'));

                    }
                    else 
                    {
                        $skabelon = DB::table('skabeloner')
                                        ->where('id','=',$input["skabelon"])
                                        ->orderby('id','DESC')
                                        ->first(array('id','indhold','titel','custom_template','type'));
                    }
                    
                    DB::table('skabeloner')->insert(array(
                        'company_id' => $fetchCompany->id,
                        'dato' => 0,
                        'titel' => $offerId,
                        'template' => $selected_template,
                        'custom_template'=>$skabelon->custom_template,
                        'type' => $skabelon->type,
                        'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                        'indhold' => $skabelon->indhold,
                        'assign' => ''
                    ));

                    if($offerId)
                    {
                        $tilbudId = $input['tilbudId'];
                        $kundeNewOrOld = $input['kundeNewOrOld'];
                        if($kundeNewOrOld == 'kundeNew')
                        {
                            $tilbud_for_delete = DB::table('tilbud_temp')->where('id','=', $tilbudId)->first();
                            $tilbud_kunde_id = $tilbud_for_delete->kundeid;
                            DB::table('kunder_temp')->where('id','=',$tilbud_kunde_id)->delete();
                            DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',$tilbud_kunde_id)->delete();
                        }
                        
                        DB::table('tilbud_temp')->where('id','=',$tilbudId)->delete();
                        // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
                        DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
                        DB::table('tilbud_details')
                            ->where('tilbud_temp_id','=',$tilbudId)
                            ->update(array(
                                            'tilbud_temp_id' => 0,
                                            'tilbud_id' => $offerId
                                            ));

                        return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');
                    }
                }
                else
                {
                    //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                    $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');   
                    
                    //  IF PAYMENT EXIST
                    if(!empty($verify))
                    {
                        // $verify = current($verify);
                        if($fetchCompany->member_ship == 'pro')
                        {
                            $defaultLokaleVal = (isset($input['txtLokalerValue']))?$input['txtLokalerValue']:'';
                            $defaultLokaleProgramCode= (isset($input['txtProgramCode']))?$input['txtProgramCode']:'';

                        }
                        DB::table('companies')->where('id','=',$fetchCompany->id)->update(
                            array(
                                'tilbud_number' => $fetchCompany->tilbud_number+1));
                        /*
                        * 1. Opret eller sæt kontakt ID
                        * 2. Fjern ikke brugbare felter (fra kontakt)
                        * 3. Tilføj til database ;)
                        */

                        if($input["skabelon"] == "premium" || $input["skabelon"] == "basis")
                        {
                            $selected_template=$input["skabelon"];
                        }
                        else
                        {
                            $skabelon = DB::table('skabeloner')->where('id','=',$input["skabelon"])->first('titel');
                            $selected_template=$skabelon->titel;
                        }
                        if($input["kundeNewOrOld"] == "kundeOld")
                        {
                            if(isset($input["kunde"]))
                                $kunde = $input["kunde"];
                            else 
                                $kunde = 0;
                            
                        }
                        else
                        {
                            $verify_kunder = 0;

                            if($this->has_access('is_admin'))
                            {
                                $verify_kunder = 1;
                            }
                            else
                            {
                                //  IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                                if($fetchCompany->member_ship == "pro")
                                {
                                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                    
                                    if(!empty($subs))
                                        $verify_kunder = 1;
                                }
                                else
                                {
                                    //  FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                    //  CHECKING BY TABLE COUNT
                                    //  IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                    $kunder_count = DB::table('kunder')
                                                        ->where('company_id', '=', $fetchCompany->id)
                                                        ->count();
                                    
                                    if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                    {
                                        $verify_kunder = 1;
                                    }
                                    else
                                    {
                                        
                                        //  CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'kunder');
                                        // echo $verify;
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

                                $kunde = DB::table('kunder')->insertGetId(array(
                                    'company_id' => $fetchCompany->id,
                                    'navn' => $input["firma"],
                                    'cvr' => $input["cvr"],
                                    'adresse' => $input["adresse"],
                                    'postnummer' => $input["postnummer"],
                                    'by' => $input["by"],
                                    'telefon' => $input["telefon"],
                                    'email' => $input["email"],
                                    'opretet_tid' => time(),
                                    'seneste_aktivitet' => time(),
                                    'deaktiveret' => 0,
                                    'mobiltelefon' => '',
                                    'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                                ));

                                //Se om der skal oprettes kontakt person
                                //kontaktperson
                                if(strlen($input["kontaktperson"]) >= 1)
                                {
                                    DB::table('kunder_kontaktperson')->insert(array('kunde_id'=>$kunde,'mobiltelefon' =>'','navn'=>$input["kontaktperson"],'telefon'=>'','email'=>''));
                                }
                                if($kunde)
                                {
                                    if(isset($verify->usubs_kunde_create) && count((array)$verify->usubs_kunde_create) > 0)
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
                                    }
                                }
                            }
                            else
                            {
                                return Redirect::to('kunder/subscribe?e=2')
                                        ->with( 'company', $fetchCompany )
                                        ->with( 'user_email', Auth::user()->email )
                                        ->with( 'warning', 'You do not have any Subscription or Quota' );
                            }
                        }

                        
                        
                        $titel =  $input["titel"];
                        $status =  $input["status"];

                        $datoExplode = explode("-",$input["dato"]);
                        if($fetchCompany->member_ship == 'pro')
                        {
                            $input['defaultLokaleProcent'] = $defaultLokaleVal;
                            $input['defaultLokaleProgramCode'] = $defaultLokaleProgramCode;
                        }
                        unset($input['_token']);
                        if(!empty($input['block']) && $input['block'] == 1)
                        {
                            $hovedrengoring_type = @$input['block'];
                            $extraAntalKvadratmeter1 = @$input['extraAntalKvadratmeter'];
                            $extraKvadratmeterPris1 = @$input['extraKvadratmeterPris'];
                            $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring1'];
                            $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring1'];
                        }
                        else 
                        {
                            $hovedrengoring_type = @$input['block'];
                            $extraAntalKvadratmeter1 = @$input['extraTidsforbrug'];
                            $extraKvadratmeterPris1 = @$input['extraTimepris'];
                            $extraFortjenesteHovedrengoring1 = @$input['extraFortjenesteHovedrengoring2'];
                            $extraCalculatedHovedrengoring1 = @$input['extraCalculatedHovedrengoring2'];
                        }
                        $offerId = DB::table('tilbud')->insertGetId(array(
                            'company_id' => $fetchCompany->id,
                            'kundeid' => $kunde,
                            'tilbudOprettet' => mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]),
                            'tilbudRettet' => time(),
                            'titel' => $titel,
                            'status' => $status,
                            'tilbud_number' => $fetchCompany->tilbud_number+1,
                            'tilbudsData' => json_encode($input),
                            'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:'',
                            'kundeNewOrOld' => @$input["kundeNewOrOld"],
                            'ren_hverdag' => @$input["ren_hverdag"],
                            'dato' => @$input["dato"],
                            'opretcommentNote' => @$input["opretcommentNote"],
                            'timeloen' => @$input["timeloen"],
                            'materiale' => @$input["materiale"],
                            'loentillaeg' => @$input["loentillaeg"],
                            'medarbjeder' => @$input["medarbjeder"], 
                            'aften' => @$input["aften"],
                            'nat' => @$input["nat"],
                            'weekend' => @$input["weekend"],
                            'lokaletypeValue' => @$input["lokaletypeValue"],
                            'extraAntalKvadratmeter' => @$input["extraAntalKvadratmeter"],
                            'extraKvadratmeterPris' => @$input["extraKvadratmeterPris"],
                            'extraTidsforbrug' => @$input["extraTidsforbrug"],
                            'extraTimepris' => @$input["extraTimepris"],
                            'extraHoved' => @$input["extraHoved"],
                            'extraHovedNote' => @$input["extraHovedNote"],
                            'extraKoersel' => @$input["extraKoersel"],
                            'extraKoerselNote' => @$input["extraKoerselNote"],
                            'extraRent' => @$input["extraRent"],
                            'extraRentNote' => @$input["extraRentNote"],
                            'extraOevrige' => @$input["extraOevrige"],
                            'extraOevrigeNote' => @$input["extraOevrigeNote"],
                            'extraPeriod' => @$input["extraPeriod"],
                            'extraPeriodNote' => @$input["extraPeriodNote"],
                            'extraTime' => @$input["extraTime"],
                            'extraTimeNote' => @$input["extraTimeNote"],
                            'extraWalking' => @$input["extraWalking"],
                            'extraWalkingNote' => @$input["extraWalkingNote"],
                            'calculatedtimeHour' => @$input["calculatedtimeHour"],
                            'calculatedtimeMin' => @$input["calculatedtimeMin"],
                            'timeBonusAften' => @$input["timeBonusAften"],
                            'timeBonusNat' => @$input["timeBonusNat"],
                            'timeBonusWeekend' => @$input["timeBonusWeekend"],
                            'calculatedprice' => @$input["calculatedprice"],
                            'skabelon' => @$input["skabelon"],
                            'dokumenterSorted' => @$input["dokumenterSorted"],
                            'dokumenterSorted_cus' => @$input["dokumenterSorted_cus"],
                            'old_template_selected' => @$input["old_template_selected"],
                            'new_template_selected' => @$input["new_template_selected"],
                            'dokumenterSorted_cus_smp_new' => @$input["dokumenterSorted_cus_smp_new"],
                            'priceNormal' => @$input["priceNormal"],
                            'priceVindueIndvendige' => @$input["priceVindueIndvendige"],
                            'priceVindueUdvendige' => @$input["priceVindueUdvendige"],
                            'priceVindueInterne' => @$input["priceVindueInterne"],
                            'priceVindueAfrensning' => @$input["priceVindueAfrensning"],
                            'priceVindueAndet' => @$input["priceVindueAndet"],
                            'priceGulv' => @$input["priceGulv"],
                            'submit' => @$input["submit"],
                            'extraVindueFortjeneste' => @$input["extraVindueFortjeneste"],
                            'extraVindueIndvendige' => @$input["extraVindueIndvendige"],
                            'extraVindueIndvendigecalculatedprice' => @$input["extraVindueIndvendigecalculatedprice"],
                            'extraVindueUdvendige' => @$input["extraVindueUdvendige"],
                            'extraVindueUdvendigecalculatedprice' => @$input["extraVindueUdvendigecalculatedprice"],
                            'extraVindueInterne' => @$input["extraVindueInterne"],
                            'extraVindueInternecalculatedprice' => @$input["extraVindueInternecalculatedprice"],
                            'extraVindueAfrensning' => @$input["extraVindueAfrensning"],
                            'extraVindueAfrensningcalculatedprice' => @$input["extraVindueAfrensningcalculatedprice"],
                            'extraVindueAndet' => @$input["extraVindueAndet"],
                            'extraVindueAndetcalculatedprice' => @$input["extraVindueAndetcalculatedprice"],
                            'extraGulvPolish' => @$input["extraGulvPolish"],
                            'extraGulvOliering' => @$input["extraGulvOliering"],
                            'extraGulvOpskuring' => @$input["extraGulvOpskuring"],
                            'extraGulvPolering' => @$input["extraGulvPolering"],
                            'extraGulvAfrensning' => @$input["extraGulvAfrensning"],
                            'extraGulvFortjeneste' => @$input["extraGulvFortjeneste"],
                            'calculatedpriceGulv' => @$input["calculatedpriceGulv"],
                            'txtLokalerId' => json_encode(@$input["txtLokalerId"]),
                            'txtLokalerValue' => json_encode(@$input["txtLokalerValue"]),
                            'defaultLokaleProcent' => json_encode(@$input["txtLokalerValue"]),
                            'txtLokalerId2' => json_encode(@$input["txtLokalerId2"]),
                            'txtProgramCode' => json_encode(@$input["txtProgramCode"]),
                            'defaultLokaleProgramCode' => json_encode(@$input["txtProgramCode"]),
                            'need_lokalekode_val' => @$need_lokalekode_val,
                            'indexregulering' => @$indexregulering,
                            'extraHelligdagstillaegNote' => @$input["extraHelligdagstillaegNote"],
                            'extraHelligdagstillaeg' => @$input["extraHelligdagstillaeg"],
                            'helligdagstillaeg' => @$input["helligdagstillaeg"],
                            'hovedrengoring_type' => @$hovedrengoring_type,
                            'extraAntalKvadratmeter1' => @$extraAntalKvadratmeter1,
                            'extraKvadratmeterPris1' => @$extraKvadratmeterPris1,
                            'extraFortjenesteHovedrengoring1' => @$extraFortjenesteHovedrengoring1,
                            'extraCalculatedHovedrengoring1' => @$extraCalculatedHovedrengoring1
                        ));
                        
                        if($input["skabelon"] == "basis" || $input["skabelon"] == "premium")
                        {
                            $skabelon = DB::table('skabeloner')
                                            ->where('titel','=',$input["skabelon"])
                                            ->where('company_id','=',0)
                                            ->orderby('id','ASC')
                                            ->first(array('id','indhold','custom_template','type'));

                        }
                        else 
                        {
                            $skabelon = DB::table('skabeloner')
                                            ->where('id','=',$input["skabelon"])
                                            ->orderby('id','DESC')
                                            ->first(array('id','indhold','titel','custom_template','type'));
                        }
                        
                        DB::table('skabeloner')->insert(array(
                            'company_id' => $fetchCompany->id,
                            'dato' => 0,
                            'titel' => $offerId,
                            'template' => $selected_template,
                            'custom_template'=>$skabelon->custom_template,
                            'type' => $skabelon->type,
                            'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
                            'indhold' => $skabelon->indhold,
                            'assign' => ''
                        ));
                        if($offerId && isset($offerId))
                        {
                            $counter = $verify->usubs_tilbud_create - 1;
                            $filter = array( "usubs_tilbud_create" => $counter );
                            if($counter == 0 && $verify->usubs_tilbud_create == 0 && $verify->usubs_dokument_create == 0 && $verify->usubs_skabelon_create == 0)
                            {
                                $filter['usubs_active'] = 0;
                            }

                            $update = DB::table('users_subscription')
                                            ->where('users_subscription.id', '=', $verify->id)
                                            ->update($filter);

                            $tilbudId = $input['tilbudId'];
                            $kundeNewOrOld = $input['kundeNewOrOld'];
                            if($kundeNewOrOld == 'kundeNew')
                            {
                                $tilbud_for_delete = DB::table('tilbud_temp')->where('id','=', $tilbudId)->first();
                                $tilbud_kunde_id = $tilbud_for_delete->kundeid;
                                DB::table('kunder_temp')->where('id','=',$tilbud_kunde_id)->delete();
                                DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',$tilbud_kunde_id)->delete();
                            }
                            
                            DB::table('tilbud_temp')->where('id','=',$tilbudId)->delete();
                            // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
                            DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
                            DB::table('tilbud_details')
                                ->where('tilbud_temp_id','=',$tilbudId)
                                ->update(array(
                                                'tilbud_temp_id' => 0,
                                                'tilbud_id' => $offerId
                                                ));
                                            
                            return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');                
                        }
                    }
                }
            }
        }
    
    }
    function getTokenUrl(){
        echo csrf_token();
    }

    function savedLokaleDays(Request $request)
    {
        $input = array();
        $input = @$request->post();
        
        $id = @$input['tdid'];
        $tilbud_id = @$input['tilbud_id'];
        $tilbudType = @$input['tilbudType'];

        $row_key = @$input['row_key'];

        $lokalerDaysArr = [];
        $lokalerDaysArr['mon']= $input['lokalerDaysMon'];
        $lokalerDaysArr['tue']= $input['lokalerDaysTue'];
        $lokalerDaysArr['wed']= $input['lokalerDaysWed'];
        $lokalerDaysArr['thu']= $input['lokalerDaysThu'];
        $lokalerDaysArr['fri']= $input['lokalerDaysFri'];
        $lokalerDaysArr['sat']= $input['lokalerDaysSat'];
        $lokalerDaysArr['sun']= $input['lokalerDaysSun'];
        // echo "<pre>";
        // print_r($lokalerDaysArr);
        // echo "</pre>";
        // die();
        $first = 0;
        $second = 0;
        $third = 0;
        
        foreach($lokalerDaysArr as $i=>$lokalerDayArr)
        {
           $first += $lokalerDayArr[0];
           $second += $lokalerDayArr[1];
           $third += $lokalerDayArr[2];
        }

        $koder = array(175 => '0xx',            
                                112 => '001',
                                113 => '002',
                                114 => '003',
                                115 => '004',
                                116 => '005',
                                117 => '006',
                                118 => '007',
                                119 => '010',
                                120 => '011',
                                121 => '012',
                                122 => '013',
                                123 => '014',
                                124 => '015',
                                125 => '016',
                                126 => '017',
                                127 => '020',
                                128 => '021',
                                129 => '022',
                                130 => '023',
                                131 => '024',
                                132 => '025',
                                133 => '026',
                                134 => '027',
                                135 => '030',
                                136 => '031',
                                137 => '032',
                                138 => '033',
                                139 => '034',
                                140 => '035',
                                141 => '036',
                                142 => '037',
                                143 => '040',
                                144 => '041',
                                145 => '042',
                                146 => '043',
                                147 => '044',
                                148 => '045',
                                149 => '046',
                                150 => '047',
                                151 => '050',
                                152 => '051',
                                153 => '052',
                                154 => '053',
                                155 => '054',
                                156 => '055',
                                157 => '056',
                                158 => '057',
                                159 => '060',
                                160 => '061',
                                161 => '062',
                                162 => '063',
                                163 => '064',
                                164 => '065',
                                165 => '066',
                                166 => '067',
                                167 => '070',
                                168 => '071',
                                169 => '072',
                                170 => '073',
                                171 => '074',
                                172 => '075',
                                173 => '076',
                                174 => '077',
                                0 => '110',
                                1 => '111',
                                2 => '210',
                                3 => '211',
                                4 => '220',
                                5 => '221',
                                6 => '222',
                                7 => '310',
                                8 => '311',
                                9 => '320',
                                10 => '321',
                                11 => '322',
                                12 => '330',
                                13 => '331',
                                14 => '332',
                                15 => '333',
                                16 => '410',
                                17 => '411',
                                18 => '420',
                                19 => '421',
                                20 => '422',
                                21 => '430',
                                22 => '431',
                                23 => '432',
                                24 => '433',
                                25 => '440',
                                26 => '441',
                                27 => '442',
                                28 => '443',
                                29 => '444',
                                30 => '510',
                                31 => '511',
                                32 => '520',
                                33 => '521',
                                34 => '522',
                                35 => '530',
                                36 => '531',
                                37 => '532',
                                38 => '533',
                                39 => '540',
                                40 => '541',
                                41 => '542',
                                42 => '543',
                                43 => '544',
                                44 => '550',
                                45 => '551',
                                46 => '552',
                                47 => '553',
                                48 => '554',
                                49 => '555',
                                50 => '610',
                                51 => '611',
                                52 => '620',
                                53 => '621',
                                54 => '622',
                                55 => '630',
                                56 => '631',
                                57 => '632',
                                58 => '633',
                                59 => '640',
                                60 => '641',
                                61 => '642',
                                62 => '643',
                                63 => '644',
                                64 => '650',
                                65 => '651',
                                66 => '652',
                                67 => '653',
                                68 => '654',
                                69 => '655',
                                70 => '660',
                                71 => '661',
                                72 => '662',
                                73 => '663',
                                74 => '664',
                                75 => '665',
                                76 => '666',
                                77 => '710',
                                78 => '711',
                                79 => '720',
                                80 => '721',
                                81 => '722',
                                82 => '730',
                                83 => '731',
                                84 => '732',
                                85 => '733',
                                86 => '740',
                                87 => '741',
                                88 => '742',
                                89 => '743',
                                90 => '744',
                                91 => '750',
                                92 => '751',
                                93 => '752',
                                94 => '753',
                                95 => '754',
                                96 => '755',
                                97 => '760',
                                98 => '761',
                                99 => '762',
                                100 => '763',
                                101 => '764',
                                102 => '765',
                                103 => '766',
                                104 => '770',
                                105 => '771',
                                106 => '772',
                                107 => '773',
                                108 => '774',
                                109 => '775',
                                110 => '776',
                                111 => '777'
                            );
        $find_index = 0;
        foreach($koder as $index=>$kode)
        {
            if($kode == $first.$second.$third)
            {
                $find_index = $index;
                break;
            }
        }


        if($tilbudType == 'C')
        {
            if($tilbud_id == 0)
            {
                $tilbud_id = DB::table('tilbud_temp')->insertGetId(array());
            }
            if($id == 0)
            {
                if(isset($find_index) && $find_index > 0)
                {
                    $id = DB::table('tilbud_details_foredit')->insertGetId(array(
                                                                            'lokalerDays' => json_encode($lokalerDaysArr),
                                                                            'hverdag' => $find_index,
                                                                            'tilbud_temp_id' => $tilbud_id,
                                                                            'row_key' => $row_key
                                                                        ));
                }
            }
            else 
            {
                if(isset($find_index) && $find_index > 0)
                {
                    DB::table('tilbud_details_foredit')->where('id','=',@$id)
                    ->update(array(
                                    'lokalerDays' => json_encode($lokalerDaysArr),
                                    'hverdag' => $find_index
                                )); 
                }
            }
        }
        else 
        {
            if($tilbud_id == 0)
            {
                $tilbud_id = DB::table('tilbud_foredit')->insertGetId(array());
            }
            if($id == 0)
            {
                if(isset($find_index) && $find_index > 0)
                {
                    $id = DB::table('tilbud_details_foredit')->insertGetId(array(
                                                                            'lokalerDays' => json_encode($lokalerDaysArr),
                                                                            'hverdag' => $find_index,
                                                                            'tilbud_id' => $tilbud_id,
                                                                            'row_key' => $row_key
                                                                        ));
                }
            }
            else 
            {
                if(isset($find_index) && $find_index > 0)
                {
                    DB::table('tilbud_details_foredit')->where('id','=',@$id)
                    ->update(array(
                                    'lokalerDays' => json_encode($lokalerDaysArr),
                                    'hverdag' => $find_index
                                )); 
                }
            }
        }
        
        
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        $data['tdid'] = $id;
        $data['tilbud_id'] = $tilbud_id;
        $data['row_key'] = $row_key;
        $data['index'] = $find_index;
        if($find_index > 0)
            $data['index_val'] = $first.$second.$third;
        else 
            $data['index_val'] = 0;
        $data['lokalerDays'] = json_encode($lokalerDaysArr);
        return $data;
        
    }

    function savedProgramCode(Request $request)
    {
                
        try 
        {
            $input = array();
            $input = @$request->post();
            if(!empty(@$input['tdid']) && @$input['tdid'] != 'lokaltid')
            {
                    DB::table('tilbud_details_foredit')
                        ->where('foredit_id', '=', @$input['foredit_id'])
                        ->where('id','=',@$input['tdid'])
                        ->update(array(
                                        'hverdag' => @$input['hverdag'],
                                        'lokalerDays' => @$input['lokalerDays']
                                    )); 
                if(@$input['tilbud_type'] == 'C')
                {
                    DB::table('tilbud_temp')
                        ->where('id','=',@$input['tilbud_id'])
                        ->update(array(
                                        'ren_hverdag' => @$input['hverdageBase']
                                    )); 
                }
                else 
                {
                    DB::table('tilbud_foredit')
                        ->where('foredit_id', '=', @$input['foredit_id'])
                        ->where('id','=',@$input['tilbud_id'])
                        ->update(array(
                                        'ren_hverdag' => @$input['hverdageBase']
                                    )); 
                    
                }
                    
                    return '1__edit__'.@$input['tdid'];   
            }
            else 
            {
                return '0__Error';    
            }
            
        } 
        catch(\Exception $e)
        {
            $myretval = "0__Exception__3__AJTC__".time();
            Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
            return $myretval;
        }


    }

    public function saveTekstTilbudforEdit(Request $request, $id)
    {
        try
        {
            $input = array();
            $input = $request->input();  
            $sider = [];
            if (isset($input['offer_name']) && Str::contains($input['offer_name'], 'tilbud/vinduespoleringretnew/')) {
                $input['offer_name'] = 'vindues';
            }else{
                $input['offer_name'] = 'NULL';
            }
                    
            $fetchCompany = array();
            $fetchCompany =DB::table('companies')
                                ->join('users_companies','users_companies.company_id','=','companies.id')
                                ->where('users_companies.user_id','=',Auth::user()->id)
                                ->first(array('companies.id','companies.c_name','companies.c_cvr','companies.c_email','companies.c_phone','companies.member_ship','companies.c_city','companies.c_zip','companies.c_adress','companies.setting_payment','companies.c_modul_basisydelse'));
            
            
            
                $files = glob(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/*'));
                if(count($files)>0){
                    foreach($files as $file){
                        if(is_file($file))
                            @unlink($file);
                    }
                }

                if(!isset($input['ch_nsave']))
                {
                    if(isset($input['ptype']) && ($input['ptype'] == 'E') )
                    {
                        // echo 'skabeloner_foredit';
                        DB::table('skabeloner_foredit')
                        ->where('company_id','=',$fetchCompany->id)
                        ->where('titel','=',$id)
                        ->where('foredit_id','=',@$input['foredit_id'])
                        ->update(array(
                                        'indhold' => json_encode(str_replace("\\\"", "\"", $input))
                                ));
                    } 
                    else
                    {
                        // echo 'skabeloner';
                        DB::table('skabeloner')
                        ->where('company_id','=',$fetchCompany->id)
                        ->where('titel','=',$id)
                        ->update(array(
                                        'indhold' => json_encode(str_replace("\\\"", "\"", $input))
                                ));
                    }
                    
                }
                
                if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/')))
                {
                    chmod(public_path('dokumenters/'), 0777);
                    if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id))))
                    {
                        mkdir(public_path('dokumenters/'.md5($fetchCompany->id)), 0777);
                    }
                    if(!is_dir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/')))
                    {
                        mkdir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'), 0777);
                    }

                    mkdir(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/'), 0777);
                }

                $searchList = array(
                    'font-size: xx-small;',
                    'font-size: x-small;    ',
                    'font-size: small;',
                    'font-size: medium;',
                    'font-size: large;',
                    'font-size: x-large;',
                    'font-size: xx-large;',
                    'http://app.clecoplan.dk/',
                    '../../../../',
                    '><!-- pagebreak -->',
                );
                $replaceList = array(
                    'font-size: 8px;',
                    'font-size: 10px;',
                    'font-size: 12px; ',
                    'font-size: 14px;',
                    'font-size: 16px; ',
                    'font-size: 21px; ',
                    'font-size: 29px;',
                    public_path().'/',
                    public_path().'/',
                    ' style="height: 1px; page-break-before: always;">'
                );

                $trail="<div id='content'>";

                $user_type=$fetchCompany->member_ship ;
                $info=json_decode($fetchCompany->setting_payment);
                $client='';
                $trial = '';
                $client_main='';
                if($input['tempe_type']=='2'){
                    $client .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/watermarkTemplate2.png); background-position: center center; background-repeat: no-repeat;height:90%'>";

                    $client_main .="<div id='content' style='background-image:url(http://app.test.clebiz.dk/pdf_images/bag.jpg); background-position:center bottom;background-repeat: no-repeat'>";
                }

                if($user_type=='pro' && $info->prove > ""){
                    $trail="<div id='content' style='background-image:url(http://app.test.clebiz.dk/images/watermark1.png); background-position: center center;background-repeat: no-repeat;height:90%'>";
                }
                if($input['tempe_type']=='2'){
                    $footer_forside=  '<footer  style=\"position: fixed; left: -5px; bottom: -225px; right: 0px; height: 300px; text-align:right; \">';
                }else{
                    $footer_forside=  '<footer  style=\"position: fixed; left: -64px; bottom: -15px; right: 0px; height: 300px; text-align:center; \">';
                }


                $html["skab_forside"] = array('fil' => 'skab_forside','html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/><style> .pagebreak {page-break-before: always;}</style></head><body>
                      ".$client_main."
                      ".$trail."
                        <div>" . str_replace($searchList,$replaceList,@$input["contentForside"]) . "</div>
                      </div>
                      ".$footer_forside."<span>" . str_replace($searchList,$replaceList,$input["contentCFooter"]) . "</span></footer></body></html>");

                $getSkabelon = DB::table('skabeloner')
                                    ->where('titel','=',$id)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->orderby('id','DESC')
                                    ->first('custom_template');

                $tester = array();
                if($getSkabelon->custom_template!=3)
                {
                    if($getSkabelon->custom_template==1)
                    {
                        $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                        $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                        if(!empty($input['contentNservice']))
                            $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                        elseif(!empty($input['contentNService']))
                            $tester[] = array('Stor' => "NService",'Fil' => "skab_nservice");
                        $tester[] = array('Stor' => "Bleg",'Fil' => "skab_bleg");
                        if(!empty($input['contentEservice']))
                            $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                        elseif(!empty($input['contentEService']))
                            $tester[] = array('Stor' => "EService",'Fil' => "skab_eservice");
                        $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                        $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                        $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                        $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                        $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                        $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                        $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                        $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                    }
                    else
                    {
                        $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                        $tester[] = array('Stor' => "Tilbud",'Fil' => "skab_tilbud");
                        $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                        $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                        $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");
                        $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                        $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                        $tester[] = array('Stor' => "Aftale",'Fil' => "skab_aftale");
                    }
                }
                else
                {
                    $tester[] = array('Stor' => "Forside",'Fil' => "skab_forside");
                    $tester[] = array('Stor' => "Index",'Fil' => "skab_index");
                    $tester[] = array('Stor' => "Intro",'Fil' => "skab_intro");
                    $tester[] = array('Stor' => "Profil",'Fil' => "skab_profil");
                    $tester[] = array('Stor' => "Service",'Fil' => "skab_service");
                    $tester[] = array('Stor' => "Rengoring",'Fil' => "skab_rengoring");
                    $tester[] = array('Stor' => "Nservice",'Fil' => "skab_nservice");
                    $tester[] = array('Stor' => "Eservice",'Fil' => "skab_eservice");
                    $tester[] = array('Stor' => "Kviltest",'Fil' => "skab_kviltest");
                    $tester[] = array('Stor' => "Miljo",'Fil' => "skab_miljo");
                    $tester[] = array('Stor' => "Personal",'Fil' => "skab_personal");
                    $tester[] = array('Stor' => "Ydelser",'Fil' => "skab_ydelser");
                    $tester[] = array('Stor' => "Gulv",'Fil' => "skab_gulv");
                    $tester[] = array('Stor' => "Vindue",'Fil' => "skab_vindue");
                    $tester[] = array('Stor' => "Hoved",'Fil' => "skab_hoved");

                }
                if($getSkabelon->custom_template==1) {
                    $page_comt="<style> @page { margin: 120px 0px 64px 64px; position: fixed; right: 0px; } #header { position: fixed; left: 0px; top: -100px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } .pagebreak{page-break-before: always;}</style>";
                }
                elseif($getSkabelon->custom_template==3)
                {
                    foreach($tester as $t)
                    {
                        $content =  @$input["content".@$t["Stor"]];
                        if(@$t["Stor"]=='Forside')
                        {
                            $page_comt1="<style>
                             @page { margin: 0; position: fixed; right: 0px; }
                             @font-face { font-family: 'gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                             @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                             @font-face {font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}
                            @font-face {font-family: 'gothambookb';font-style: bold;font-weight: bold;src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); }
                            #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -35px; right: 0px; height: 60px; text-align:center } 
                           .pagebreak{page-break-before: always;}
                           </style>";
                        }
                        else
                        {
                            $page_comt="<style> 
                            @page { margin: 160px 0px 64px 74px; position: fixed; right: 0px; } 
                            @font-face {font-family: 'gothambook';src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                            @font-face { font-family: 'Gothambook'; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype'); } 
                            @font-face {font-family: 'gothambookb';font-style: bold; font-weight: bold; src: url('".secure_url('../storage/fonts/gothambook.ttf')."') format('truetype');} 
                            @font-face { font-family: 'gothambold'; src: url('".secure_url('../storage/fonts/gothambold.ttf')."')  format('truetype'); } 
                            #header { position: fixed; left: 0px; top: -85px; right: -10px; height: 100px; } #footer { position: fixed; left: 0px; bottom: -55px; right: 0px; height: 60px; text-align:center } 
                            .pagebreak {page-break-before: always;}
                            </style>";
                        }
                    }

                }
                else{
                    $page_comt="<style> @page { margin-top: 180px; margin-bottom: 60px;  } #footer{position: fixed; left: 0px; bottom: -65px; right: 0px; height: 60px; text-align:center;} #header{position: fixed; left: 0px; top: -160px; right: 0px; height: 120px;} .pagebreak{page-break-before: always;}</style>";
                }

                foreach($tester as $t)
                {
                    $content =  @$input["content".@$t["Stor"]];

                   
                    $content = str_replace($searchList,$replaceList,$content);

                    if($getSkabelon->custom_template==3)
                    {
                        if($t["Stor"]=='Forside')
                        {
                            $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt1."</head><body>
                                ".$client."
                                ".$trail."
                                <div>" . $content. "</div>
                                </div>
                                </body></html>");
                        }
                        else if($t["Stor"]=='Index')
                        {
                            $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                                ".$client."
                                ".$trail."
                                <div>" . $content. "</div>
                                </div>
                                </body></html>");
                        }
                        else
                        {


                            $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                          <div id=\"header\">
                            <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                          </div>
                          <div id=\"footer\">
                            <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                          </div>
                             ".$client."
                              ".$trail."
                            <div>" . $content. "</div>
                          </div></body></html>
                    ");
                        }
                    }
                    else{
                        $html[ $t["Fil"]] = array('fil' => $t["Fil"],'html' => "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\"/>".$page_comt."</head><body>
                          <div id=\"header\">
                            <h1>" . str_replace($searchList,$replaceList,$input["contentHeader"]) . "</h1>
                          </div>
                          <div id=\"footer\">
                            <p class=\"page\">" . str_replace($searchList,$replaceList,$input["contentFooter"]) . "</p>
                          </div>
                             ".$client."
                              ".$trail."
                            <div>" . $content. "</div>
                          </div>
                        </body></html>");
                    }

                }


                file_put_contents(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/gltest.txt'), json_encode($html));

                $tilbud = DB::table('tilbud_foredit')
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('id','=',$id)
                                ->first(array('tilbudsdata'));

                // $data = json_decode($tilbud->tilbudsdata);
                $data = array();
                $data = $tilbud;
                
                if(isset($input['ptype']) && ($input['ptype'] == 'E') )
                {
                    $getSkabelon = DB::table('skabeloner_foredit')
                                    ->where('titel','=',$id)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('foredit_id','=',@$input['foredit_id'])
                                    ->orderby('id','DESC')
                                    ->first('custom_template');
                } 
                else
                {
                    $getSkabelon = DB::table('skabeloner')
                                    ->where('titel','=',$id)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->orderby('id','DESC')
                                    ->first('custom_template');
                }

                if($getSkabelon->custom_template!=3) {

                    if($getSkabelon->custom_template==1) {

                        foreach(explode(",",@$data->dokumenterSorted_cus) as $d)
                        {

                            if(@$d[0] == "s")
                            {

                                if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                                if(substr($d, 5) == 'intro') { $n   = 'Index'; }
                                if(substr($d, 5) == 'tilbud') { $n  = 'Intro'; }
                                if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                                if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                   
                                if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService'  || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                                if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
                      
                                if(substr($d, 5) == 'eservice'  || substr($d, 5) == 'EService'  || substr($d, 5) == 'Eservice') { $n = 'Serviceaftale'; }
                                if(substr($d, 5) == 'kviltest'  || substr($d, 5) == 'Kviltest') { $n = 'Kvalitet'; }
                                if(substr($d, 5) == 'miljo' || substr($d, 5) == 'Miljo') { $n = 'Miljø'; }
                                if(substr($d, 5) == 'personal' || substr($d, 5) == 'Personal') { $n = 'Personale'; }


                                $sider[] = array(
                                    'id' => substr($d, 5),
                                    'callid' => 'content'.ucfirst(substr($d, 5)),
                                    'type' => $d[0],
                                    'navn' => $n
                                );
                                $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

                                if(substr($d, 5) == "aftale") //tjek for Vinduer, Hoved, Gulv
                                {
                                    $aftaleSET = 1;
                                    if(@$data->priceVindueIndvendige > 0
                                        || @$data->priceVindueUdvendige > 0
                                        || @$data->priceVindueInterne > 0
                                        || @$data->priceVindueAfrensning > 0
                                        || @$data->priceVindueAndet > 0
                                    )
                                    {
                                        $sider[] = array(
                                            'id' => 'vindue',
                                            'callid' => 'contentVindue',
                                            'type' => $d[0],
                                            'navn' => 'Vinduespolering'
                                        );
                                        $tjeckSider[] = 'contentVindue';
                                    }

                                    if(@$data->priceGulv > 0)
                                    {
                                        $sider[] = array(
                                            'id' => 'gulv',
                                            'callid' => 'contentGulv',
                                            'type' => $d[0],
                                            'navn' => 'Gulv'
                                        );
                                        $tjeckSider[] = 'contentGulv';
                                    }

                                    if(@$data->extraHoved > 0)
                                    {
                                        $sider[] = array(
                                            'id' => 'hoved',
                                            'callid' => 'contentHoved',
                                            'type' => $d[0],
                                            'navn' => 'Hovedrengøring'
                                        );
                                        $tjeckSider[] = 'contentHoved';
                                    }

                                }
                            }
                            else {

                                $dok = DB::table('dokumenter')
                                            ->where('id','=',substr($d, 4))
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->first();

                                if($dok != null)
                                {
                                    $sider[] = array(
                                        'id' => substr($d, 4),
                                        'callid' => $dok->titel, //NaVN
                                        'type' => $d[0],
                                        'ref' => $dok->filnavn, //Pdf
                                        'navn' => $dok->titel
                                    );
                                }

                            }
                        }

                        if(!isset($aftaleSET))
                        {
                            if(@$data->priceVindueIndvendige > 0
                                || @$data->priceVindueUdvendige > 0
                                || @$data->priceVindueInterne > 0
                                || @$data->priceVindueAfrensning > 0
                                || @$data->priceVindueAndet > 0
                            )
                            {
                                $sider[] = array(
                                    'id' => 'vindue',
                                    'callid' => 'contentVindue',
                                    'type' => 's',
                                    'navn' => 'Vinduespolering'
                                );
                                $tjeckSider[] = 'contentVindue';
                            }

                            if(@$data->priceGulv > 0)
                            {
                                $sider[] = array(
                                    'id' => 'gulv',
                                    'callid' => 'contentGulv',
                                    'type' => 's',
                                    'navn' => 'Gulv'
                                );
                                $tjeckSider[] = 'contentGulv';

                            }

                            if(@$data->extraHoved > 0)
                            {
                                $sider[] = array(
                                    'id' => 'hoved',
                                    'callid' => 'contentHoved',
                                    'type' =>'s',
                                    'navn' => 'Hovedrengøring'
                                );
                                $tjeckSider[] = 'contentHoved';
                            }
                        }

                    }
                    else
                    {

                        foreach(explode(",",@$data->dokumenterSorted) as $d)
                        {

                            if(@$d[0] == "s")
                            {
                                if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                                if(substr($d, 5) == 'intro') { $n = 'Introduktionsbrev (dette bilag)'; }
                                if(substr($d, 5) == 'tilbud') { $n = 'Tilbudsspecifikation'; }
                                if(substr($d, 5) == 'service') { $n = 'Servicebeskrivelse'; }
                                if(substr($d, 5) == 'rengoring') { $n = 'Rengøringsinstruktion'; }
                                if(substr($d, 5) == 'aftale') { $n = 'Udkast til Serviceaftale'; }


                                $sider[] = array(
                                    'id' => substr($d, 5),
                                    'callid' => 'content'.ucfirst(substr($d, 5)),
                                    'type' => $d[0],
                                    'navn' => $n
                                );
                                $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

                                if(substr($d, 5) == "aftale") //tjek for Vinduer, Hoved, Gulv
                                {
                                    $aftaleSET = 1;
                                    if($data->priceVindueIndvendige > 0
                                        || $data->priceVindueUdvendige > 0
                                        || $data->priceVindueInterne > 0
                                        || $data->priceVindueAfrensning > 0
                                        || $data->priceVindueAndet > 0
                                    )
                                    {
                                        $sider[] = array(
                                            'id' => 'vindue',
                                            'callid' => 'contentVindue',
                                            'type' => $d[0],
                                            'navn' => 'Vinduespolering'
                                        );
                                        $tjeckSider[] = 'contentVindue';
                                    }

                                    if($data->priceGulv > 0)
                                    {
                                        $sider[] = array(
                                            'id' => 'gulv',
                                            'callid' => 'contentGulv',
                                            'type' => $d[0],
                                            'navn' => 'Gulv'
                                        );
                                        $tjeckSider[] = 'contentGulv';
                                    }

                                    if($data->extraHoved > 0)
                                    {
                                        $sider[] = array(
                                            'id' => 'hoved',
                                            'callid' => 'contentHoved',
                                            'type' => $d[0],
                                            'navn' => 'Hovedrengøring'
                                        );
                                        $tjeckSider[] = 'contentHoved';
                                    }

                                }
                            }
                            else {

                                $dok = DB::table('dokumenter')
                                            ->where('id','=',substr($d, 4))
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->first();

                                if($dok != null)
                                {
                                    $sider[] = array(
                                        'id' => substr($d, 4),
                                        'callid' => $dok->titel, //NaVN
                                        'type' => $d[0],
                                        'ref' => $dok->filnavn, //Pdf
                                        'navn' => $dok->titel
                                    );
                                }

                            }
                        }

                        if(!isset($aftaleSET))
                        {
                            if(@$data->priceVindueIndvendige > 0
                                || @$data->priceVindueUdvendige > 0
                                || @$data->priceVindueInterne > 0
                                || @$data->priceVindueAfrensning > 0
                                || @$data->priceVindueAndet > 0
                            )
                            {
                                $sider[] = array(
                                    'id' => 'vindue',
                                    'callid' => 'contentVindue',
                                    'type' => 's',
                                    'navn' => 'Vinduespolering'
                                );
                                $tjeckSider[] = 'contentVindue';
                            }

                            if(@$data->priceGulv > 0)
                            {
                                $sider[] = array(
                                    'id' => 'gulv',
                                    'callid' => 'contentGulv',
                                    'type' => 's',
                                    'navn' => 'Gulv'
                                );
                                $tjeckSider[] = 'contentGulv';

                            }

                            if(@$data->extraHoved > 0)
                            {
                                $sider[] = array(
                                    'id' => 'hoved',
                                    'callid' => 'contentHoved',
                                    'type' =>'s',
                                    'navn' => 'Hovedrengøring'
                                );
                                $tjeckSider[] = 'contentHoved';
                            }
                        }
                    }
                }
                else
                {
                    foreach(explode(",",@$data->dokumenterSorted_cus_smp_new) as $d)
                    {

                        if(@$d[0] == "s")
                        {

                            if(substr($d, 5) == 'forside') { $n = 'Forside'; }
                            if(substr($d, 5) == 'intro') { $n = 'Index'; }
                            if(substr($d, 5) == 'tilbud') { $n = 'Intro'; }
                            if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
                            if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
                            if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
                     
                            if(substr($d, 5) == 'nservice'  || substr($d, 5) == 'NService' || substr($d, 5) == 'Nservice') { $n = 'Service'; }
                            if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService' || substr($d, 5) == 'Eservice') { $n = 'Service Aftale'; }
                            if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
                            if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo') { $n = 'Miljø'; }
                            if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal') { $n = 'Personale'; }
                            if(substr($d, 5) == 'Ydelser' || substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }

                            $sider[] = array(
                                'id' => substr($d, 5),
                                'callid' => 'content'.ucfirst(substr($d, 5)),
                                'type' => $d[0],
                                'navn' => $n
                            );
                            $tjeckSider[] = 'content'.ucfirst(substr($d, 5));

                            if(substr($d, 5) == "aftale") //tjek for Vinduer, Hoved, Gulv
                            {
                                $aftaleSET = 1;
                                if($data->priceVindueIndvendige > 0
                                    || $data->priceVindueUdvendige > 0
                                    || $data->priceVindueInterne > 0
                                    || $data->priceVindueAfrensning > 0
                                    || $data->priceVindueAndet > 0
                                )
                                {
                                    $sider[] = array(
                                        'id' => 'vindue',
                                        'callid' => 'contentVindue',
                                        'type' => $d[0],
                                        'navn' => 'Vinduespolering'
                                    );
                                    $tjeckSider[] = 'contentVindue';
                                }

                                if($data->priceGulv > 0)
                                {
                                    $sider[] = array(
                                        'id' => 'gulv',
                                        'callid' => 'contentGulv',
                                        'type' => $d[0],
                                        'navn' => 'Gulv'
                                    );
                                    $tjeckSider[] = 'contentGulv';
                                }

                                if($data->extraHoved > 0)
                                {
                                    $sider[] = array(
                                        'id' => 'hoved',
                                        'callid' => 'contentHoved',
                                        'type' => $d[0],
                                        'navn' => 'Hovedrengøring'
                                    );
                                    $tjeckSider[] = 'contentHoved';
                                }

                            }
                        }
                        else {

                            $dok = DB::table('dokumenter')
                                        ->where('id','=',substr($d, 4))
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->first();

                            if($dok != null)
                            {
                                $sider[] = array(
                                    'id' => substr($d, 4),
                                    'callid' => $dok->titel, //NaVN
                                    'type' => $d[0],
                                    'ref' => $dok->filnavn, //Pdf
                                    'navn' => $dok->titel
                                );
                            }

                        }
                    }

                    if(!isset($aftaleSET))
                    {
                        if(@$data->priceVindueIndvendige > 0
                            || @$data->priceVindueUdvendige > 0
                            || @$data->priceVindueInterne > 0
                            || @$data->priceVindueAfrensning > 0
                            || @$data->priceVindueAndet > 0
                        )
                        {
                            $sider[] = array(
                                'id' => 'vindue',
                                'callid' => 'contentVindue',
                                'type' => 's',
                                'navn' => 'Vinduespolering'
                            );
                            $tjeckSider[] = 'contentVindue';
                        }

                        if(@$data->priceGulv > 0)
                        {
                            $sider[] = array(
                                'id' => 'gulv',
                                'callid' => 'contentGulv',
                                'type' => 's',
                                'navn' => 'Gulv'
                            );
                            $tjeckSider[] = 'contentGulv';

                        }

                        if(@$data->extraHoved > 0)
                        {
                            $sider[] = array(
                                'id' => 'hoved',
                                'callid' => 'contentHoved',
                                'type' =>'s',
                                'navn' => 'Hovedrengøring'
                            );
                            $tjeckSider[] = 'contentHoved';
                        }
                    }
                }
                $filesToMerge = array();

                foreach($sider as $s)
                {
                    if($s["type"] == "s")
                    {
                        $filesToMerge[] = public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/skab_'.strtolower($s["id"]).'.pdf');
                    }
                    else
                    {
                        if(is_file(public_path('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"])))
                        {
                            $filesToMerge[] = public_path('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"]);
                        }

                    }
                }
                $userid = Auth::user()->get('id');
                
                file_put_contents(public_path('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/filer.txt'), json_encode($filesToMerge));
                
                if(isset($input['ptype']) && $input['ptype'] == 'C')
                {
                    // https://localhost/clebiz/public/tilbud/tekstpopup/4370/E
                    // tekstTilbudpopup
            ?>
                    <script>
                        window.parent.location.href = "<?php echo secure_url('/tilbud/retnew/'.$id); ?>"; 
                    </script>
            <?php
                    // return Redirect::to('tilbud/tekstpopup/'.$id.'/E');
                }
                else if(isset($input['ptype']) && $input['ptype'] == 'E')
                {
                        $tilbud_foredit = DB::table('tilbud_foredit')
                                            ->where('company_id','=',$fetchCompany->id)
                                            ->where('foredit_id', '=', @$input['foredit_id'])
                                            ->where('id','=',$id)
                                            ->first();
                        
                        if(count((array)$tilbud_foredit) > 0)
                        { 
                            DB::beginTransaction();
                            try 
                            {
                                DB::table('tilbud')
                                    ->where('id','=',@$tilbud_foredit->id)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->delete();
                                DB::table('tilbud_details')
                                    ->where('tilbud_id','=',@$tilbud_foredit->id)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->delete();
                                $data_tilbudforedit = array();

                                $data_tilbudforedit = array("id" => @$tilbud_foredit->id,
                                                            "company_id" => @$tilbud_foredit->company_id,
                                                            "kundeid" => @$tilbud_foredit->kundeid,
                                                            "tilbudOprettet" => @$tilbud_foredit->tilbudOprettet,
                                                            "tilbudRettet" => @$tilbud_foredit->tilbudRettet,
                                                            "titel" => @$tilbud_foredit->titel,
                                                            "tilbud_number" => @$tilbud_foredit->tilbud_number,
                                                            "status" => @$tilbud_foredit->status,
                                                            "being_user" => @$tilbud_foredit->being_user,
                                                            "tilbudsData" => @$tilbud_foredit->tilbudsData,
                                                            "kundeNewOrOld" => @$tilbud_foredit->kundeNewOrOld,
                                                            "ren_hverdag" => @$tilbud_foredit->ren_hverdag,
                                                            "dato" => @$tilbud_foredit->dato,
                                                            "opretcommentNote" => @$tilbud_foredit->opretcommentNote,
                                                            "timeloen" => @$tilbud_foredit->timeloen,
                                                            "materiale" => @$tilbud_foredit->materiale,
                                                            "loentillaeg" => @$tilbud_foredit->loentillaeg,
                                                            "medarbjeder" => @$tilbud_foredit->medarbjeder,
                                                            "aften" => @$tilbud_foredit->aften,
                                                            "nat" => @$tilbud_foredit->nat,
                                                            "weekend" => @$tilbud_foredit->weekend,
                                                            "helligdagstillaeg" => @$tilbud_foredit->helligdagstillaeg,
                                                            "lokaletypeValue" => @$tilbud_foredit->lokaletypeValue,
                                                            "extraAntalKvadratmeter" => @$tilbud_foredit->extraAntalKvadratmeter,
                                                            "extraKvadratmeterPris" => @$tilbud_foredit->extraKvadratmeterPris,
                                                            "extraTidsforbrug" => @$tilbud_foredit->extraTidsforbrug,
                                                            "extraTimepris" => @$tilbud_foredit->extraTimepris,
                                                            "extraHoved" => @$tilbud_foredit->extraHoved,
                                                            "extraHovedNote" => @$tilbud_foredit->extraHovedNote,
                                                            "extraKoersel" => @$tilbud_foredit->extraKoersel,
                                                            "extraKoerselNote" => @$tilbud_foredit->extraKoerselNote,
                                                            "extraRent" => @$tilbud_foredit->extraRent,
                                                            "extraRentNote" => @$tilbud_foredit->extraRentNote,
                                                            "extraOevrige" => @$tilbud_foredit->extraOevrige,
                                                            "extraOevrigeNote" => @$tilbud_foredit->extraOevrigeNote,
                                                            "extraPeriod" => @$tilbud_foredit->extraPeriod,
                                                            "extraPeriodNote" => @$tilbud_foredit->extraPeriodNote,
                                                            "extraTime" => @$tilbud_foredit->extraTime,
                                                            "extraTimeNote" => @$tilbud_foredit->extraTimeNote,
                                                            "extraWalking" => @$tilbud_foredit->extraWalking,
                                                            "extraWalkingNote" => @$tilbud_foredit->extraWalkingNote,
                                                            "calculatedtimeHour" => @$tilbud_foredit->calculatedtimeHour,
                                                            "calculatedtimeMin" => @$tilbud_foredit->calculatedtimeMin,
                                                            "timeBonusAften" => @$tilbud_foredit->timeBonusAften,
                                                            "timeBonusNat" => @$tilbud_foredit->timeBonusNat,
                                                            "timeBonusWeekend" => @$tilbud_foredit->timeBonusWeekend,
                                                            "calculatedprice" => @$tilbud_foredit->calculatedprice,
                                                            "skabelon" => @$tilbud_foredit->skabelon,
                                                            "dokumenterSorted" => @$tilbud_foredit->dokumenterSorted,
                                                            "dokumenterSorted_cus" => @$tilbud_foredit->dokumenterSorted_cus,
                                                            "old_template_selected" => @$tilbud_foredit->old_template_selected,
                                                            "new_template_selected" => @$tilbud_foredit->new_template_selected,
                                                            "dokumenterSorted_cus_smp_new" => @$tilbud_foredit->dokumenterSorted_cus_smp_new,
                                                            "priceNormal" => @$tilbud_foredit->priceNormal,
                                                            "priceVindueIndvendige" => @$tilbud_foredit->priceVindueIndvendige,
                                                            "priceVindueUdvendige" => @$tilbud_foredit->priceVindueUdvendige,
                                                            "priceVindueInterne" => @$tilbud_foredit->priceVindueInterne,
                                                            "priceVindueAfrensning" => @$tilbud_foredit->priceVindueAfrensning,
                                                            "priceVindueAndet" => @$tilbud_foredit->priceVindueAndet,
                                                            "priceGulv" => @$tilbud_foredit->priceGulv,
                                                            "submit" => @$tilbud_foredit->submit,
                                                            "extraVindueFortjeneste" => @$tilbud_foredit->extraVindueFortjeneste,
                                                            "extraVindueIndvendige" => @$tilbud_foredit->extraVindueIndvendige,
                                                            "extraVindueIndvendigecalculatedprice" => @$tilbud_foredit->extraVindueIndvendigecalculatedprice,
                                                            "extraVindueUdvendige" => @$tilbud_foredit->extraVindueUdvendige,
                                                            "extraVindueUdvendigecalculatedprice" => @$tilbud_foredit->extraVindueUdvendigecalculatedprice,
                                                            "extraVindueInterne" => @$tilbud_foredit->extraVindueInterne,
                                                            "extraVindueInternecalculatedprice" => @$tilbud_foredit->extraVindueInternecalculatedprice,
                                                            "extraVindueAfrensning" => @$tilbud_foredit->extraVindueAfrensning,
                                                            "extraVindueAfrensningcalculatedprice" => @$tilbud_foredit->extraVindueAfrensningcalculatedprice,
                                                            "extraVindueAndet" => @$tilbud_foredit->extraVindueAndet,
                                                            "extraVindueAndetcalculatedprice" => @$tilbud_foredit->extraVindueAndetcalculatedprice,
                                                            "extraGulvPolish" => @$tilbud_foredit->extraGulvPolish,
                                                            "extraGulvOliering" => @$tilbud_foredit->extraGulvOliering,
                                                            "extraGulvOpskuring" => @$tilbud_foredit->extraGulvOpskuring,
                                                            "extraGulvPolering" => @$tilbud_foredit->extraGulvPolering,
                                                            "extraGulvAfrensning" => @$tilbud_foredit->extraGulvAfrensning,
                                                            "extraGulvFortjeneste" => @$tilbud_foredit->extraGulvFortjeneste,
                                                            "calculatedpriceGulv" => @$tilbud_foredit->calculatedpriceGulv,
                                                            "txtLokalerId" => @$tilbud_foredit->txtLokalerId,
                                                            "txtLokalerValue" => @$tilbud_foredit->txtLokalerValue,
                                                            "defaultLokaleProcent" => @$tilbud_foredit->defaultLokaleProcent,
                                                            "need_lokalekode_val" => @$tilbud_foredit->need_lokalekode_val,
                                                            "extraHelligdagstillaeg" => @$tilbud_foredit->extraHelligdagstillaeg,
                                                            "extraHelligdagstillaegNote" => @$tilbud_foredit->extraHelligdagstillaegNote,
                                                            "indexregulering" => @$tilbud_foredit->indexregulering,
                                                            "hovedrengoring_type" => @$tilbud_foredit->hovedrengoring_type,
                                                            "extraAntalKvadratmeter1" => @$tilbud_foredit->extraAntalKvadratmeter1,
                                                            "extraKvadratmeterPris1" => @$tilbud_foredit->extraKvadratmeterPris1,
                                                            "extraFortjenesteHovedrengoring1" => @$tilbud_foredit->extraFortjenesteHovedrengoring1,
                                                            "extraCalculatedHovedrengoring1" => @$tilbud_foredit->extraCalculatedHovedrengoring1,
                                                            "txtLokalerId2" => @$tilbud_foredit->txtLokalerId2,
                                                            "txtProgramCode" => @$tilbud_foredit->txtProgramCode,
                                                            "defaultLokaleProgramCode" => @$tilbud_foredit->defaultLokaleProgramCode,
                                                            "basisydelse1_cb" => @$tilbud_foredit->basisydelse1_cb,
                                                            "basisydelse1_txt" => @$tilbud_foredit->basisydelse1_txt,
                                                            "basisydelse1_detail" => @$tilbud_foredit->basisydelse1_detail,
                                                            "basisydelse2_cb" => @$tilbud_foredit->basisydelse2_cb,
                                                            "basisydelse2_txt" => @$tilbud_foredit->basisydelse2_txt,
                                                            "basisydelse2_detail" => @$tilbud_foredit->basisydelse2_detail,
                                                            "basisydelse3_cb" => @$tilbud_foredit->basisydelse3_cb,
                                                            "basisydelse3_txt" => @$tilbud_foredit->basisydelse3_txt,
                                                            'offer_name' => $input["offer_name"],
                                                            'elektriker_cb' => @$tilbud_foredit->elektriker_cb,
                                                            'vvs_cb' => @$tilbud_foredit->vvs_cb,
                                                            'kloak_service_cb' => @$tilbud_foredit->kloak_service_cb,
                                                            'tomrer_cb' => @$tilbud_foredit->tomrer_cb,
                                                            'ventilation_cb' => @$tilbud_foredit->ventilation_cb,
                                                            'maler_cb' => @$tilbud_foredit->maler_cb,
                                                            'murer_cb' => @$tilbud_foredit->murer_cb,
                                                            'facaderensFliserens_cb' => @$tilbud_foredit->facaderensFliserens_cb,
                                                            'glarmester_cb' => @$tilbud_foredit->glarmester_cb,
                                                            'Porte_cb' => @$tilbud_foredit->Porte_cb,
                                                            'gulve_cb' => @$tilbud_foredit->gulve_cb,
                                                            'rengoring_cb' => @$tilbud_foredit->rengoring_cb,
                                                            'Vicevrt_cb' => @$tilbud_foredit->Vicevrt_cb,
                                                            'materialer_cb' => @$tilbud_foredit->materialer_cb,
                                                        );
                              
                                $offer_id = DB::table('tilbud')->insertGetId($data_tilbudforedit);


                                
                                $tilbud_details_foredit = DB::table('tilbud_details_foredit')
                                                            ->where('foredit_id', '=', @$input['foredit_id'])
                                                            ->where('tilbud_id','=',@$tilbud_foredit->id)
                                                            ->where('company_id','=',$fetchCompany->id)
                                                            ->get();

                                $tilbud_details_foredit = json_decode(json_encode($tilbud_details_foredit), true);
                                
                                foreach($tilbud_details_foredit as $i=>$offer_details_foredit)
                                {
                                    unset($offer_details_foredit['id']);
                                    unset($offer_details_foredit['foredit_id']);
                                    unset($offer_details_foredit['foredit_date']);
                                    DB::table('tilbud_details')->insert($offer_details_foredit);
                                }

                                $getSkabelon_foredit = DB::table('skabeloner_foredit')
                                    ->where('titel','=',$id)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('foredit_id','=',@$input['foredit_id'])
                                    ->orderby('id','DESC')
                                    ->first(array('id','company_id','dato','titel','indhold','custom_template','relation','template','type','assign'));
                                
                                DB::table('skabeloner')
                                    ->where('titel','=',$id)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->update(array(
                                                'dato'=>@$getSkabelon_foredit->dato,
                                                'indhold'=>@$getSkabelon_foredit->indhold,
                                                'custom_template'=>@$getSkabelon_foredit->custom_template,
                                                'relation'=>@$getSkabelon_foredit->relation,
                                                'template'=>@$getSkabelon_foredit->template,                  
                                                'type'=>@$getSkabelon_foredit->type,
                                                'assign'=>@$getSkabelon_foredit->assign
                                                ));

                                DB::commit();
                            } 
                            catch (\Exception $e) 
                            {
                                DB::rollback();
                                // something went wrong
                            }

                            // die('Stop !!!!!!!!!!!!!!!!!!!!!!!!!!!');


                        }
                      // die('2222222222222222222222222222');  
                    
                    return Redirect::to('tilbud/tekstpopup/'.$id.'/E/'.@$input['foredit_id']);
                }
                else
                {
       
                    return Redirect::to('tilbud')->with('iframe',secure_url('/generate-pdf?X='.md5($fetchCompany->id).'&I='.$id))->with('message','Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.');
                }
                
                //return Redirect::to('member/tilbud')->with(array(
                //    'iframe' => URL::base().'/pdf-gen/dompdf/GeneratePDF2.php?X='.md5($fetchCompany->id).'&I='.$id.'',
                //    'message'=>'Vi arbejder på at generere dine PDF filer. Bemærk det kan tage op til 15 sekunder før de virker.',
                //    'tgh' => 'testing'
                //    )
                //);


                //}
        
        }
        catch(\Exception $e)
        {
            return "0__Exception__".$e->getMessage();
        }
    }

    public function updatedFloorCodeforEdit(Request $request)
    {
        $input = array();
        $input = @$request->post();
        $fetchCompany = array();
        $fetchCompany = $this->fetchCompany();
        $data = json_decode($input['data']);
        if(isset($input['data_type']) && $input['data_type'] == 'C')
        {
            try 
            {
                foreach($data as $i=>$d)
                {
                    if(!empty($i) &&  $i != 'lokaltid')
                    {
                        DB::table('tilbud_details')
                                ->where('row_key','=',@$i)
                                ->where('company_id','=',$fetchCompany->id)
                                ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                ->update(array(
                                                'floorcode' => @$d                  
                                                ));                    
                    }  
                }
                return '1__C';
            }
            catch(\Exception $e)
            {
                $myretval = "0__C__7__AJTC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                return $myretval;
                // Log::channel('custom')->critical('0__C__7__AjaxtilbudController__'.$e->getMessage());
                // return "0__C";
            }
        }
        else
        {
            try 
            {
                foreach($data as $i=>$d)
                {
                    if(!empty($i) &&  $i != 'lokaltid')
                    {
                        DB::table('tilbud_details_foredit')
                                ->where('foredit_id', '=', @$input['foredit_id'])
                                ->where('row_key','=',@$i)
                                ->where('tilbud_id','=',@$input['tilbud_id'])
                                ->where('company_id','=',$fetchCompany->id)
                                ->update(array(
                                                'floorcode' => @$d                  
                                                ));                    
                    }
                }
                return '1__E';
            }
            catch(\Exception $e)
            {
                $myretval = "0__E__8__AJTC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                return $myretval;
                // Log::channel('custom')->critical('0__E__8__AjaxtilbudController__'.$e->getMessage());
                // return "0__E";
            }
        }
                
    }
    
}

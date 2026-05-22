<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\TilbudController;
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

class AjaxtilbudController extends Controller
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

    public function savedLine(Request $request)
    {
        // return response('Hello World', 401);
        try 
        {
            $input = array();
            $input = @$request->post();
            // echo "<pre>";
            // print_r($input);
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
            $fetchCompany = $this->fetchCompany();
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


                if(isset($input['data']['kundeid']))
                {
                    $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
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
                // echo "Stoppppp 33333333333333333 <br><pre>";
                // print_r($skabelon);
                // echo "</pre>";
                // die();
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

                $check_lokaltid = DB::table('tilbud_details')
                                    ->where('tilbud_temp_id','=',$input['tilbud_id'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('row_key','=','lokaltid')
                                    ->orderby('id','DESC')
                                    ->count();
                if($check_lokaltid <= 0)
                {
                    $row_index = @$input['row_index'] +1;
                    if(isset($input['call']) && $input['call'] > 0)
                    {
                        DB::table('tilbud_details')->insert(array(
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
                        
                        DB::table('tilbud_details')->insert(array(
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
                // echo "Stoppppp 444444444444444 <br><pre>";
                // print_r($skabelon);
                // echo "</pre>";
                // die();

                if($input['tilbud_type'] == 'E')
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
                    DB::table('tilbud')->where('id','=',@$input['tilbud_id'])->update($tilbud_temp);
                    if(isset($input['update_skabeloner']) && $input['update_skabeloner'] == 1)
                    {
                        if(@$input['data']['old_template_selected'] != @$input['data']['new_template_selected'])
                        {
                            DB::table('skabeloner')->where('titel','=',@$input['tilbud_id'])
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
                    if(isset($input['data']['basisydelse3_detail']))
                    {
                        $tilbud_temp['basisydelse3_detail'] = @$input['data']['basisydelse3_detail'];
                    }
                    if($input['data']['kundeNewOrOld'] != "kundeOld")
                    {
                        $tilbud_temp_data = [];
                        $tilbud_temp_data = DB::table('tilbud_temp')
                                                ->where('id','=',@$input['tilbud_id'])
                                                ->where('company_id','=',$fetchCompany->id)
                                                ->first();
                        if(@$tilbud_temp_data->kundeid > 0)
                        {
                            DB::table('kunder_temp')
                                ->where('company_id','=',@$fetchCompany->id)
                                ->where('id','=',@$tilbud_temp_data->kundeid)
                                ->update(array(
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

                            $input['data']['kundeid'] = @$tilbud_temp_data->kundeid;

                        }
                        else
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
                        }
                        if(isset($input['data']["kontaktperson"]) && strlen($input['data']["kontaktperson"]) >= 1)
                        {
                            DB::table('kunder_kontaktperson_temp')
                            ->where('kunde_id','=',@$input['data']['kundeid'])
                            ->delete();
                            DB::table('kunder_kontaktperson_temp')->insert(array('kunde_id'=>@$input['data']['kundeid'],'mobiltelefon' =>'','navn'=>@$input['data']["kontaktperson"],'telefon'=>'','email'=>''));
                        }
                    }
                    if(isset($input['data']['kundeid']))
                    {
                        $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
                    }
                    DB::table('tilbud_temp')->where('id','=',@$input['tilbud_id'])->update($tilbud_temp);
                    if(isset($input['update_skabeloner']) && $input['update_skabeloner'] == 1)
                    {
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
                if(isset($input['row_key']))
                {
                    if(isset($input['call']) && $input['call'] > 0)
                    {
                        
                        DB::table('tilbud_details')
                            ->where('id','=',@$input['tdid'])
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
                        DB::table('tilbud_details')
                            ->where('id','=',@$input['tdid'])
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
                        $check_lokaltid = DB::table('tilbud_details')
                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('row_key','=','lokaltid')
                                    ->orderby('id','DESC')
                                    ->count();
                        
                        
                        if($check_lokaltid <= 0)
                        {
                            $get_lokaltid = DB::table('tilbud_details')
                                        ->where('tilbud_id','=',@$input['tilbud_id'])
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->where('row_key','<>','lokaltid')
                                        ->orderby('row_index','DESC')
                                        ->first();
                            
                            DB::table('tilbud_details')->insert(array(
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
                    else 
                    {
                        $check_lokaltid = DB::table('tilbud_details')
                                    ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->where('row_key','=','lokaltid')
                                    ->orderby('id','DESC')
                                    ->count();
                        
                        
                        if($check_lokaltid <= 0)
                        {
                            $get_lokaltid = DB::table('tilbud_details')
                                        ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->where('row_key','<>','lokaltid')
                                        ->orderby('row_index','DESC')
                                        ->first();
                            
                            DB::table('tilbud_details')->insert(array(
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
                 
                if($temp == 0 && $input['tilbud_type'] == 'E')
                {
                    if(isset($input['row_key']))
                    {
                        if(isset($input['call']) && $input['call'] > 0)
                        {
                            $check_lokaltid_key = DB::table('tilbud_details')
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
                                $tilbud_id = DB::table('tilbud_details')
                                        ->insertgetid(array(
                                                            'tilbud_id' => @$input['tilbud_id'],
                                                            'row_index' => @$input['row_index'],
                                                            'company_id' => $fetchCompany->id,
                                                            'row_key' => @$input['row_key'],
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

                                $check_lokaltid = DB::table('tilbud_details')
                                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=','lokaltid')
                                                    ->orderby('id','DESC')
                                                    ->count();
            
                                if($check_lokaltid <= 0)
                                { 
                                    $e_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details')->insert(array(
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
                                    DB::table('tilbud_details')
                                            ->where('tilbud_id','=',@$input['tilbud_id'])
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
                            $check_lokaltid_key = DB::table('tilbud_details')
                                                    ->where('tilbud_id','=',@$input['tilbud_id'])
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
                                $tilbud_id = DB::table('tilbud_details')
                                            ->insertgetid(array(
                                                                'tilbud_id' => @$input['tilbud_id'],
                                                                'row_index' => @$input['row_index'],
                                                                'company_id' => $fetchCompany->id,
                                                                'row_key' => @$input['row_key'],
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

                                $check_lokaltid = DB::table('tilbud_details')
                                                    ->where('tilbud_id','=',@$input['tilbud_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=','lokaltid')
                                                    ->orderby('id','DESC')
                                                    ->count();
            
                                if($check_lokaltid <= 0)
                                {
                                    $e_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details')->insert(array(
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
                                    DB::table('tilbud_details')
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
                            $check_lokaltid_key = DB::table('tilbud_details')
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
                                $tilbud_id = DB::table('tilbud_details')
                                        ->insertgetid(array(
                                                            'tilbud_temp_id' => @$input['tilbud_id'],
                                                            'row_index' => @$input['row_index'],
                                                            'company_id' => $fetchCompany->id,
                                                            'row_key' => @$input['row_key'],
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
                                $check_lokaltid = DB::table('tilbud_details')
                                                        ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                                        ->where('company_id','=',$fetchCompany->id)
                                                        ->where('row_key','=','lokaltid')
                                                        ->orderby('id','DESC')
                                                        ->count();
                
                                if($check_lokaltid <= 0)
                                {
                                    $c_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details')->insert(array(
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
                                    DB::table('tilbud_details')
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
                            $check_lokaltid_key = DB::table('tilbud_details')
                                                    ->where('tilbud_temp_id','=',@$input['tilbud_id'])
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
                                if($input['row_key'] == 'lokaltid')
                                {
                                    $input['row_index'] = 1500; 
                                }
                                $tilbud_id = DB::table('tilbud_details')
                                        ->insertgetid(array(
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
                                                            'sideskift' => @$input['sideskift']
                                                        ));
                                $check_lokaltid = DB::table('tilbud_details')
                                                    ->where('tilbud_temp_id','=',@$input['tilbud_id'])
                                                    ->where('company_id','=',$fetchCompany->id)
                                                    ->where('row_key','=','lokaltid')
                                                    ->orderby('id','DESC')
                                                    ->count();
                
                                if($check_lokaltid <= 0)
                                {
                                    $c_row_index = @$input['row_index'] + 1;
                                    DB::table('tilbud_details')->insert(array(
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
                                    DB::table('tilbud_details')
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

    // public function savedLine(Request $request)
    // {
    //     // return response('Hello World', 401);
    //     try 
    //     {
    //         $input = array();
    //         $input = @$request->post();
    //         $temp = 0;
    //         if(isset($input['kvm']))
    //         {
    //             $input['kvm'] = $this->cnv($input['kvm']);
    //         }

    //         if(isset($input['procent']))
    //         {
    //             $input['procent'] = $this->cnv($input['procent']);
    //         }
    //         $fetchCompany = $this->fetchCompany();
    //         if(isset($input['tilbud_id']) && $input['tilbud_id'] <= 0)
    //         {
                
    //             $txtLokalerId = array();
    //             $txtLokalerValue = array();
                
    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 foreach($input['data']['txtLokalerValue'] as $tlv)
    //                 {
    //                     $tlv_arr = array();
    //                     $tlv_arr = explode('::', $tlv);
    //                     $txtLokalerId[$tlv_arr[0]] = $tlv_arr[0];
    //                     $txtLokalerValue[$tlv_arr[0]] = $tlv_arr[1];
    //                 }
    //             }

    //             $txtLokalerId2 = array();
    //             $txtProgramCode = array();
    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {                    
    //                 foreach($input['data']['txtLokalerProgramCode'] as $tlv_pc)
    //                 {
    //                     $tlv_pc_arr = array();
    //                     $tlv_pc_arr = explode('::', $tlv_pc);
    //                     $txtLokalerId2[$tlv_pc_arr[0]] = $tlv_pc_arr[0];
    //                     $txtProgramCode[$tlv_pc_arr[0]] = $tlv_pc_arr[1];
    //                 }
    //             }

    //             $tilbud_number = $fetchCompany->tilbud_number+1;

    //             if($input['data']['kundeNewOrOld'] != "kundeOld")
    //             {
    //                 $input['data']['kundeid'] = DB::table('kunder_temp')->insertGetId(array(
    //                                                     'company_id' => $fetchCompany->id,
    //                                                     'navn' => @$input['data']["firma"],
    //                                                     'cvr' => @$input['data']["cvr"],
    //                                                     'adresse' => @$input['data']["adresse"],
    //                                                     'postnummer' => @$input['data']["postnummer"],
    //                                                     'by' => @$input['data']["by"],
    //                                                     'telefon' => @$input['data']["telefon"],
    //                                                     'email' => @$input['data']["email"],
    //                                                     'opretet_tid' => time(),
    //                                                     'seneste_aktivitet' => time(),
    //                                                     'deaktiveret' => 0,
    //                                                     'mobiltelefon' => '',
    //                                                     'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
    //                                                 ));
    //                 if(isset($input['data']["kontaktperson"]) && strlen($input['data']["kontaktperson"]) >= 1)
    //                 {
    //                     DB::table('kunder_kontaktperson_temp')->insert(array('kunde_id'=>@$input['data']['kundeid'],'mobiltelefon' =>'','navn'=>@$input['data']["kontaktperson"],'telefon'=>'','email'=>''));
    //                 }
    //             }

                
    //             $tilbud_temp = array();
    //             if(isset($fetchCompany->id))
    //             {
    //                 $tilbud_temp['company_id'] = @$fetchCompany->id;
    //             }
    //             if(isset($input['data']['kundeid']))
    //             {
    //                 $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
    //             }
    //             if(isset($input['data']["dato"]))
    //             {
    //                 $datoExplode = explode("-",@$input['data']["dato"]);
    //                 $tilbud_temp['tilbudOprettet'] = mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]);
    //                 $tilbud_temp['dato'] = @$input['data']['dato'];
    //             }
    //             $tilbud_temp['tilbudRettet'] = time();
    //             if(isset($input['data']["titel"]))
    //             {
    //                 $tilbud_temp['titel'] = @$input['data']["titel"];
    //             }
    //             if(isset($tilbud_number))
    //             {
    //                 $tilbud_temp['tilbud_number'] = $tilbud_number;
    //             }
    //             if(isset($input['data']['status']))
    //             {
    //                 $tilbud_temp['status'] = @$input['data']['status'];
    //             }
    //             if(isset($input['data']['kundeNewOrOld']))
    //             {
    //                 $tilbud_temp['kundeNewOrOld'] = @$input['data']['kundeNewOrOld'];
    //             }
    //             if(isset($input['data']['ren_hverdag']))
    //             {
    //                 $tilbud_temp['ren_hverdag'] = @$input['data']['ren_hverdag'];
    //             }
    //             if(isset($input['data']['timeloen']))
    //             {
    //                 $tilbud_temp['timeloen'] = @$input['data']['timeloen'];
    //             }
    //             if(isset($input['data']['materiale']))
    //             {
    //                 $tilbud_temp['materiale'] = @$input['data']['materiale'];
    //             }
    //             if(isset($input['data']['loentillaeg']))
    //             {
    //                 $tilbud_temp['loentillaeg'] = @$input['data']['loentillaeg'];
    //             }
    //             if(isset($input['data']['medarbjeder']))
    //             {
    //                 $tilbud_temp['medarbjeder'] = @$input['data']['medarbjeder'];
    //             }
    //             if(isset($input['data']['aften']))
    //             {
    //                 $tilbud_temp['aften'] = @$input['data']['aften'];
    //             }
    //             if(isset($input['data']['nat']))
    //             {
    //                 $tilbud_temp['nat'] = @$input['data']['nat'];
    //             }
    //             if(isset($input['data']['weekend']))
    //             {
    //                 $tilbud_temp['weekend'] = @$input['data']['weekend'];
    //             }
    //             if(isset($input['data']['lokaletypeValue']))
    //             {
    //                 $tilbud_temp['lokaletypeValue'] = @$input['data']['lokaletypeValue'];
    //             }
                
    //             if(isset($input['data']['extraAntalKvadratmeter']))
    //             {
    //                 $tilbud_temp['extraAntalKvadratmeter'] = @$input['data']['extraAntalKvadratmeter'];
    //             }
    //             if(isset($input['data']['extraKvadratmeterPris']))
    //             {
    //                 $tilbud_temp['extraKvadratmeterPris'] = @$input['data']['extraKvadratmeterPris'];
    //             }
    //             if(isset($input['data']['extraTidsforbrug']))
    //             {
    //                 $tilbud_temp['extraTidsforbrug'] = @$input['data']['extraTidsforbrug'];
    //             }
    //             if(isset($input['data']['extraTimepris']))
    //             {
    //                 $tilbud_temp['extraTimepris'] = @$input['data']['extraTimepris'];
    //             }
                
                
    //             if(isset($input['data']['extraHoved']))
    //             {
    //                 $tilbud_temp['extraHoved'] = @$input['data']['extraHoved'];
    //             }
    //             if(isset($input['data']['extraHovedNote']))
    //             {
    //                 $tilbud_temp['extraHovedNote'] = @$input['data']['extraHovedNote'];
    //             }

    //             if(isset($input['data']['extraKoersel']))
    //             {
    //                 $tilbud_temp['extraKoersel'] = @$input['data']['extraKoersel'];
    //             }
    //             if(isset($input['data']['extraKoerselNote']))
    //             {
    //                 $tilbud_temp['extraKoerselNote'] = @$input['data']['extraKoerselNote'];
    //             }
    //             if(isset($input['data']['extraRent']))
    //             {
    //                 $tilbud_temp['extraRent'] = @$input['data']['extraRent'];
    //             }
    //             if(isset($input['data']['extraRentNote']))
    //             {
    //                 $tilbud_temp['extraRentNote'] = @$input['data']['extraRentNote'];
    //             }
    //             if(isset($input['data']['extraOevrige']))
    //             {
    //                 $tilbud_temp['extraOevrige'] = @$input['data']['extraOevrige'];
    //             }
    //             if(isset($input['data']['extraOevrigeNote']))
    //             {
    //                 $tilbud_temp['extraOevrigeNote'] = @$input['data']['extraOevrigeNote'];
    //             }
    //             if(isset($input['data']['extraPeriod']))
    //             {
    //                 $tilbud_temp['extraPeriod'] = @$input['data']['extraPeriod'];
    //             }
    //             if(isset($input['data']['extraPeriodNote']))
    //             {
    //                 $tilbud_temp['extraPeriodNote'] = @$input['data']['extraPeriodNote'];
    //             }
    //             if(isset($input['data']['extraTime']))
    //             {
    //                 $tilbud_temp['extraTime'] = @$input['data']['extraTime'];
    //             }
    //             if(isset($input['data']['extraTimeNote']))
    //             {
    //                 $tilbud_temp['extraTimeNote'] = @$input['data']['extraTimeNote'];
    //             }
    //             if(isset($input['data']['extraWalking']))
    //             {
    //                 $tilbud_temp['extraWalking'] = @$input['data']['extraWalking'];
    //             }
    //             if(isset($input['data']['extraWalkingNote']))
    //             {
    //                 $tilbud_temp['extraWalkingNote'] = @$input['data']['extraWalkingNote'];
    //             }
    //             if(isset($input['data']['calculatedtimeHour']))
    //             {
    //                 $tilbud_temp['calculatedtimeHour'] = @$input['data']['calculatedtimeHour'];
    //             }
    //             if(isset($input['data']['calculatedtimeMin']))
    //             {
    //                 $tilbud_temp['calculatedtimeMin'] = @$input['data']['calculatedtimeMin'];
    //             }
    //             if(isset($input['data']['timeBonusAften']))
    //             {
    //                 $tilbud_temp['timeBonusAften'] = @$input['data']['timeBonusAften'];
    //             }
    //             if(isset($input['data']['timeBonusNat']))
    //             {
    //                 $tilbud_temp['timeBonusNat'] = @$input['data']['timeBonusNat'];
    //             }
    //             if(isset($input['data']['timeBonusWeekend']))
    //             {
    //                 $tilbud_temp['timeBonusWeekend'] = @$input['data']['timeBonusWeekend'];
    //             }
    //             if(isset($input['data']['calculatedprice']))
    //             {
    //                 $tilbud_temp['calculatedprice'] = @$input['data']['calculatedprice'];
    //             }
    //             if(isset($input['data']['skabelon']))
    //             {
    //                 $tilbud_temp['skabelon'] = @$input['data']['skabelon'];
    //             }
    //             if(isset($input['data']['dokumenterSorted']))
    //             {
    //                 $tilbud_temp['dokumenterSorted'] = @$input['data']['dokumenterSorted'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus'] = @$input['data']['dokumenterSorted_cus'];
    //             }
    //             if(isset($input['data']['old_template_selected']))
    //             {
    //                 $tilbud_temp['old_template_selected'] = @$input['data']['old_template_selected'];
    //             }
    //             if(isset($input['data']['new_template_selected']))
    //             {
    //                 $tilbud_temp['new_template_selected'] = @$input['data']['new_template_selected'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus_smp_new']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus_smp_new'] = @$input['data']['dokumenterSorted_cus_smp_new'];
    //             }
    //             if(isset($input['data']['priceNormal']))
    //             {
    //                 $tilbud_temp['priceNormal'] = @$input['data']['priceNormal'];
    //             }
    //             if(isset($input['data']['priceVindueIndvendige']))
    //             {
    //                 $tilbud_temp['priceVindueIndvendige'] = @$input['data']['priceVindueIndvendige'];
    //             }
    //             if(isset($input['data']['priceVindueUdvendige']))
    //             {
    //                 $tilbud_temp['priceVindueUdvendige'] = @$input['data']['priceVindueUdvendige'];
    //             }
    //             if(isset($input['data']['priceVindueInterne']))
    //             {
    //                 $tilbud_temp['priceVindueInterne'] = @$input['data']['priceVindueInterne'];
    //             }
    //             if(isset($input['data']['priceVindueAfrensning']))
    //             {
    //                 $tilbud_temp['priceVindueAfrensning'] = @$input['data']['priceVindueAfrensning'];
    //             }
    //             if(isset($input['data']['priceVindueAndet']))
    //             {
    //                 $tilbud_temp['priceVindueAndet'] = @$input['data']['priceVindueAndet'];
    //             }
    //             if(isset($input['data']['priceGulv']))
    //             {
    //                 $tilbud_temp['priceGulv'] = @$input['data']['priceGulv'];
    //             }
    //             if(isset($input['data']['submit']))
    //             {
    //                 $tilbud_temp['submit'] = @$input['data']['submit'];
    //             }
    //             if(isset($input['data']['extraVindueFortjeneste']))
    //             {
    //                 $tilbud_temp['extraVindueFortjeneste'] = @$input['data']['extraVindueFortjeneste'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendige']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendige'] = @$input['data']['extraVindueIndvendige'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendigecalculatedprice'] = @$input['data']['extraVindueIndvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendige']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendige'] = @$input['data']['extraVindueUdvendige'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendigecalculatedprice'] = @$input['data']['extraVindueUdvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueInterne']))
    //             {
    //                 $tilbud_temp['extraVindueInterne'] = @$input['data']['extraVindueInterne'];
    //             }
    //             if(isset($input['data']['extraVindueInternecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueInternecalculatedprice'] = @$input['data']['extraVindueInternecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensning']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensning'] = @$input['data']['extraVindueAfrensning'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensningcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensningcalculatedprice'] = @$input['data']['extraVindueAfrensningcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAndet']))
    //             {
    //                 $tilbud_temp['extraVindueAndet'] = @$input['data']['extraVindueAndet'];
    //             }
    //             if(isset($input['data']['extraVindueAndetcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAndetcalculatedprice'] = @$input['data']['extraVindueAndetcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraGulvPolish']))
    //             {
    //                 $tilbud_temp['extraGulvPolish'] = @$input['data']['extraGulvPolish'];
    //             }
    //             if(isset($input['data']['extraGulvOliering']))
    //             {
    //                 $tilbud_temp['extraGulvOliering'] = @$input['data']['extraGulvOliering'];
    //             }

    //             if(isset($input['data']['extraGulvOpskuring']))
    //             {
    //                 $tilbud_temp['extraGulvOpskuring'] = @$input['data']['extraGulvOpskuring'];
    //             }
    //             if(isset($input['data']['extraGulvPolering']))
    //             {
    //                 $tilbud_temp['extraGulvPolering'] = @$input['data']['extraGulvPolering'];
    //             }
    //             if(isset($input['data']['extraGulvAfrensning']))
    //             {
    //                 $tilbud_temp['extraGulvAfrensning'] = @$input['data']['extraGulvAfrensning'];
    //             }
    //             if(isset($input['data']['extraGulvFortjeneste']))
    //             {
    //                 $tilbud_temp['extraGulvFortjeneste'] = @$input['data']['extraGulvFortjeneste'];
    //             }
    //             if(isset($input['data']['calculatedpriceGulv']))
    //             {
    //                 $tilbud_temp['calculatedpriceGulv'] = @$input['data']['calculatedpriceGulv'];
    //             }
    //             if(isset($input['data']['need_lokalekode_val']))
    //             {
    //                 $tilbud_temp['need_lokalekode_val'] = @$input['data']['need_lokalekode_val'];
    //             }

    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 $tilbud_temp['txtLokalerId'] = json_encode(@$txtLokalerId);
    //                 $tilbud_temp['txtLokalerValue'] = json_encode(@$txtLokalerValue);
    //                 $tilbud_temp['defaultLokaleProcent'] = json_encode(@$txtLokalerValue);
    //             }

    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {
    //                 $tilbud_temp['txtLokalerId2'] = json_encode(@$txtLokalerId2);
    //                 $tilbud_temp['txtProgramCode'] = json_encode(@$txtProgramCode);
    //                 $tilbud_temp['defaultLokaleProgramCode'] = json_encode(@$txtProgramCode);
    //             }
                
    //             if(isset($input['data']['helligdagstillaeg']))
    //             {
    //                 $tilbud_temp['helligdagstillaeg'] = @$input['data']['helligdagstillaeg'];
    //             }

    //             if(isset($input['data']['extraHelligdagstillaeg']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaeg'] = @$input['data']['extraHelligdagstillaeg'];
    //             }
                
    //             if(isset($input['data']['extraHelligdagstillaegNote']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaegNote'] = @$input['data']['extraHelligdagstillaegNote'];
    //             }

    //             $indexregulering = '';
    //             if(isset($input['data']['indexreguleringPercentageArray']) && !empty($input['data']['indexreguleringPercentageArray']))
    //             {
    //                 $indexreguleringPercentage = $input['data']['indexreguleringPercentageArray'];
    //                 $indexreguleringTotal = $input['data']['indexreguleringTotalArray'];
    //                 $indexreguleringYear = $input['data']['indexreguleringYearArray'];
                    
                    
    //                 foreach($indexreguleringPercentage as $i_index=>$indexreguleringPercentage2)
    //                 {
    //                     if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
    //                     {
    //                         if($i_index != 0)
    //                         {
    //                             $indexregulering.= ',';
    //                         }
                            
    //                         $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                        
    //                         if(isset($indexreguleringPercentage[$i_index]))
    //                         {
    //                             $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
    //                         }

    //                         if(isset($indexreguleringTotal[$i_index]))
    //                         {
    //                             $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
    //                         }
    //                     }                
    //                 }

    //             }

    //             if(isset($indexregulering))
    //             {
    //                 $tilbud_temp['indexregulering'] = @$indexregulering;
    //             }

    //             if(isset($input['data']['block']))
    //             {
    //                 $tilbud_temp['hovedrengoring_type'] = @$input['data']['block'];
    //             }

    //             if(isset($tilbud_temp['hovedrengoring_type']) && $tilbud_temp['hovedrengoring_type'] == 1)
    //             {
    //                 if(isset($input['data']['extraAntalKvadratmeter']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraAntalKvadratmeter'];
    //                 }
    //                 if(isset($input['data']['extraKvadratmeterPris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraKvadratmeterPris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring1'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring1'];
    //                 }
    //             }
    //             else 
    //             {
    //                 if(isset($input['data']['extraTidsforbrug']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraTidsforbrug'];
    //                 }
    //                 if(isset($input['data']['extraTimepris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraTimepris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring2'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring2'];
    //                 }
    //             }
    //             $input['tilbud_id'] = DB::table('tilbud_temp')->insertgetid($tilbud_temp);

    //             if($input['data']['skabelon'] == "basis" || $input['data']['skabelon'] == "premium")
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('titel','=',$input['data']['skabelon'])
    //                                 ->where('company_id','=',0)
    //                                 ->orderby('id','ASC')
    //                                 ->first(array('id','indhold','custom_template','type'));
                    
    //                 $selected_template = $input['data']['skabelon'];
    //             }
    //             else 
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('id','=',$input['data']['skabelon'])
    //                                 ->orderby('id','DESC')
    //                                 ->first(array('id','indhold','titel','custom_template','type'));

    //                 $selected_template = $skabelon->titel;
    //             }
            
    //             DB::table('skabeloner_temp')->insert(array(
    //                 'company_id' => $fetchCompany->id,
    //                 'dato' => 0,
    //                 'titel' => $input['tilbud_id'],
    //                 'template' => $selected_template,
    //                 'custom_template'=>$skabelon->custom_template,
    //                 'type' => $skabelon->type,
    //                 'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
    //                 'indhold' => $skabelon->indhold,
    //                 'assign' => ''
    //             ));

    //             $check_lokaltid = DB::table('tilbud_details')
    //                                 ->where('tilbud_temp_id','=',$input['tilbud_id'])
    //                                 ->where('row_key','=','lokaltid')
    //                                 ->orderby('id','DESC')
    //                                 ->count();
    //             if($check_lokaltid <= 0)
    //             {
    //                 $row_index = @$input['row_index'] +1;
    //                 if(isset($input['call']) && $input['call'] > 0)
    //                 {
    //                     DB::table('tilbud_details')->insert(array(
    //                                                                 'tilbud_id' => 0,
    //                                                                 'tilbud_temp_id' => $input['tilbud_id'],
    //                                                                 'row_index' => $row_index,
    //                                                                 'row_key' => 'lokaltid',
    //                                                                 'lokalebetegnelse' => '',
    //                                                                 'lokalebetegnelse_trans'=>'',
    //                                                                 'lokaletype'=>'26',
    //                                                                 'kvm'=>'0.00',
    //                                                                 'hverdag'=>'31',
    //                                                                 'procent'=>'100.00',
    //                                                                 'floortype'=>NULL,
    //                                                                 'floorcode'=>'001',
    //                                                                 'bemaerkning'=>'',
    //                                                                 'bemaerkning_trans'=>'',
    //                                                                 'sideskift_val'=>'0',
    //                                                                 'sideskift'=>NULL,
    //                                                                 'lokalerDays' => ''
    //                                                             ));
    //                 }
    //                 else 
    //                 {
                        
    //                     DB::table('tilbud_details')->insert(array(
    //                                                                 'tilbud_id' => 0,
    //                                                                 'tilbud_temp_id' => $input['tilbud_id'],
    //                                                                 'row_index' => $row_index,
    //                                                                 'row_key' => 'lokaltid',
    //                                                                 'lokalebetegnelse' => '',
    //                                                                 'lokalebetegnelse_trans'=>'',
    //                                                                 'lokaletype'=>'26',
    //                                                                 'kvm'=>'0.00',
    //                                                                 'hverdag'=>'31',
    //                                                                 'procent'=>'100.00',
    //                                                                 'floortype'=>NULL,
    //                                                                 'floorcode'=>'001',
    //                                                                 'bemaerkning'=>'',
    //                                                                 'bemaerkning_trans'=>'',
    //                                                                 'sideskift_val'=>'0',
    //                                                                 'sideskift'=>NULL
    //                                                             ));
    //                 }
    //             }
    //             $temp = 1; 
    //             // return '0__3211';  
                  
    //         }
    //         else 
    //         {
                
    //             $txtLokalerId = array();
    //             $txtLokalerValue = array();
                
    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 foreach($input['data']['txtLokalerValue'] as $tlv)
    //                 {
    //                     $tlv_arr = array();
    //                     $tlv_arr = explode('::', $tlv);
    //                     $txtLokalerId[$tlv_arr[0]] = $tlv_arr[0];
    //                     $txtLokalerValue[$tlv_arr[0]] = $tlv_arr[1];
    //                 }
    //             }
                
    //             $txtLokalerId2 = array();
    //             $txtProgramCode = array();
    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {                    
    //                 foreach($input['data']['txtLokalerProgramCode'] as $tlv_pc)
    //                 {
    //                     $tlv_pc_arr = array();
    //                     $tlv_pc_arr = explode('::', $tlv_pc);
    //                     $txtLokalerId2[$tlv_pc_arr[0]] = $tlv_pc_arr[0];
    //                     $txtProgramCode[$tlv_pc_arr[0]] = $tlv_pc_arr[1];
    //                 }
    //             }
    //             $tilbud_temp = array();
    //             if(isset($fetchCompany->id))
    //             {
    //                 $tilbud_temp['company_id'] = @$fetchCompany->id;
    //             }
    //             if(isset($input['data']['kundeid']))
    //             {
    //                 $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
    //             }
    //             if(isset($input['data']["dato"]))
    //             {
    //                 $datoExplode = explode("-",@$input['data']["dato"]);
    //                 $tilbud_temp['tilbudOprettet'] = mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]);
    //                 $tilbud_temp['dato'] = @$input['data']['dato'];
    //             }
    //             $tilbud_temp['tilbudRettet'] = time();
    //             if(isset($input['data']["titel"]))
    //             {
    //                 $tilbud_temp['titel'] = @$input['data']["titel"];
    //             }
    //             if(isset($input['data']['status']))
    //             {
    //                 $tilbud_temp['status'] = @$input['data']['status'];
    //             }
    //             if(isset($input['data']['kundeNewOrOld']))
    //             {
    //                 $tilbud_temp['kundeNewOrOld'] = @$input['data']['kundeNewOrOld'];
    //             }
    //             if(isset($input['data']['ren_hverdag']))
    //             {
    //                 $tilbud_temp['ren_hverdag'] = @$input['data']['ren_hverdag'];
    //             }
    //             if(isset($input['data']['timeloen']))
    //             {
    //                 $tilbud_temp['timeloen'] = @$input['data']['timeloen'];
    //             }
    //             if(isset($input['data']['materiale']))
    //             {
    //                 $tilbud_temp['materiale'] = @$input['data']['materiale'];
    //             }
    //             if(isset($input['data']['loentillaeg']))
    //             {
    //                 $tilbud_temp['loentillaeg'] = @$input['data']['loentillaeg'];
    //             }
    //             if(isset($input['data']['medarbjeder']))
    //             {
    //                 $tilbud_temp['medarbjeder'] = @$input['data']['medarbjeder'];
    //             }
    //             if(isset($input['data']['aften']))
    //             {
    //                 $tilbud_temp['aften'] = @$input['data']['aften'];
    //             }
    //             if(isset($input['data']['nat']))
    //             {
    //                 $tilbud_temp['nat'] = @$input['data']['nat'];
    //             }
    //             if(isset($input['data']['weekend']))
    //             {
    //                 $tilbud_temp['weekend'] = @$input['data']['weekend'];
    //             }
    //             if(isset($input['data']['lokaletypeValue']))
    //             {
    //                 $tilbud_temp['lokaletypeValue'] = @$input['data']['lokaletypeValue'];
    //             }

                
    //             if(isset($input['data']['extraAntalKvadratmeter']))
    //             {
    //                 $tilbud_temp['extraAntalKvadratmeter'] = @$input['data']['extraAntalKvadratmeter'];
    //             }
    //             if(isset($input['data']['extraKvadratmeterPris']))
    //             {
    //                 $tilbud_temp['extraKvadratmeterPris'] = @$input['data']['extraKvadratmeterPris'];
    //             }
    //             if(isset($input['data']['extraTidsforbrug']))
    //             {
    //                 $tilbud_temp['extraTidsforbrug'] = @$input['data']['extraTidsforbrug'];
    //             }
    //             if(isset($input['data']['extraTimepris']))
    //             {
    //                 $tilbud_temp['extraTimepris'] = @$input['data']['extraTimepris'];
    //             }

    //             if(isset($input['data']['extraHoved']))
    //             {
    //                 $tilbud_temp['extraHoved'] = @$input['data']['extraHoved'];
    //             }
    //             if(isset($input['data']['extraHovedNote']))
    //             {
    //                 $tilbud_temp['extraHovedNote'] = @$input['data']['extraHovedNote'];
    //             }

    //             if(isset($input['data']['extraKoersel']))
    //             {
    //                 $tilbud_temp['extraKoersel'] = @$input['data']['extraKoersel'];
    //             }
    //             if(isset($input['data']['extraKoerselNote']))
    //             {
    //                 $tilbud_temp['extraKoerselNote'] = @$input['data']['extraKoerselNote'];
    //             }
    //             if(isset($input['data']['extraRent']))
    //             {
    //                 $tilbud_temp['extraRent'] = @$input['data']['extraRent'];
    //             }
    //             if(isset($input['data']['extraRentNote']))
    //             {
    //                 $tilbud_temp['extraRentNote'] = @$input['data']['extraRentNote'];
    //             }
    //             if(isset($input['data']['extraOevrige']))
    //             {
    //                 $tilbud_temp['extraOevrige'] = @$input['data']['extraOevrige'];
    //             }
    //             if(isset($input['data']['extraOevrigeNote']))
    //             {
    //                 $tilbud_temp['extraOevrigeNote'] = @$input['data']['extraOevrigeNote'];
    //             }
    //             if(isset($input['data']['extraPeriod']))
    //             {
    //                 $tilbud_temp['extraPeriod'] = @$input['data']['extraPeriod'];
    //             }
    //             if(isset($input['data']['extraPeriodNote']))
    //             {
    //                 $tilbud_temp['extraPeriodNote'] = @$input['data']['extraPeriodNote'];
    //             }
    //             if(isset($input['data']['extraTime']))
    //             {
    //                 $tilbud_temp['extraTime'] = @$input['data']['extraTime'];
    //             }
    //             if(isset($input['data']['extraTimeNote']))
    //             {
    //                 $tilbud_temp['extraTimeNote'] = @$input['data']['extraTimeNote'];
    //             }
    //             if(isset($input['data']['extraWalking']))
    //             {
    //                 $tilbud_temp['extraWalking'] = @$input['data']['extraWalking'];
    //             }
    //             if(isset($input['data']['extraWalkingNote']))
    //             {
    //                 $tilbud_temp['extraWalkingNote'] = @$input['data']['extraWalkingNote'];
    //             }
    //             if(isset($input['data']['calculatedtimeHour']))
    //             {
    //                 $tilbud_temp['calculatedtimeHour'] = @$input['data']['calculatedtimeHour'];
    //             }
    //             if(isset($input['data']['calculatedtimeMin']))
    //             {
    //                 $tilbud_temp['calculatedtimeMin'] = @$input['data']['calculatedtimeMin'];
    //             }
    //             if(isset($input['data']['timeBonusAften']))
    //             {
    //                 $tilbud_temp['timeBonusAften'] = @$input['data']['timeBonusAften'];
    //             }
    //             if(isset($input['data']['timeBonusNat']))
    //             {
    //                 $tilbud_temp['timeBonusNat'] = @$input['data']['timeBonusNat'];
    //             }
    //             if(isset($input['data']['timeBonusWeekend']))
    //             {
    //                 $tilbud_temp['timeBonusWeekend'] = @$input['data']['timeBonusWeekend'];
    //             }
    //             if(isset($input['data']['calculatedprice']))
    //             {
    //                 $tilbud_temp['calculatedprice'] = @$input['data']['calculatedprice'];
    //             }
    //             if(isset($input['data']['skabelon']))
    //             {
    //                 $tilbud_temp['skabelon'] = @$input['data']['skabelon'];
    //             }
    //             if(isset($input['data']['dokumenterSorted']))
    //             {
    //                 $tilbud_temp['dokumenterSorted'] = @$input['data']['dokumenterSorted'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus'] = @$input['data']['dokumenterSorted_cus'];
    //             }
    //             if(isset($input['data']['old_template_selected']))
    //             {
    //                 $tilbud_temp['old_template_selected'] = @$input['data']['old_template_selected'];
    //             }
    //             if(isset($input['data']['new_template_selected']))
    //             {
    //                 $tilbud_temp['new_template_selected'] = @$input['data']['new_template_selected'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus_smp_new']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus_smp_new'] = @$input['data']['dokumenterSorted_cus_smp_new'];
    //             }
    //             if(isset($input['data']['priceNormal']))
    //             {
    //                 $tilbud_temp['priceNormal'] = @$input['data']['priceNormal'];
    //             }
    //             if(isset($input['data']['priceVindueIndvendige']))
    //             {
    //                 $tilbud_temp['priceVindueIndvendige'] = @$input['data']['priceVindueIndvendige'];
    //             }
    //             if(isset($input['data']['priceVindueUdvendige']))
    //             {
    //                 $tilbud_temp['priceVindueUdvendige'] = @$input['data']['priceVindueUdvendige'];
    //             }
    //             if(isset($input['data']['priceVindueInterne']))
    //             {
    //                 $tilbud_temp['priceVindueInterne'] = @$input['data']['priceVindueInterne'];
    //             }
    //             if(isset($input['data']['priceVindueAfrensning']))
    //             {
    //                 $tilbud_temp['priceVindueAfrensning'] = @$input['data']['priceVindueAfrensning'];
    //             }
    //             if(isset($input['data']['priceVindueAndet']))
    //             {
    //                 $tilbud_temp['priceVindueAndet'] = @$input['data']['priceVindueAndet'];
    //             }
    //             if(isset($input['data']['priceGulv']))
    //             {
    //                 $tilbud_temp['priceGulv'] = @$input['data']['priceGulv'];
    //             }
    //             if(isset($input['data']['submit']))
    //             {
    //                 $tilbud_temp['submit'] = @$input['data']['submit'];
    //             }
    //             if(isset($input['data']['extraVindueFortjeneste']))
    //             {
    //                 $tilbud_temp['extraVindueFortjeneste'] = @$input['data']['extraVindueFortjeneste'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendige']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendige'] = @$input['data']['extraVindueIndvendige'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendigecalculatedprice'] = @$input['data']['extraVindueIndvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendige']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendige'] = @$input['data']['extraVindueUdvendige'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendigecalculatedprice'] = @$input['data']['extraVindueUdvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueInterne']))
    //             {
    //                 $tilbud_temp['extraVindueInterne'] = @$input['data']['extraVindueInterne'];
    //             }
    //             if(isset($input['data']['extraVindueInternecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueInternecalculatedprice'] = @$input['data']['extraVindueInternecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensning']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensning'] = @$input['data']['extraVindueAfrensning'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensningcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensningcalculatedprice'] = @$input['data']['extraVindueAfrensningcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAndet']))
    //             {
    //                 $tilbud_temp['extraVindueAndet'] = @$input['data']['extraVindueAndet'];
    //             }
    //             if(isset($input['data']['extraVindueAndetcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAndetcalculatedprice'] = @$input['data']['extraVindueAndetcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraGulvPolish']))
    //             {
    //                 $tilbud_temp['extraGulvPolish'] = @$input['data']['extraGulvPolish'];
    //             }
    //             if(isset($input['data']['extraGulvOliering']))
    //             {
    //                 $tilbud_temp['extraGulvOliering'] = @$input['data']['extraGulvOliering'];
    //             }

    //             if(isset($input['data']['extraGulvOpskuring']))
    //             {
    //                 $tilbud_temp['extraGulvOpskuring'] = @$input['data']['extraGulvOpskuring'];
    //             }
    //             if(isset($input['data']['extraGulvPolering']))
    //             {
    //                 $tilbud_temp['extraGulvPolering'] = @$input['data']['extraGulvPolering'];
    //             }
    //             if(isset($input['data']['extraGulvAfrensning']))
    //             {
    //                 $tilbud_temp['extraGulvAfrensning'] = @$input['data']['extraGulvAfrensning'];
    //             }
    //             if(isset($input['data']['extraGulvFortjeneste']))
    //             {
    //                 $tilbud_temp['extraGulvFortjeneste'] = @$input['data']['extraGulvFortjeneste'];
    //             }
    //             if(isset($input['data']['calculatedpriceGulv']))
    //             {
    //                 $tilbud_temp['calculatedpriceGulv'] = @$input['data']['calculatedpriceGulv'];
    //             }
    //             if(isset($input['data']['need_lokalekode_val']))
    //             {
    //                 $tilbud_temp['need_lokalekode_val'] = @$input['data']['need_lokalekode_val'];
    //             }

    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 $tilbud_temp['txtLokalerId'] = json_encode(@$txtLokalerId);
    //                 $tilbud_temp['txtLokalerValue'] = json_encode(@$txtLokalerValue);
    //                 $tilbud_temp['defaultLokaleProcent'] = json_encode(@$txtLokalerValue);
    //             }

    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {
    //                 $tilbud_temp['txtLokalerId2'] = json_encode(@$txtLokalerId2);
    //                 $tilbud_temp['txtProgramCode'] = json_encode(@$txtProgramCode);
    //                 $tilbud_temp['defaultLokaleProgramCode'] = json_encode(@$txtProgramCode);
    //             }
                
    //             if(isset($input['data']['helligdagstillaeg']))
    //             {
    //                 $tilbud_temp['helligdagstillaeg'] = @$input['data']['helligdagstillaeg'];
    //             }

    //             if(isset($input['data']['extraHelligdagstillaeg']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaeg'] = @$input['data']['extraHelligdagstillaeg'];
    //             }
                
    //             if(isset($input['data']['extraHelligdagstillaegNote']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaegNote'] = @$input['data']['extraHelligdagstillaegNote'];
    //             }

    //             $indexregulering = '';
    //             if(isset($input['data']['indexreguleringPercentageArray']) && !empty($input['data']['indexreguleringPercentageArray']))
    //             {
    //                 $indexreguleringPercentage = $input['data']['indexreguleringPercentageArray'];
    //                 $indexreguleringTotal = $input['data']['indexreguleringTotalArray'];
    //                 $indexreguleringYear = $input['data']['indexreguleringYearArray'];
                    
                    
    //                 foreach($indexreguleringPercentage as $i_index=>$indexreguleringPercentage2)
    //                 {
    //                     if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
    //                     {
    //                         if($i_index != 0)
    //                         {
    //                             $indexregulering.= ',';
    //                         }
                            
    //                         $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                        
    //                         if(isset($indexreguleringPercentage[$i_index]))
    //                         {
    //                             $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
    //                         }

    //                         if(isset($indexreguleringTotal[$i_index]))
    //                         {
    //                             $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
    //                         }
    //                     }                
    //                 }

    //             }

    //             if(isset($indexregulering))
    //             {
    //                 $tilbud_temp['indexregulering'] = @$indexregulering;
    //             }

    //             if(isset($input['data']['block']))
    //             {
    //                 $tilbud_temp['hovedrengoring_type'] = @$input['data']['block'];
    //             }

    //             if(isset($tilbud_temp['hovedrengoring_type']) && $tilbud_temp['hovedrengoring_type'] == 1)
    //             {
    //                 if(isset($input['data']['extraAntalKvadratmeter']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraAntalKvadratmeter'];
    //                 }
    //                 if(isset($input['data']['extraKvadratmeterPris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraKvadratmeterPris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring1'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring1'];
    //                 }
    //             }
    //             else 
    //             {
    //                 if(isset($input['data']['extraTidsforbrug']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraTidsforbrug'];
    //                 }
    //                 if(isset($input['data']['extraTimepris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraTimepris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring2'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring2'];
    //                 }
    //             }

    //             if($input['data']['skabelon'] == "basis" || $input['data']['skabelon'] == "premium")
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('titel','=',$input['data']['skabelon'])
    //                                 ->where('company_id','=',0)
    //                                 ->orderby('id','ASC')
    //                                 ->first(array('id','indhold','custom_template','type'));
                    
    //                 $selected_template = $input['data']['skabelon'];
    //             }
    //             else 
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('id','=',$input['data']['skabelon'])
    //                                 ->orderby('id','DESC')
    //                                 ->first(array('id','indhold','titel','custom_template','type'));

    //                 $selected_template = $skabelon->titel;
    //             }

    //             if($input['tilbud_type'] == 'E')
    //             {
    //                 DB::table('tilbud')->where('id','=',@$input['tilbud_id'])->update($tilbud_temp);
    //                 if(isset($input['update_skabeloner']) && $input['update_skabeloner'] == 1)
    //                 {
    //                     if(@$input['data']['old_template_selected'] != @$input['data']['new_template_selected'])
    //                     {
    //                         DB::table('skabeloner')->where('titel','=',@$input['tilbud_id'])
    //                                                 ->update(array(
    //                                                                 'company_id' => @$fetchCompany->id,
    //                                                                 'dato' => 0,
    //                                                                 'titel' => @$input['tilbud_id'],
    //                                                                 'template' => @$selected_template,
    //                                                                 'custom_template'=> @$skabelon->custom_template,
    //                                                                 'type' => @$skabelon->type,
    //                                                                 'relation'=> (!empty(@$skabelon->custom_template)) ? @$skabelon->custom_template : 0,
    //                                                                 'indhold' => @$skabelon->indhold,
    //                                                                 'assign' => ''
    //                                                             ));
    //                     }
    //                 }
    //             }
    //             else 
    //             {
    //                 DB::table('tilbud_temp')->where('id','=',@$input['tilbud_id'])->update($tilbud_temp);
    //                 if(isset($input['update_skabeloner']) && $input['update_skabeloner'] == 1)
    //                 {
    //                     DB::table('skabeloner_temp')->where('titel','=',@$input['tilbud_id'])
    //                                                 ->update(array(
    //                                                                 'company_id' => @$fetchCompany->id,
    //                                                                 'dato' => 0,
    //                                                                 'titel' => @$input['tilbud_id'],
    //                                                                 'template' => @$selected_template,
    //                                                                 'custom_template'=> @$skabelon->custom_template,
    //                                                                 'type' => @$skabelon->type,
    //                                                                 'relation'=> (!empty(@$skabelon->custom_template)) ? @$skabelon->custom_template : 0,
    //                                                                 'indhold' => @$skabelon->indhold,
    //                                                                 'assign' => ''
    //                                                             ));
    //                 }
    //             }
    //             $temp = 0; 
    //             // die('Stop___111');
    //         }

    //         if(isset($input['tdid']) && $input['tdid'] > 0 )
    //         {
    //             if(isset($input['row_key']))
    //             {
    //                 if(isset($input['call']) && $input['call'] > 0)
    //                 {
                        
    //                     DB::table('tilbud_details')
    //                         ->where('id','=',@$input['tdid'])
    //                         ->update(array(
    //                             'row_key' => @$input['row_key'],
    //                             'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                             'lokalebetegnelse_trans'	=> @$input['lokalebetegnelse_trans'],
    //                             'lokaletype' => @$input['lokaletype'],
    //                             'kvm' => @$input['kvm'],
    //                             'hverdag' => @$input['hverdag'],
    //                             'procent' => @$input['procent'],
    //                             'floortype' => @$input['floortype'],
    //                             'floorcode' => @$input['floorcode'],
    //                             'bemaerkning' => (string)@$input['bemaerkning'],
    //                             'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
    //                             'sideskift_val' => @$input['sideskift_val'],
    //                             'sideskift' => @$input['sideskift'],
    //                             'lokalerDays' => ''
    //                         ));

    //                 }
    //                 else 
    //                 {
    //                     DB::table('tilbud_details')
    //                         ->where('id','=',@$input['tdid'])
    //                         ->update(array(
    //                             'row_key' => @$input['row_key'],
    //                             'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                             'lokalebetegnelse_trans'	=> @$input['lokalebetegnelse_trans'],
    //                             'lokaletype' => @$input['lokaletype'],
    //                             'kvm' => @$input['kvm'],
    //                             'hverdag' => @$input['hverdag'],
    //                             'procent' => @$input['procent'],
    //                             'floortype' => @$input['floortype'],
    //                             'floorcode' => @$input['floorcode'],
    //                             'bemaerkning' => (string)@$input['bemaerkning'],
    //                             'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
    //                             'sideskift_val' => @$input['sideskift_val'],
    //                             'sideskift' => @$input['sideskift'],
    //                             'lokalerDays' => ''
    //                         ));
    //                 }

    //                 if($temp == 0 && $input['tilbud_type'] == 'E')
    //                 {
    //                     $check_lokaltid = DB::table('tilbud_details')
    //                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                 ->where('row_key','=','lokaltid')
    //                                 ->orderby('id','DESC')
    //                                 ->count();
                        
                        
    //                     if($check_lokaltid <= 0)
    //                     {
    //                         $get_lokaltid = DB::table('tilbud_details')
    //                                     ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                     ->where('row_key','<>','lokaltid')
    //                                     ->orderby('row_index','DESC')
    //                                     ->first();
                            
    //                         DB::table('tilbud_details')->insert(array(
    //                             'tilbud_id' => $input['tilbud_id'],
    //                             'tilbud_temp_id' => 0,
    //                             'row_index' => $get_lokaltid->row_index+1,
    //                             'row_key' => 'lokaltid',
    //                             'lokalebetegnelse' => '',
    //                             'lokalebetegnelse_trans'=>'',
    //                             'lokaletype'=>'26',
    //                             'kvm'=>'0.00',
    //                             'hverdag'=>'31',
    //                             'procent'=>'100.00',
    //                             'floortype'=>NULL,
    //                             'floorcode'=>'001',
    //                             'bemaerkning'=>'',
    //                             'bemaerkning_trans'=>'',
    //                             'sideskift_val'=>'0',
    //                             'sideskift'=>NULL,
    //                             'lokalerDays' => ''
    //                         ));

    //                     }
    //                 }
    //                 else 
    //                 {
    //                     $check_lokaltid = DB::table('tilbud_details')
    //                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                 ->where('row_key','=','lokaltid')
    //                                 ->orderby('id','DESC')
    //                                 ->count();
                        
                        
    //                     if($check_lokaltid <= 0)
    //                     {
    //                         $get_lokaltid = DB::table('tilbud_details')
    //                                     ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                     ->where('row_key','<>','lokaltid')
    //                                     ->orderby('row_index','DESC')
    //                                     ->first();
                            
    //                         DB::table('tilbud_details')->insert(array(
    //                             'tilbud_id' => $input['tilbud_id'],
    //                             'tilbud_temp_id' => 0,
    //                             'row_index' => $get_lokaltid->row_index+1,
    //                             'row_key' => 'lokaltid',
    //                             'lokalebetegnelse' => '',
    //                             'lokalebetegnelse_trans'=>'',
    //                             'lokaletype'=>'26',
    //                             'kvm'=>'0.00',
    //                             'hverdag'=>'31',
    //                             'procent'=>'100.00',
    //                             'floortype'=>NULL,
    //                             'floorcode'=>'001',
    //                             'bemaerkning'=>'',
    //                             'bemaerkning_trans'=>'',
    //                             'sideskift_val'=>'0',
    //                             'sideskift'=>NULL,
    //                             'lokalerDays' => ''
    //                         ));

    //                     }
    //                 }
    //             }
    //             return "1__".@$input['tdid']."__edit__".$input['tilbud_id'];
            

    //         }
    //         else 
    //         {
                 
    //             if($temp == 0 && $input['tilbud_type'] == 'E')
    //             {
    //                 if(isset($input['row_key']))
    //                 {
    //                     if(isset($input['call']) && $input['call'] > 0)
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                     ->insertgetid(array(
    //                                                         'tilbud_id' => @$input['tilbud_id'],
    //                                                         'row_index' => @$input['row_index'],
    //                                                         'row_key' => @$input['row_key'],
    //                                                         'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                         'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                         'lokaletype' => @$input['lokaletype'],
    //                                                         'kvm' => @$input['kvm'],
    //                                                         'hverdag' => @$input['hverdag'],
    //                                                         'procent' => @$input['procent'],
    //                                                         'floortype' => @$input['floortype'],
    //                                                         'floorcode' => @$input['floorcode'],
    //                                                         'bemaerkning' => (string)@$input['bemaerkning'],
    //                                                         'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
    //                                                         'sideskift_val' => @$input['sideskift_val'],
    //                                                         'sideskift' => @$input['sideskift'],
    //                                                         'lokalerDays' => ''
    //                                                     ));

    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=','lokaltid')
    //                                                 ->orderby('id','DESC')
    //                                                 ->count();
            
    //                             if($check_lokaltid <= 0)
    //                             { 
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => $input['tilbud_id'],
    //                                                                             'tilbud_temp_id' => 0,
    //                                                                             'row_index' => $e_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));
    //                             }
    //                             else 
    //                             {
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                         ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                         ->where('row_key','=','lokaltid')
    //                                         ->update(array(
    //                                             'row_index' => $e_row_index,
    //                                             'lokalerDays' => ''
    //                                         ));    
    //                             }
    //                         }
    //                         return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 4444444444444';
    //                     }
    //                     else 
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {                            
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                         ->insertgetid(array(
    //                                                             'tilbud_id' => @$input['tilbud_id'],
    //                                                             'row_index' => @$input['row_index'],
    //                                                             'row_key' => @$input['row_key'],
    //                                                             'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                             'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                             'lokaletype' => @$input['lokaletype'],
    //                                                             'kvm' => @$input['kvm'],
    //                                                             'hverdag' => @$input['hverdag'],
    //                                                             'procent' => @$input['procent'],
    //                                                             'floortype' => @$input['floortype'],
    //                                                             'floorcode' => @$input['floorcode'],
    //                                                             'bemaerkning' => (string)@$input['bemaerkning'],
    //                                                             'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
    //                                                             'sideskift_val' => @$input['sideskift_val'],
    //                                                             'sideskift' => @$input['sideskift']
    //                                                         ));

    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=','lokaltid')
    //                                                 ->orderby('id','DESC')
    //                                                 ->count();
            
    //                             if($check_lokaltid <= 0)
    //                             {
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => @$input['tilbud_id'],
    //                                                                             'tilbud_temp_id' => 0,
    //                                                                             'row_index' => $e_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));

    //                             }
    //                             else 
    //                             {
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                         ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                         ->where('row_key','=','lokaltid')
    //                                         ->update(array(
    //                                             'row_index' => $e_row_index
    //                                         ));   
    //                             }
    //                         }
    //                         return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 33333333';
    //                     }
    //                     return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 111111';
    //                 }
    //                 return "1__".$input['tilbud_id']."__add__".$input['tilbud_id'].'__T am here 2222222';
    //             }
    //             else 
    //             {
    //                 if(isset($input['row_key']))
    //                 {
    //                     if(isset($input['call']) && $input['call'] > 0)
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                     ->insertgetid(array(
    //                                                         'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                         'row_index' => @$input['row_index'],
    //                                                         'row_key' => @$input['row_key'],
    //                                                         'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                         'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                         'lokaletype' => @$input['lokaletype'],
    //                                                         'kvm' => @$input['kvm'],
    //                                                         'hverdag' => @$input['hverdag'],
    //                                                         'procent' => @$input['procent'],
    //                                                         'floortype' => @$input['floortype'],
    //                                                         'floorcode' => @$input['floorcode'],
    //                                                         'bemaerkning' => (string)@$input['bemaerkning'],
    //                                                         'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
    //                                                         'sideskift_val' => @$input['sideskift_val'],
    //                                                         'sideskift' => @$input['sideskift'],
    //                                                         'lokalerDays' => ''
    //                                                     ));
    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                     ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                     ->where('row_key','=','lokaltid')
    //                                                     ->orderby('id','DESC')
    //                                                     ->count();
                
    //                             if($check_lokaltid <= 0)
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => 0,
    //                                                                             'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                                             'row_index' => $c_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));
    //                             }
    //                             else 
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                         ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                         ->where('row_key','=','lokaltid')
    //                                         ->update(array(
    //                                             'row_index' => $c_row_index,
    //                                             'lokalerDays' => ''
    //                                         ));
    //                             }
    //                         }
    //                     }
    //                     else 
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                     ->insertgetid(array(
    //                                                         'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                         'row_index' => @$input['row_index'],
    //                                                         'row_key' => @$input['row_key'],
    //                                                         'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                         'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                         'lokaletype' => @$input['lokaletype'],
    //                                                         'kvm' => @$input['kvm'],
    //                                                         'hverdag' => @$input['hverdag'],
    //                                                         'procent' => @$input['procent'],
    //                                                         'floortype' => @$input['floortype'],
    //                                                         'floorcode' => @$input['floorcode'],
    //                                                         'bemaerkning' => (string)@$input['bemaerkning'],
    //                                                         'bemaerkning_trans' => (string)@$input['bemaerkning_trans'],
    //                                                         'sideskift_val' => @$input['sideskift_val'],
    //                                                         'sideskift' => @$input['sideskift']
    //                                                     ));
    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=','lokaltid')
    //                                                 ->orderby('id','DESC')
    //                                                 ->count();
                
    //                             if($check_lokaltid <= 0)
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => 0,
    //                                                                             'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                                             'row_index' => $c_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));

    //                             }
    //                             else 
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                     ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                     ->where('row_key','=','lokaltid')
    //                                     ->update(array(
    //                                             'row_index' => $c_row_index
    //                                         ));    
    //                             }

    //                         }
    //                     }
                        
    //                     return "1__".$tilbud_id."__add__".$input['tilbud_id'];
    //                 }
    //                 return "1__".$input['tilbud_id']."__add__".$input['tilbud_id'];
    //             }  
                            
    //         }
    //     } 
    //     catch(\Exception $e)
    //     {
    //         return '0__Exception__'.$e->getMessage();
    //     }
    
    // }
    // Hide this function on dated: 05-08-2022 because it is taking too much time 
    // public function savedLine(Request $request)
    // {
    //     $input = array();
    //     $input = @$request->post();
    //     // echo "<pre>";
    //     // print_r($input);
    //     // echo "</pre>";
    //     // die();
    //     $temp = 0;
    //     if(isset($input['kvm']))
    //     {
    //         $input['kvm'] = $this->cnv($input['kvm']);
    //     }
    //     $fetchCompany = $this->fetchCompany();
    //     if(isset($input['tilbud_id']) && $input['tilbud_id'] <= 0)
    //     {
    //         try 
    //         {
    //             $txtLokalerId = array();
    //             $txtLokalerValue = array();
                
    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 foreach($input['data']['txtLokalerValue'] as $tlv)
    //                 {
    //                     $tlv_arr = array();
    //                     $tlv_arr = explode('::', $tlv);
    //                     $txtLokalerId[$tlv_arr[0]] = $tlv_arr[0];
    //                     $txtLokalerValue[$tlv_arr[0]] = $tlv_arr[1];
    //                 }
    //             }

    //             $txtLokalerId2 = array();
    //             $txtProgramCode = array();
    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {                    
    //                 foreach($input['data']['txtLokalerProgramCode'] as $tlv_pc)
    //                 {
    //                     $tlv_pc_arr = array();
    //                     $tlv_pc_arr = explode('::', $tlv_pc);
    //                     $txtLokalerId2[$tlv_pc_arr[0]] = $tlv_pc_arr[0];
    //                     $txtProgramCode[$tlv_pc_arr[0]] = $tlv_pc_arr[1];
    //                 }
    //             }

    //             $tilbud_number = $fetchCompany->tilbud_number+1;

    //             if($input['data']['kundeNewOrOld'] != "kundeOld")
    //             {
    //                 $input['data']['kundeid'] = DB::table('kunder_temp')->insertGetId(array(
    //                                                     'company_id' => $fetchCompany->id,
    //                                                     'navn' => @$input['data']["firma"],
    //                                                     'cvr' => @$input['data']["cvr"],
    //                                                     'adresse' => @$input['data']["adresse"],
    //                                                     'postnummer' => @$input['data']["postnummer"],
    //                                                     'by' => @$input['data']["by"],
    //                                                     'telefon' => @$input['data']["telefon"],
    //                                                     'email' => @$input['data']["email"],
    //                                                     'opretet_tid' => time(),
    //                                                     'seneste_aktivitet' => time(),
    //                                                     'deaktiveret' => 0,
    //                                                     'mobiltelefon' => '',
    //                                                     'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
    //                                                 ));
    //                 if(isset($input['data']["kontaktperson"]) && strlen($input['data']["kontaktperson"]) >= 1)
    //                 {
    //                     DB::table('kunder_kontaktperson_temp')->insert(array('kunde_id'=>@$input['data']['kundeid'],'mobiltelefon' =>'','navn'=>@$input['data']["kontaktperson"],'telefon'=>'','email'=>''));
    //                 }
    //             }

                
    //             $tilbud_temp = array();
    //             if(isset($fetchCompany->id))
    //             {
    //                 $tilbud_temp['company_id'] = @$fetchCompany->id;
    //             }
    //             if(isset($input['data']['kundeid']))
    //             {
    //                 $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
    //             }
    //             if(isset($input['data']["dato"]))
    //             {
    //                 $datoExplode = explode("-",@$input['data']["dato"]);
    //                 $tilbud_temp['tilbudOprettet'] = mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]);
    //                 $tilbud_temp['dato'] = @$input['data']['dato'];
    //             }
    //             $tilbud_temp['tilbudRettet'] = time();
    //             if(isset($input['data']["titel"]))
    //             {
    //                 $tilbud_temp['titel'] = @$input['data']["titel"];
    //             }
    //             if(isset($tilbud_number))
    //             {
    //                 $tilbud_temp['tilbud_number'] = $tilbud_number;
    //             }
    //             if(isset($input['data']['status']))
    //             {
    //                 $tilbud_temp['status'] = @$input['data']['status'];
    //             }
    //             if(isset($input['data']['kundeNewOrOld']))
    //             {
    //                 $tilbud_temp['kundeNewOrOld'] = @$input['data']['kundeNewOrOld'];
    //             }
    //             if(isset($input['data']['ren_hverdag']))
    //             {
    //                 $tilbud_temp['ren_hverdag'] = @$input['data']['ren_hverdag'];
    //             }
    //             if(isset($input['data']['timeloen']))
    //             {
    //                 $tilbud_temp['timeloen'] = @$input['data']['timeloen'];
    //             }
    //             if(isset($input['data']['materiale']))
    //             {
    //                 $tilbud_temp['materiale'] = @$input['data']['materiale'];
    //             }
    //             if(isset($input['data']['loentillaeg']))
    //             {
    //                 $tilbud_temp['loentillaeg'] = @$input['data']['loentillaeg'];
    //             }
    //             if(isset($input['data']['medarbjeder']))
    //             {
    //                 $tilbud_temp['medarbjeder'] = @$input['data']['medarbjeder'];
    //             }
    //             if(isset($input['data']['aften']))
    //             {
    //                 $tilbud_temp['aften'] = @$input['data']['aften'];
    //             }
    //             if(isset($input['data']['nat']))
    //             {
    //                 $tilbud_temp['nat'] = @$input['data']['nat'];
    //             }
    //             if(isset($input['data']['weekend']))
    //             {
    //                 $tilbud_temp['weekend'] = @$input['data']['weekend'];
    //             }
    //             if(isset($input['data']['lokaletypeValue']))
    //             {
    //                 $tilbud_temp['lokaletypeValue'] = @$input['data']['lokaletypeValue'];
    //             }
                
    //             if(isset($input['data']['extraAntalKvadratmeter']))
    //             {
    //                 $tilbud_temp['extraAntalKvadratmeter'] = @$input['data']['extraAntalKvadratmeter'];
    //             }
    //             if(isset($input['data']['extraKvadratmeterPris']))
    //             {
    //                 $tilbud_temp['extraKvadratmeterPris'] = @$input['data']['extraKvadratmeterPris'];
    //             }
    //             if(isset($input['data']['extraTidsforbrug']))
    //             {
    //                 $tilbud_temp['extraTidsforbrug'] = @$input['data']['extraTidsforbrug'];
    //             }
    //             if(isset($input['data']['extraTimepris']))
    //             {
    //                 $tilbud_temp['extraTimepris'] = @$input['data']['extraTimepris'];
    //             }
                
                
    //             if(isset($input['data']['extraHoved']))
    //             {
    //                 $tilbud_temp['extraHoved'] = @$input['data']['extraHoved'];
    //             }
    //             if(isset($input['data']['extraHovedNote']))
    //             {
    //                 $tilbud_temp['extraHovedNote'] = @$input['data']['extraHovedNote'];
    //             }

    //             if(isset($input['data']['extraKoersel']))
    //             {
    //                 $tilbud_temp['extraKoersel'] = @$input['data']['extraKoersel'];
    //             }
    //             if(isset($input['data']['extraKoerselNote']))
    //             {
    //                 $tilbud_temp['extraKoerselNote'] = @$input['data']['extraKoerselNote'];
    //             }
    //             if(isset($input['data']['extraRent']))
    //             {
    //                 $tilbud_temp['extraRent'] = @$input['data']['extraRent'];
    //             }
    //             if(isset($input['data']['extraRentNote']))
    //             {
    //                 $tilbud_temp['extraRentNote'] = @$input['data']['extraRentNote'];
    //             }
    //             if(isset($input['data']['extraOevrige']))
    //             {
    //                 $tilbud_temp['extraOevrige'] = @$input['data']['extraOevrige'];
    //             }
    //             if(isset($input['data']['extraOevrigeNote']))
    //             {
    //                 $tilbud_temp['extraOevrigeNote'] = @$input['data']['extraOevrigeNote'];
    //             }
    //             if(isset($input['data']['extraPeriod']))
    //             {
    //                 $tilbud_temp['extraPeriod'] = @$input['data']['extraPeriod'];
    //             }
    //             if(isset($input['data']['extraPeriodNote']))
    //             {
    //                 $tilbud_temp['extraPeriodNote'] = @$input['data']['extraPeriodNote'];
    //             }
    //             if(isset($input['data']['extraTime']))
    //             {
    //                 $tilbud_temp['extraTime'] = @$input['data']['extraTime'];
    //             }
    //             if(isset($input['data']['extraTimeNote']))
    //             {
    //                 $tilbud_temp['extraTimeNote'] = @$input['data']['extraTimeNote'];
    //             }
    //             if(isset($input['data']['extraWalking']))
    //             {
    //                 $tilbud_temp['extraWalking'] = @$input['data']['extraWalking'];
    //             }
    //             if(isset($input['data']['extraWalkingNote']))
    //             {
    //                 $tilbud_temp['extraWalkingNote'] = @$input['data']['extraWalkingNote'];
    //             }
    //             if(isset($input['data']['calculatedtimeHour']))
    //             {
    //                 $tilbud_temp['calculatedtimeHour'] = @$input['data']['calculatedtimeHour'];
    //             }
    //             if(isset($input['data']['calculatedtimeMin']))
    //             {
    //                 $tilbud_temp['calculatedtimeMin'] = @$input['data']['calculatedtimeMin'];
    //             }
    //             if(isset($input['data']['timeBonusAften']))
    //             {
    //                 $tilbud_temp['timeBonusAften'] = @$input['data']['timeBonusAften'];
    //             }
    //             if(isset($input['data']['timeBonusNat']))
    //             {
    //                 $tilbud_temp['timeBonusNat'] = @$input['data']['timeBonusNat'];
    //             }
    //             if(isset($input['data']['timeBonusWeekend']))
    //             {
    //                 $tilbud_temp['timeBonusWeekend'] = @$input['data']['timeBonusWeekend'];
    //             }
    //             if(isset($input['data']['calculatedprice']))
    //             {
    //                 $tilbud_temp['calculatedprice'] = @$input['data']['calculatedprice'];
    //             }
    //             if(isset($input['data']['skabelon']))
    //             {
    //                 $tilbud_temp['skabelon'] = @$input['data']['skabelon'];
    //             }
    //             if(isset($input['data']['dokumenterSorted']))
    //             {
    //                 $tilbud_temp['dokumenterSorted'] = @$input['data']['dokumenterSorted'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus'] = @$input['data']['dokumenterSorted_cus'];
    //             }
    //             if(isset($input['data']['old_template_selected']))
    //             {
    //                 $tilbud_temp['old_template_selected'] = @$input['data']['old_template_selected'];
    //             }
    //             if(isset($input['data']['new_template_selected']))
    //             {
    //                 $tilbud_temp['new_template_selected'] = @$input['data']['new_template_selected'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus_smp_new']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus_smp_new'] = @$input['data']['dokumenterSorted_cus_smp_new'];
    //             }
    //             if(isset($input['data']['priceNormal']))
    //             {
    //                 $tilbud_temp['priceNormal'] = @$input['data']['priceNormal'];
    //             }
    //             if(isset($input['data']['priceVindueIndvendige']))
    //             {
    //                 $tilbud_temp['priceVindueIndvendige'] = @$input['data']['priceVindueIndvendige'];
    //             }
    //             if(isset($input['data']['priceVindueUdvendige']))
    //             {
    //                 $tilbud_temp['priceVindueUdvendige'] = @$input['data']['priceVindueUdvendige'];
    //             }
    //             if(isset($input['data']['priceVindueInterne']))
    //             {
    //                 $tilbud_temp['priceVindueInterne'] = @$input['data']['priceVindueInterne'];
    //             }
    //             if(isset($input['data']['priceVindueAfrensning']))
    //             {
    //                 $tilbud_temp['priceVindueAfrensning'] = @$input['data']['priceVindueAfrensning'];
    //             }
    //             if(isset($input['data']['priceVindueAndet']))
    //             {
    //                 $tilbud_temp['priceVindueAndet'] = @$input['data']['priceVindueAndet'];
    //             }
    //             if(isset($input['data']['priceGulv']))
    //             {
    //                 $tilbud_temp['priceGulv'] = @$input['data']['priceGulv'];
    //             }
    //             if(isset($input['data']['submit']))
    //             {
    //                 $tilbud_temp['submit'] = @$input['data']['submit'];
    //             }
    //             if(isset($input['data']['extraVindueFortjeneste']))
    //             {
    //                 $tilbud_temp['extraVindueFortjeneste'] = @$input['data']['extraVindueFortjeneste'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendige']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendige'] = @$input['data']['extraVindueIndvendige'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendigecalculatedprice'] = @$input['data']['extraVindueIndvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendige']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendige'] = @$input['data']['extraVindueUdvendige'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendigecalculatedprice'] = @$input['data']['extraVindueUdvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueInterne']))
    //             {
    //                 $tilbud_temp['extraVindueInterne'] = @$input['data']['extraVindueInterne'];
    //             }
    //             if(isset($input['data']['extraVindueInternecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueInternecalculatedprice'] = @$input['data']['extraVindueInternecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensning']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensning'] = @$input['data']['extraVindueAfrensning'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensningcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensningcalculatedprice'] = @$input['data']['extraVindueAfrensningcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAndet']))
    //             {
    //                 $tilbud_temp['extraVindueAndet'] = @$input['data']['extraVindueAndet'];
    //             }
    //             if(isset($input['data']['extraVindueAndetcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAndetcalculatedprice'] = @$input['data']['extraVindueAndetcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraGulvPolish']))
    //             {
    //                 $tilbud_temp['extraGulvPolish'] = @$input['data']['extraGulvPolish'];
    //             }
    //             if(isset($input['data']['extraGulvOliering']))
    //             {
    //                 $tilbud_temp['extraGulvOliering'] = @$input['data']['extraGulvOliering'];
    //             }

    //             if(isset($input['data']['extraGulvOpskuring']))
    //             {
    //                 $tilbud_temp['extraGulvOpskuring'] = @$input['data']['extraGulvOpskuring'];
    //             }
    //             if(isset($input['data']['extraGulvPolering']))
    //             {
    //                 $tilbud_temp['extraGulvPolering'] = @$input['data']['extraGulvPolering'];
    //             }
    //             if(isset($input['data']['extraGulvAfrensning']))
    //             {
    //                 $tilbud_temp['extraGulvAfrensning'] = @$input['data']['extraGulvAfrensning'];
    //             }
    //             if(isset($input['data']['extraGulvFortjeneste']))
    //             {
    //                 $tilbud_temp['extraGulvFortjeneste'] = @$input['data']['extraGulvFortjeneste'];
    //             }
    //             if(isset($input['data']['calculatedpriceGulv']))
    //             {
    //                 $tilbud_temp['calculatedpriceGulv'] = @$input['data']['calculatedpriceGulv'];
    //             }
    //             if(isset($input['data']['need_lokalekode_val']))
    //             {
    //                 $tilbud_temp['need_lokalekode_val'] = @$input['data']['need_lokalekode_val'];
    //             }

    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 $tilbud_temp['txtLokalerId'] = json_encode(@$txtLokalerId);
    //                 $tilbud_temp['txtLokalerValue'] = json_encode(@$txtLokalerValue);
    //                 $tilbud_temp['defaultLokaleProcent'] = json_encode(@$txtLokalerValue);
    //             }

    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {
    //                 $tilbud_temp['txtLokalerId2'] = json_encode(@$txtLokalerId2);
    //                 $tilbud_temp['txtProgramCode'] = json_encode(@$txtProgramCode);
    //                 $tilbud_temp['defaultLokaleProgramCode'] = json_encode(@$txtProgramCode);
    //             }
                
    //             if(isset($input['data']['helligdagstillaeg']))
    //             {
    //                 $tilbud_temp['helligdagstillaeg'] = @$input['data']['helligdagstillaeg'];
    //             }

    //             if(isset($input['data']['extraHelligdagstillaeg']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaeg'] = @$input['data']['extraHelligdagstillaeg'];
    //             }
                
    //             if(isset($input['data']['extraHelligdagstillaegNote']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaegNote'] = @$input['data']['extraHelligdagstillaegNote'];
    //             }

    //             $indexregulering = '';
    //             if(isset($input['data']['indexreguleringPercentageArray']) && !empty($input['data']['indexreguleringPercentageArray']))
    //             {
    //                 $indexreguleringPercentage = $input['data']['indexreguleringPercentageArray'];
    //                 $indexreguleringTotal = $input['data']['indexreguleringTotalArray'];
    //                 $indexreguleringYear = $input['data']['indexreguleringYearArray'];
                    
                    
    //                 foreach($indexreguleringPercentage as $i_index=>$indexreguleringPercentage2)
    //                 {
    //                     if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
    //                     {
    //                         if($i_index != 0)
    //                         {
    //                             $indexregulering.= ',';
    //                         }
                            
    //                         $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                        
    //                         if(isset($indexreguleringPercentage[$i_index]))
    //                         {
    //                             $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
    //                         }

    //                         if(isset($indexreguleringTotal[$i_index]))
    //                         {
    //                             $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
    //                         }
    //                     }                
    //                 }

    //             }

    //             if(isset($indexregulering))
    //             {
    //                 $tilbud_temp['indexregulering'] = @$indexregulering;
    //             }

    //             if(isset($input['data']['block']))
    //             {
    //                 $tilbud_temp['hovedrengoring_type'] = @$input['data']['block'];
    //             }

    //             if(isset($tilbud_temp['hovedrengoring_type']) && $tilbud_temp['hovedrengoring_type'] == 1)
    //             {
    //                 if(isset($input['data']['extraAntalKvadratmeter']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraAntalKvadratmeter'];
    //                 }
    //                 if(isset($input['data']['extraKvadratmeterPris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraKvadratmeterPris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring1'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring1'];
    //                 }
    //             }
    //             else 
    //             {
    //                 if(isset($input['data']['extraTidsforbrug']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraTidsforbrug'];
    //                 }
    //                 if(isset($input['data']['extraTimepris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraTimepris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring2'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring2'];
    //                 }
    //             }
    //             $input['tilbud_id'] = DB::table('tilbud_temp')->insertgetid($tilbud_temp);

    //             if($input['data']['skabelon'] == "basis" || $input['data']['skabelon'] == "premium")
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('titel','=',$input['data']['skabelon'])
    //                                 ->where('company_id','=',0)
    //                                 ->orderby('id','ASC')
    //                                 ->first(array('id','indhold','custom_template','type'));
                    
    //                 $selected_template = $input['data']['skabelon'];
    //             }
    //             else 
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('id','=',$input['data']['skabelon'])
    //                                 ->orderby('id','DESC')
    //                                 ->first(array('id','indhold','titel','custom_template','type'));

    //                 $selected_template = $skabelon->titel;
    //             }
            
    //             DB::table('skabeloner_temp')->insert(array(
    //                 'company_id' => $fetchCompany->id,
    //                 'dato' => 0,
    //                 'titel' => $input['tilbud_id'],
    //                 'template' => $selected_template,
    //                 'custom_template'=>$skabelon->custom_template,
    //                 'type' => $skabelon->type,
    //                 'relation'=> (!empty($skabelon->custom_template)) ? $skabelon->custom_template : 0,
    //                 'indhold' => $skabelon->indhold,
    //                 'assign' => ''
    //             ));

    //             $check_lokaltid = DB::table('tilbud_details')
    //                                 ->where('tilbud_temp_id','=',$input['tilbud_id'])
    //                                 ->where('row_key','=','lokaltid')
    //                                 ->orderby('id','DESC')
    //                                 ->count();
    //             if($check_lokaltid <= 0)
    //             {
    //                 $row_index = @$input['row_index'] +1;
    //                 if(isset($input['call']) && $input['call'] > 0)
    //                 {
    //                     DB::table('tilbud_details')->insert(array(
    //                                                                 'tilbud_id' => 0,
    //                                                                 'tilbud_temp_id' => $input['tilbud_id'],
    //                                                                 'row_index' => $row_index,
    //                                                                 'row_key' => 'lokaltid',
    //                                                                 'lokalebetegnelse' => '',
    //                                                                 'lokalebetegnelse_trans'=>'',
    //                                                                 'lokaletype'=>'26',
    //                                                                 'kvm'=>'0.00',
    //                                                                 'hverdag'=>'31',
    //                                                                 'procent'=>'100.00',
    //                                                                 'floortype'=>NULL,
    //                                                                 'floorcode'=>'001',
    //                                                                 'bemaerkning'=>'',
    //                                                                 'bemaerkning_trans'=>'',
    //                                                                 'sideskift_val'=>'0',
    //                                                                 'sideskift'=>NULL,
    //                                                                 'lokalerDays' => ''
    //                                                             ));
    //                 }
    //                 else 
    //                 {
                        
    //                     DB::table('tilbud_details')->insert(array(
    //                                                                 'tilbud_id' => 0,
    //                                                                 'tilbud_temp_id' => $input['tilbud_id'],
    //                                                                 'row_index' => $row_index,
    //                                                                 'row_key' => 'lokaltid',
    //                                                                 'lokalebetegnelse' => '',
    //                                                                 'lokalebetegnelse_trans'=>'',
    //                                                                 'lokaletype'=>'26',
    //                                                                 'kvm'=>'0.00',
    //                                                                 'hverdag'=>'31',
    //                                                                 'procent'=>'100.00',
    //                                                                 'floortype'=>NULL,
    //                                                                 'floorcode'=>'001',
    //                                                                 'bemaerkning'=>'',
    //                                                                 'bemaerkning_trans'=>'',
    //                                                                 'sideskift_val'=>'0',
    //                                                                 'sideskift'=>NULL
    //                                                             ));
    //                 }
    //             }
    //             $temp = 1; 
    //             // return '0__3211';  
    //         } 
    //         catch(\Exception $e)
    //         {
    //             return '0__1';
    //         }        
    //     }
    //     else 
    //     {   
    //         try 
    //         {
    //             $txtLokalerId = array();
    //             $txtLokalerValue = array();
                
    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 foreach($input['data']['txtLokalerValue'] as $tlv)
    //                 {
    //                     $tlv_arr = array();
    //                     $tlv_arr = explode('::', $tlv);
    //                     $txtLokalerId[$tlv_arr[0]] = $tlv_arr[0];
    //                     $txtLokalerValue[$tlv_arr[0]] = $tlv_arr[1];
    //                 }
    //             }
                
    //             $txtLokalerId2 = array();
    //             $txtProgramCode = array();
    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {                    
    //                 foreach($input['data']['txtLokalerProgramCode'] as $tlv_pc)
    //                 {
    //                     $tlv_pc_arr = array();
    //                     $tlv_pc_arr = explode('::', $tlv_pc);
    //                     $txtLokalerId2[$tlv_pc_arr[0]] = $tlv_pc_arr[0];
    //                     $txtProgramCode[$tlv_pc_arr[0]] = $tlv_pc_arr[1];
    //                 }
    //             }
    //             $tilbud_temp = array();
    //             if(isset($fetchCompany->id))
    //             {
    //                 $tilbud_temp['company_id'] = @$fetchCompany->id;
    //             }
    //             if(isset($input['data']['kundeid']))
    //             {
    //                 $tilbud_temp['kundeid'] = @$input['data']['kundeid'];
    //             }
    //             if(isset($input['data']["dato"]))
    //             {
    //                 $datoExplode = explode("-",@$input['data']["dato"]);
    //                 $tilbud_temp['tilbudOprettet'] = mktime(0,0, 0, $datoExplode[1], $datoExplode[0], $datoExplode[2]);
    //                 $tilbud_temp['dato'] = @$input['data']['dato'];
    //             }
    //             $tilbud_temp['tilbudRettet'] = time();
    //             if(isset($input['data']["titel"]))
    //             {
    //                 $tilbud_temp['titel'] = @$input['data']["titel"];
    //             }
    //             if(isset($input['data']['status']))
    //             {
    //                 $tilbud_temp['status'] = @$input['data']['status'];
    //             }
    //             if(isset($input['data']['kundeNewOrOld']))
    //             {
    //                 $tilbud_temp['kundeNewOrOld'] = @$input['data']['kundeNewOrOld'];
    //             }
    //             if(isset($input['data']['ren_hverdag']))
    //             {
    //                 $tilbud_temp['ren_hverdag'] = @$input['data']['ren_hverdag'];
    //             }
    //             if(isset($input['data']['timeloen']))
    //             {
    //                 $tilbud_temp['timeloen'] = @$input['data']['timeloen'];
    //             }
    //             if(isset($input['data']['materiale']))
    //             {
    //                 $tilbud_temp['materiale'] = @$input['data']['materiale'];
    //             }
    //             if(isset($input['data']['loentillaeg']))
    //             {
    //                 $tilbud_temp['loentillaeg'] = @$input['data']['loentillaeg'];
    //             }
    //             if(isset($input['data']['medarbjeder']))
    //             {
    //                 $tilbud_temp['medarbjeder'] = @$input['data']['medarbjeder'];
    //             }
    //             if(isset($input['data']['aften']))
    //             {
    //                 $tilbud_temp['aften'] = @$input['data']['aften'];
    //             }
    //             if(isset($input['data']['nat']))
    //             {
    //                 $tilbud_temp['nat'] = @$input['data']['nat'];
    //             }
    //             if(isset($input['data']['weekend']))
    //             {
    //                 $tilbud_temp['weekend'] = @$input['data']['weekend'];
    //             }
    //             if(isset($input['data']['lokaletypeValue']))
    //             {
    //                 $tilbud_temp['lokaletypeValue'] = @$input['data']['lokaletypeValue'];
    //             }

                
    //             if(isset($input['data']['extraAntalKvadratmeter']))
    //             {
    //                 $tilbud_temp['extraAntalKvadratmeter'] = @$input['data']['extraAntalKvadratmeter'];
    //             }
    //             if(isset($input['data']['extraKvadratmeterPris']))
    //             {
    //                 $tilbud_temp['extraKvadratmeterPris'] = @$input['data']['extraKvadratmeterPris'];
    //             }
    //             if(isset($input['data']['extraTidsforbrug']))
    //             {
    //                 $tilbud_temp['extraTidsforbrug'] = @$input['data']['extraTidsforbrug'];
    //             }
    //             if(isset($input['data']['extraTimepris']))
    //             {
    //                 $tilbud_temp['extraTimepris'] = @$input['data']['extraTimepris'];
    //             }

    //             if(isset($input['data']['extraHoved']))
    //             {
    //                 $tilbud_temp['extraHoved'] = @$input['data']['extraHoved'];
    //             }
    //             if(isset($input['data']['extraHovedNote']))
    //             {
    //                 $tilbud_temp['extraHovedNote'] = @$input['data']['extraHovedNote'];
    //             }

    //             if(isset($input['data']['extraKoersel']))
    //             {
    //                 $tilbud_temp['extraKoersel'] = @$input['data']['extraKoersel'];
    //             }
    //             if(isset($input['data']['extraKoerselNote']))
    //             {
    //                 $tilbud_temp['extraKoerselNote'] = @$input['data']['extraKoerselNote'];
    //             }
    //             if(isset($input['data']['extraRent']))
    //             {
    //                 $tilbud_temp['extraRent'] = @$input['data']['extraRent'];
    //             }
    //             if(isset($input['data']['extraRentNote']))
    //             {
    //                 $tilbud_temp['extraRentNote'] = @$input['data']['extraRentNote'];
    //             }
    //             if(isset($input['data']['extraOevrige']))
    //             {
    //                 $tilbud_temp['extraOevrige'] = @$input['data']['extraOevrige'];
    //             }
    //             if(isset($input['data']['extraOevrigeNote']))
    //             {
    //                 $tilbud_temp['extraOevrigeNote'] = @$input['data']['extraOevrigeNote'];
    //             }
    //             if(isset($input['data']['extraPeriod']))
    //             {
    //                 $tilbud_temp['extraPeriod'] = @$input['data']['extraPeriod'];
    //             }
    //             if(isset($input['data']['extraPeriodNote']))
    //             {
    //                 $tilbud_temp['extraPeriodNote'] = @$input['data']['extraPeriodNote'];
    //             }
    //             if(isset($input['data']['extraTime']))
    //             {
    //                 $tilbud_temp['extraTime'] = @$input['data']['extraTime'];
    //             }
    //             if(isset($input['data']['extraTimeNote']))
    //             {
    //                 $tilbud_temp['extraTimeNote'] = @$input['data']['extraTimeNote'];
    //             }
    //             if(isset($input['data']['extraWalking']))
    //             {
    //                 $tilbud_temp['extraWalking'] = @$input['data']['extraWalking'];
    //             }
    //             if(isset($input['data']['extraWalkingNote']))
    //             {
    //                 $tilbud_temp['extraWalkingNote'] = @$input['data']['extraWalkingNote'];
    //             }
    //             if(isset($input['data']['calculatedtimeHour']))
    //             {
    //                 $tilbud_temp['calculatedtimeHour'] = @$input['data']['calculatedtimeHour'];
    //             }
    //             if(isset($input['data']['calculatedtimeMin']))
    //             {
    //                 $tilbud_temp['calculatedtimeMin'] = @$input['data']['calculatedtimeMin'];
    //             }
    //             if(isset($input['data']['timeBonusAften']))
    //             {
    //                 $tilbud_temp['timeBonusAften'] = @$input['data']['timeBonusAften'];
    //             }
    //             if(isset($input['data']['timeBonusNat']))
    //             {
    //                 $tilbud_temp['timeBonusNat'] = @$input['data']['timeBonusNat'];
    //             }
    //             if(isset($input['data']['timeBonusWeekend']))
    //             {
    //                 $tilbud_temp['timeBonusWeekend'] = @$input['data']['timeBonusWeekend'];
    //             }
    //             if(isset($input['data']['calculatedprice']))
    //             {
    //                 $tilbud_temp['calculatedprice'] = @$input['data']['calculatedprice'];
    //             }
    //             if(isset($input['data']['skabelon']))
    //             {
    //                 $tilbud_temp['skabelon'] = @$input['data']['skabelon'];
    //             }
    //             if(isset($input['data']['dokumenterSorted']))
    //             {
    //                 $tilbud_temp['dokumenterSorted'] = @$input['data']['dokumenterSorted'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus'] = @$input['data']['dokumenterSorted_cus'];
    //             }
    //             if(isset($input['data']['old_template_selected']))
    //             {
    //                 $tilbud_temp['old_template_selected'] = @$input['data']['old_template_selected'];
    //             }
    //             if(isset($input['data']['new_template_selected']))
    //             {
    //                 $tilbud_temp['new_template_selected'] = @$input['data']['new_template_selected'];
    //             }
    //             if(isset($input['data']['dokumenterSorted_cus_smp_new']))
    //             {
    //                 $tilbud_temp['dokumenterSorted_cus_smp_new'] = @$input['data']['dokumenterSorted_cus_smp_new'];
    //             }
    //             if(isset($input['data']['priceNormal']))
    //             {
    //                 $tilbud_temp['priceNormal'] = @$input['data']['priceNormal'];
    //             }
    //             if(isset($input['data']['priceVindueIndvendige']))
    //             {
    //                 $tilbud_temp['priceVindueIndvendige'] = @$input['data']['priceVindueIndvendige'];
    //             }
    //             if(isset($input['data']['priceVindueUdvendige']))
    //             {
    //                 $tilbud_temp['priceVindueUdvendige'] = @$input['data']['priceVindueUdvendige'];
    //             }
    //             if(isset($input['data']['priceVindueInterne']))
    //             {
    //                 $tilbud_temp['priceVindueInterne'] = @$input['data']['priceVindueInterne'];
    //             }
    //             if(isset($input['data']['priceVindueAfrensning']))
    //             {
    //                 $tilbud_temp['priceVindueAfrensning'] = @$input['data']['priceVindueAfrensning'];
    //             }
    //             if(isset($input['data']['priceVindueAndet']))
    //             {
    //                 $tilbud_temp['priceVindueAndet'] = @$input['data']['priceVindueAndet'];
    //             }
    //             if(isset($input['data']['priceGulv']))
    //             {
    //                 $tilbud_temp['priceGulv'] = @$input['data']['priceGulv'];
    //             }
    //             if(isset($input['data']['submit']))
    //             {
    //                 $tilbud_temp['submit'] = @$input['data']['submit'];
    //             }
    //             if(isset($input['data']['extraVindueFortjeneste']))
    //             {
    //                 $tilbud_temp['extraVindueFortjeneste'] = @$input['data']['extraVindueFortjeneste'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendige']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendige'] = @$input['data']['extraVindueIndvendige'];
    //             }
    //             if(isset($input['data']['extraVindueIndvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueIndvendigecalculatedprice'] = @$input['data']['extraVindueIndvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendige']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendige'] = @$input['data']['extraVindueUdvendige'];
    //             }
    //             if(isset($input['data']['extraVindueUdvendigecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueUdvendigecalculatedprice'] = @$input['data']['extraVindueUdvendigecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueInterne']))
    //             {
    //                 $tilbud_temp['extraVindueInterne'] = @$input['data']['extraVindueInterne'];
    //             }
    //             if(isset($input['data']['extraVindueInternecalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueInternecalculatedprice'] = @$input['data']['extraVindueInternecalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensning']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensning'] = @$input['data']['extraVindueAfrensning'];
    //             }
    //             if(isset($input['data']['extraVindueAfrensningcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAfrensningcalculatedprice'] = @$input['data']['extraVindueAfrensningcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraVindueAndet']))
    //             {
    //                 $tilbud_temp['extraVindueAndet'] = @$input['data']['extraVindueAndet'];
    //             }
    //             if(isset($input['data']['extraVindueAndetcalculatedprice']))
    //             {
    //                 $tilbud_temp['extraVindueAndetcalculatedprice'] = @$input['data']['extraVindueAndetcalculatedprice'];
    //             }
    //             if(isset($input['data']['extraGulvPolish']))
    //             {
    //                 $tilbud_temp['extraGulvPolish'] = @$input['data']['extraGulvPolish'];
    //             }
    //             if(isset($input['data']['extraGulvOliering']))
    //             {
    //                 $tilbud_temp['extraGulvOliering'] = @$input['data']['extraGulvOliering'];
    //             }

    //             if(isset($input['data']['extraGulvOpskuring']))
    //             {
    //                 $tilbud_temp['extraGulvOpskuring'] = @$input['data']['extraGulvOpskuring'];
    //             }
    //             if(isset($input['data']['extraGulvPolering']))
    //             {
    //                 $tilbud_temp['extraGulvPolering'] = @$input['data']['extraGulvPolering'];
    //             }
    //             if(isset($input['data']['extraGulvAfrensning']))
    //             {
    //                 $tilbud_temp['extraGulvAfrensning'] = @$input['data']['extraGulvAfrensning'];
    //             }
    //             if(isset($input['data']['extraGulvFortjeneste']))
    //             {
    //                 $tilbud_temp['extraGulvFortjeneste'] = @$input['data']['extraGulvFortjeneste'];
    //             }
    //             if(isset($input['data']['calculatedpriceGulv']))
    //             {
    //                 $tilbud_temp['calculatedpriceGulv'] = @$input['data']['calculatedpriceGulv'];
    //             }
    //             if(isset($input['data']['need_lokalekode_val']))
    //             {
    //                 $tilbud_temp['need_lokalekode_val'] = @$input['data']['need_lokalekode_val'];
    //             }

    //             if(isset($input['data']['txtLokalerValue']))
    //             {
    //                 $tilbud_temp['txtLokalerId'] = json_encode(@$txtLokalerId);
    //                 $tilbud_temp['txtLokalerValue'] = json_encode(@$txtLokalerValue);
    //                 $tilbud_temp['defaultLokaleProcent'] = json_encode(@$txtLokalerValue);
    //             }

    //             if(isset($input['data']['txtLokalerProgramCode']))
    //             {
    //                 $tilbud_temp['txtLokalerId2'] = json_encode(@$txtLokalerId2);
    //                 $tilbud_temp['txtProgramCode'] = json_encode(@$txtProgramCode);
    //                 $tilbud_temp['defaultLokaleProgramCode'] = json_encode(@$txtProgramCode);
    //             }
                
    //             if(isset($input['data']['helligdagstillaeg']))
    //             {
    //                 $tilbud_temp['helligdagstillaeg'] = @$input['data']['helligdagstillaeg'];
    //             }

    //             if(isset($input['data']['extraHelligdagstillaeg']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaeg'] = @$input['data']['extraHelligdagstillaeg'];
    //             }
                
    //             if(isset($input['data']['extraHelligdagstillaegNote']))
    //             {
    //                 $tilbud_temp['extraHelligdagstillaegNote'] = @$input['data']['extraHelligdagstillaegNote'];
    //             }

    //             $indexregulering = '';
    //             if(isset($input['data']['indexreguleringPercentageArray']) && !empty($input['data']['indexreguleringPercentageArray']))
    //             {
    //                 $indexreguleringPercentage = $input['data']['indexreguleringPercentageArray'];
    //                 $indexreguleringTotal = $input['data']['indexreguleringTotalArray'];
    //                 $indexreguleringYear = $input['data']['indexreguleringYearArray'];
                    
                    
    //                 foreach($indexreguleringPercentage as $i_index=>$indexreguleringPercentage2)
    //                 {
    //                     if(isset($indexreguleringPercentage2) && $indexreguleringPercentage2 > 0)
    //                     {
    //                         if($i_index != 0)
    //                         {
    //                             $indexregulering.= ',';
    //                         }
                            
    //                         $indexregulering.= 'y='.$indexreguleringYear[$i_index];
                        
    //                         if(isset($indexreguleringPercentage[$i_index]))
    //                         {
    //                             $indexregulering.= ':p='.str_replace(',', '.', $indexreguleringPercentage[$i_index]);
    //                         }

    //                         if(isset($indexreguleringTotal[$i_index]))
    //                         {
    //                             $indexregulering.= ':T='.str_replace(',', '.', $indexreguleringTotal[$i_index]);
    //                         }
    //                     }                
    //                 }

    //             }

    //             if(isset($indexregulering))
    //             {
    //                 $tilbud_temp['indexregulering'] = @$indexregulering;
    //             }

    //             if(isset($input['data']['block']))
    //             {
    //                 $tilbud_temp['hovedrengoring_type'] = @$input['data']['block'];
    //             }

    //             if(isset($tilbud_temp['hovedrengoring_type']) && $tilbud_temp['hovedrengoring_type'] == 1)
    //             {
    //                 if(isset($input['data']['extraAntalKvadratmeter']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraAntalKvadratmeter'];
    //                 }
    //                 if(isset($input['data']['extraKvadratmeterPris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraKvadratmeterPris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring1'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring1']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring1'];
    //                 }
    //             }
    //             else 
    //             {
    //                 if(isset($input['data']['extraTidsforbrug']))
    //                 {
    //                     $tilbud_temp['extraAntalKvadratmeter1'] = @$input['data']['extraTidsforbrug'];
    //                 }
    //                 if(isset($input['data']['extraTimepris']))
    //                 {
    //                     $tilbud_temp['extraKvadratmeterPris1'] = @$input['data']['extraTimepris'];
    //                 }
    //                 if(isset($input['data']['extraFortjenesteHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraFortjenesteHovedrengoring1'] = @$input['data']['extraFortjenesteHovedrengoring2'];
    //                 }
    //                 if(isset($input['data']['extraCalculatedHovedrengoring2']))
    //                 {
    //                     $tilbud_temp['extraCalculatedHovedrengoring1'] = @$input['data']['extraCalculatedHovedrengoring2'];
    //                 }
    //             }

    //             if($input['data']['skabelon'] == "basis" || $input['data']['skabelon'] == "premium")
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('titel','=',$input['data']['skabelon'])
    //                                 ->where('company_id','=',0)
    //                                 ->orderby('id','ASC')
    //                                 ->first(array('id','indhold','custom_template','type'));
                    
    //                 $selected_template = $input['data']['skabelon'];
    //             }
    //             else 
    //             {
    //                 $skabelon = DB::table('skabeloner')
    //                                 ->where('id','=',$input['data']['skabelon'])
    //                                 ->orderby('id','DESC')
    //                                 ->first(array('id','indhold','titel','custom_template','type'));

    //                 $selected_template = $skabelon->titel;
    //             }

    //             if($input['tilbud_type'] == 'E')
    //             {
    //                 DB::table('tilbud')->where('id','=',@$input['tilbud_id'])->update($tilbud_temp);

    //                 DB::table('skabeloner')->where('titel','=',@$input['tilbud_id'])
    //                                         ->update(array(
    //                                                         'company_id' => @$fetchCompany->id,
    //                                                         'dato' => 0,
    //                                                         'titel' => @$input['tilbud_id'],
    //                                                         'template' => @$selected_template,
    //                                                         'custom_template'=> @$skabelon->custom_template,
    //                                                         'type' => @$skabelon->type,
    //                                                         'relation'=> (!empty(@$skabelon->custom_template)) ? @$skabelon->custom_template : 0,
    //                                                         'indhold' => @$skabelon->indhold,
    //                                                         'assign' => ''
    //                                                     ));

    //             }
    //             else 
    //             {
    //                 DB::table('tilbud_temp')->where('id','=',@$input['tilbud_id'])->update($tilbud_temp);

    //                 DB::table('skabeloner_temp')->where('titel','=',@$input['tilbud_id'])
    //                                             ->update(array(
    //                                                             'company_id' => @$fetchCompany->id,
    //                                                             'dato' => 0,
    //                                                             'titel' => @$input['tilbud_id'],
    //                                                             'template' => @$selected_template,
    //                                                             'custom_template'=> @$skabelon->custom_template,
    //                                                             'type' => @$skabelon->type,
    //                                                             'relation'=> (!empty(@$skabelon->custom_template)) ? @$skabelon->custom_template : 0,
    //                                                             'indhold' => @$skabelon->indhold,
    //                                                             'assign' => ''
    //                                                         ));
    //             }
    //             $temp = 0; 

    //             // die('Stop___111');
    //         } 
    //         catch(\Exception $e)
    //         {
    //             return '0__111';
    //         }      
    //     }
    //     if(isset($input['tdid']) && $input['tdid'] > 0 )
    //     {
    //         // echo "<pre>";
    //         // print_r(@$input['call']);
    //         // echo "</pre>";
    //         // die('<br>stop it');
    //         try 
    //         {
                
    //             if(isset($input['row_key']))
    //             {
    //                 if(isset($input['call']) && $input['call'] > 0)
    //                 {
                        
    //                     DB::table('tilbud_details')
    //                         ->where('id','=',@$input['tdid'])
    //                         ->update(array(
    //                             'row_key' => @$input['row_key'],
    //                             'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                             'lokalebetegnelse_trans'	=> @$input['lokalebetegnelse_trans'],
    //                             'lokaletype' => @$input['lokaletype'],
    //                             'kvm' => @$input['kvm'],
    //                             'hverdag' => @$input['hverdag'],
    //                             'procent' => @$input['procent'],
    //                             'floortype' => @$input['floortype'],
    //                             'floorcode' => @$input['floorcode'],
    //                             'bemaerkning' => @$input['bemaerkning'],
    //                             'bemaerkning_trans' => @$input['bemaerkning_trans'],
    //                             'sideskift_val' => @$input['sideskift_val'],
    //                             'sideskift' => @$input['sideskift'],
    //                             'lokalerDays' => ''
    //                         ));

    //                 }
    //                 else 
    //                 {
    //                     DB::table('tilbud_details')
    //                         ->where('id','=',@$input['tdid'])
    //                         ->update(array(
    //                             'row_key' => @$input['row_key'],
    //                             'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                             'lokalebetegnelse_trans'	=> @$input['lokalebetegnelse_trans'],
    //                             'lokaletype' => @$input['lokaletype'],
    //                             'kvm' => @$input['kvm'],
    //                             'hverdag' => @$input['hverdag'],
    //                             'procent' => @$input['procent'],
    //                             'floortype' => @$input['floortype'],
    //                             'floorcode' => @$input['floorcode'],
    //                             'bemaerkning' => @$input['bemaerkning'],
    //                             'bemaerkning_trans' => @$input['bemaerkning_trans'],
    //                             'sideskift_val' => @$input['sideskift_val'],
    //                             'sideskift' => @$input['sideskift'],
    //                             'lokalerDays' => ''
    //                         ));
    //                 }

    //                 if($temp == 0 && $input['tilbud_type'] == 'E')
    //                 {
    //                     $check_lokaltid = DB::table('tilbud_details')
    //                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                 ->where('row_key','=','lokaltid')
    //                                 ->orderby('id','DESC')
    //                                 ->count();
                        
                        
    //                     if($check_lokaltid <= 0)
    //                     {
    //                         $get_lokaltid = DB::table('tilbud_details')
    //                                     ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                     ->where('row_key','<>','lokaltid')
    //                                     ->orderby('row_index','DESC')
    //                                     ->first();
                            
    //                         DB::table('tilbud_details')->insert(array(
    //                             'tilbud_id' => $input['tilbud_id'],
    //                             'tilbud_temp_id' => 0,
    //                             'row_index' => $get_lokaltid->row_index+1,
    //                             'row_key' => 'lokaltid',
    //                             'lokalebetegnelse' => '',
    //                             'lokalebetegnelse_trans'=>'',
    //                             'lokaletype'=>'26',
    //                             'kvm'=>'0.00',
    //                             'hverdag'=>'31',
    //                             'procent'=>'100.00',
    //                             'floortype'=>NULL,
    //                             'floorcode'=>'001',
    //                             'bemaerkning'=>'',
    //                             'bemaerkning_trans'=>'',
    //                             'sideskift_val'=>'0',
    //                             'sideskift'=>NULL,
    //                             'lokalerDays' => ''
    //                         ));

    //                     }
    //                 }
    //                 else 
    //                 {
    //                     $check_lokaltid = DB::table('tilbud_details')
    //                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                 ->where('row_key','=','lokaltid')
    //                                 ->orderby('id','DESC')
    //                                 ->count();
                        
                        
    //                     if($check_lokaltid <= 0)
    //                     {
    //                         $get_lokaltid = DB::table('tilbud_details')
    //                                     ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                     ->where('row_key','<>','lokaltid')
    //                                     ->orderby('row_index','DESC')
    //                                     ->first();
                            
    //                         DB::table('tilbud_details')->insert(array(
    //                             'tilbud_id' => $input['tilbud_id'],
    //                             'tilbud_temp_id' => 0,
    //                             'row_index' => $get_lokaltid->row_index+1,
    //                             'row_key' => 'lokaltid',
    //                             'lokalebetegnelse' => '',
    //                             'lokalebetegnelse_trans'=>'',
    //                             'lokaletype'=>'26',
    //                             'kvm'=>'0.00',
    //                             'hverdag'=>'31',
    //                             'procent'=>'100.00',
    //                             'floortype'=>NULL,
    //                             'floorcode'=>'001',
    //                             'bemaerkning'=>'',
    //                             'bemaerkning_trans'=>'',
    //                             'sideskift_val'=>'0',
    //                             'sideskift'=>NULL,
    //                             'lokalerDays' => ''
    //                         ));

    //                     }
    //                 }
    //             }
    //             return "1__".@$input['tdid']."__edit__".$input['tilbud_id'];
    //         } 
    //         catch(\Exception $e)
    //         {
    //             return '0__2';
    //         }
            
    //     }
    //     else 
    //     {
    //         try 
    //         { 
    //             if($temp == 0 && $input['tilbud_type'] == 'E')
    //             {
    //                 if(isset($input['row_key']))
    //                 {
    //                     if(isset($input['call']) && $input['call'] > 0)
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                     ->insertgetid(array(
    //                                                         'tilbud_id' => @$input['tilbud_id'],
    //                                                         'row_index' => @$input['row_index'],
    //                                                         'row_key' => @$input['row_key'],
    //                                                         'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                         'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                         'lokaletype' => @$input['lokaletype'],
    //                                                         'kvm' => @$input['kvm'],
    //                                                         'hverdag' => @$input['hverdag'],
    //                                                         'procent' => @$input['procent'],
    //                                                         'floortype' => @$input['floortype'],
    //                                                         'floorcode' => @$input['floorcode'],
    //                                                         'bemaerkning' => @$input['bemaerkning'],
    //                                                         'bemaerkning_trans' => @$input['bemaerkning_trans'],
    //                                                         'sideskift_val' => @$input['sideskift_val'],
    //                                                         'sideskift' => @$input['sideskift'],
    //                                                         'lokalerDays' => ''
    //                                                     ));

    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=','lokaltid')
    //                                                 ->orderby('id','DESC')
    //                                                 ->count();
            
    //                             if($check_lokaltid <= 0)
    //                             { 
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => $input['tilbud_id'],
    //                                                                             'tilbud_temp_id' => 0,
    //                                                                             'row_index' => $e_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));
    //                             }
    //                             else 
    //                             {
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                         ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                         ->where('row_key','=','lokaltid')
    //                                         ->update(array(
    //                                             'row_index' => $e_row_index,
    //                                             'lokalerDays' => ''
    //                                         ));    
    //                             }
    //                         }
    //                         return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 4444444444444';
    //                     }
    //                     else 
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {                            
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                         ->insertgetid(array(
    //                                                             'tilbud_id' => @$input['tilbud_id'],
    //                                                             'row_index' => @$input['row_index'],
    //                                                             'row_key' => @$input['row_key'],
    //                                                             'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                             'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                             'lokaletype' => @$input['lokaletype'],
    //                                                             'kvm' => @$input['kvm'],
    //                                                             'hverdag' => @$input['hverdag'],
    //                                                             'procent' => @$input['procent'],
    //                                                             'floortype' => @$input['floortype'],
    //                                                             'floorcode' => @$input['floorcode'],
    //                                                             'bemaerkning' => @$input['bemaerkning'],
    //                                                             'bemaerkning_trans' => @$input['bemaerkning_trans'],
    //                                                             'sideskift_val' => @$input['sideskift_val'],
    //                                                             'sideskift' => @$input['sideskift']
    //                                                         ));

    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                 ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=','lokaltid')
    //                                                 ->orderby('id','DESC')
    //                                                 ->count();
            
    //                             if($check_lokaltid <= 0)
    //                             {
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => @$input['tilbud_id'],
    //                                                                             'tilbud_temp_id' => 0,
    //                                                                             'row_index' => $e_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));

    //                             }
    //                             else 
    //                             {
    //                                 $e_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                         ->where('tilbud_id','=',@$input['tilbud_id'])
    //                                         ->where('row_key','=','lokaltid')
    //                                         ->update(array(
    //                                             'row_index' => $e_row_index
    //                                         ));   
    //                             }
    //                         }
    //                         return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 33333333';
    //                     }
    //                     return "1__".$tilbud_id."__add__".$input['tilbud_id'].'__I am here 111111';
    //                 }
    //                 return "1__".$input['tilbud_id']."__add__".$input['tilbud_id'].'__T am here 2222222';
    //             }
    //             else 
    //             {
    //                 if(isset($input['row_key']))
    //                 {
    //                     if(isset($input['call']) && $input['call'] > 0)
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                     ->insertgetid(array(
    //                                                         'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                         'row_index' => @$input['row_index'],
    //                                                         'row_key' => @$input['row_key'],
    //                                                         'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                         'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                         'lokaletype' => @$input['lokaletype'],
    //                                                         'kvm' => @$input['kvm'],
    //                                                         'hverdag' => @$input['hverdag'],
    //                                                         'procent' => @$input['procent'],
    //                                                         'floortype' => @$input['floortype'],
    //                                                         'floorcode' => @$input['floorcode'],
    //                                                         'bemaerkning' => @$input['bemaerkning'],
    //                                                         'bemaerkning_trans' => @$input['bemaerkning_trans'],
    //                                                         'sideskift_val' => @$input['sideskift_val'],
    //                                                         'sideskift' => @$input['sideskift'],
    //                                                         'lokalerDays' => ''
    //                                                     ));
    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                     ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                     ->where('row_key','=','lokaltid')
    //                                                     ->orderby('id','DESC')
    //                                                     ->count();
                
    //                             if($check_lokaltid <= 0)
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => 0,
    //                                                                             'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                                             'row_index' => $c_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));
    //                             }
    //                             else 
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                         ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                         ->where('row_key','=','lokaltid')
    //                                         ->update(array(
    //                                             'row_index' => $c_row_index,
    //                                             'lokalerDays' => ''
    //                                         ));
    //                             }
    //                         }
    //                     }
    //                     else 
    //                     {
    //                         $check_lokaltid_key = DB::table('tilbud_details')
    //                                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=',@$input['row_key'])
    //                                                 ->orderby('row_index','DESC')
    //                                                 ->count();


    //                         if($check_lokaltid_key > 0)
    //                         {
    //                             return '0__4';
    //                         }   
    //                         else
    //                         {
    //                             $tilbud_id = DB::table('tilbud_details')
    //                                     ->insertgetid(array(
    //                                                         'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                         'row_index' => @$input['row_index'],
    //                                                         'row_key' => @$input['row_key'],
    //                                                         'lokalebetegnelse' => @$input['lokalebetegnelse'],
    //                                                         'lokalebetegnelse_trans' => @$input['lokalebetegnelse_trans'],
    //                                                         'lokaletype' => @$input['lokaletype'],
    //                                                         'kvm' => @$input['kvm'],
    //                                                         'hverdag' => @$input['hverdag'],
    //                                                         'procent' => @$input['procent'],
    //                                                         'floortype' => @$input['floortype'],
    //                                                         'floorcode' => @$input['floorcode'],
    //                                                         'bemaerkning' => @$input['bemaerkning'],
    //                                                         'bemaerkning_trans' => @$input['bemaerkning_trans'],
    //                                                         'sideskift_val' => @$input['sideskift_val'],
    //                                                         'sideskift' => @$input['sideskift']
    //                                                     ));
    //                             $check_lokaltid = DB::table('tilbud_details')
    //                                                 ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                                 ->where('row_key','=','lokaltid')
    //                                                 ->orderby('id','DESC')
    //                                                 ->count();
                
    //                             if($check_lokaltid <= 0)
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')->insert(array(
    //                                                                             'tilbud_id' => 0,
    //                                                                             'tilbud_temp_id' => @$input['tilbud_id'],
    //                                                                             'row_index' => $c_row_index,
    //                                                                             'row_key' => 'lokaltid',
    //                                                                             'lokalebetegnelse' => '',
    //                                                                             'lokalebetegnelse_trans'=>'',
    //                                                                             'lokaletype'=>'26',
    //                                                                             'kvm'=>'0.00',
    //                                                                             'hverdag'=>'31',
    //                                                                             'procent'=>'100.00',
    //                                                                             'floortype'=>NULL,
    //                                                                             'floorcode'=>'001',
    //                                                                             'bemaerkning'=>'',
    //                                                                             'bemaerkning_trans'=>'',
    //                                                                             'sideskift_val'=>'0',
    //                                                                             'sideskift'=>NULL,
    //                                                                             'lokalerDays' => ''
    //                                                                         ));

    //                             }
    //                             else 
    //                             {
    //                                 $c_row_index = @$input['row_index'] + 1;
    //                                 DB::table('tilbud_details')
    //                                     ->where('tilbud_temp_id','=',@$input['tilbud_id'])
    //                                     ->where('row_key','=','lokaltid')
    //                                     ->update(array(
    //                                             'row_index' => $c_row_index
    //                                         ));    
    //                             }

    //                         }
    //                     }
                        
    //                     return "1__".$tilbud_id."__add__".$input['tilbud_id'];
    //                 }
    //                 return "1__".$input['tilbud_id']."__add__".$input['tilbud_id'];
    //             }  
    //         } 
    //         catch(\Exception $e)
    //         {
    //             return '0__3';
    //         } 
    //     }
        
    // }

    public function deletedLine(Request $request)
    {
        $input = array();
        $input = @$request->input();

        $fetchCompany = array();
        $fetchCompany = $this->fetchCompany();

        $lokaler = DB::table('tilbud_details')
                    ->where('id','=', @$input['tdid'])
                    ->where('company_id', $fetchCompany->id)
                    ->orderBy('row_index', 'DESC')
                    ->first();
        if(@$lokaler->row_index != '')
        {
            
            /*if(@$input['tilbud_type'] == 'C')
            {
                $tilbud_counter = DB::table('tilbud_temp')
                                    ->where('id','=',$lokaler->tilbud_temp_id)
                                    ->where('company_id','=',@$fetchCompany->id)
                                    ->count();
            }
            else
            {
                $tilbud_counter = DB::table('tilbud')
                                ->where('id','=',$lokaler->tilbud_id)
                                ->where('company_id','=',@$fetchCompany->id)
                                ->count();
            }
            if($tilbud_counter <= 0)
            {
                abort(403, 'Unauthorized access.');
            }
            elseif($tilbud_counter > 0)
            {*/
                try 
                {
                    DB::table('tilbud_details')
                        ->where('id','=',@$input['tdid'])
                        ->where('company_id','=',@$fetchCompany->id)
                        ->delete();
                    $lokaler_count = DB::table('tilbud_details')
                                        ->where('id','=', @$input['tdid'])
                                        ->count();

                    if($lokaler_count <= 0)
                    {
                        if(@$input['tilbud_type'] == 'C')
                        {
                            $lokaler_index = DB::table('tilbud_details')
                                        ->where('tilbud_temp_id','=', $lokaler->tilbud_id)
                                        ->where('row_key','<>', 'lokaltid')
                                        ->orderBy('row_index', 'DESC')
                                        ->first();
                        }
                        else 
                        {
                            $lokaler_index = DB::table('tilbud_details')
                                        ->where('tilbud_id','=', $lokaler->tilbud_id)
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
            //}
        }
        else 
        {
            return '0';
        }        
    }

    public function retTilbud(Request $request, $id)
    {
        $input = array();
        $input = @$request->post();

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
        
        $tilbud = DB::table('tilbud')->where('id', '=', @$id)->where('kundeid', '!=', 0)->first();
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
        $oldOffer = DB::table('tilbud')->where('id','=',@$id)->first(array('tilbudsData'));
        $data = json_decode(@$tilbud->tilbudsData);
        if(@$input["skabelon"] == "premium" || @$input["skabelon"] == "basis")
        {
            $skabelon = DB::table('skabeloner')
                            ->where('titel','=',@$input["skabelon"])
                            ->where('company_id','=',0)
                            ->where('dato','=',0)
                            ->orderby('id','ASC')
                            ->first(array('indhold','titel','custom_template','type'));
            $custom_template	=	0;
            $selected_template=@$input["skabelon"];
            $relation	=	0;
        }
        else
        {
            $skabelon = DB::table('skabeloner')
                            ->where('id','=',@$input["skabelon"])
                            ->where('company_id','=',@$fetchCompany->id)
                            ->orderby('id','DESC')
                            ->first(array('indhold','titel','custom_template','type'));
            $selected_template=@$skabelon->titel;
            if(@$skabelon->custom_template!=3)
            {
                if(@$skabelon->custom_template==1)
                {
                    $relation			=	1;
                    $custom_template	=	1;
                }
                else
                {
                    $relation			=	0;
                    $custom_template	=	0;
                }
            }
            else
            {
                $relation			=	3;
                $custom_template	=	3;
            }
        }

        if(@$input['old_template_selected']==@$input['new_template_selected'])
        {
            DB::table('skabeloner')
                ->where('company_id','=',@$fetchCompany->id)
                ->where('titel','=',@$id)
                ->update(array(
                    'template' => @$selected_template,
                    'relation' => @$relation,
                    'custom_template'	=> @$custom_template,
                    'type' => @$skabelon->type
                ));
        }
        else
        {
            DB::table('skabeloner')
                ->where('company_id','=',@$fetchCompany->id)
                ->where('titel','=',@$id)
                ->update(array(
                    'template'	=> @$selected_template,
                    'indhold'	=> @$skabelon->indhold,
                    'relation'	=> @$relation,
                    'custom_template'	=> @$custom_template,
                    'type' => @$skabelon->type
                ));
        }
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
        // echo $hovedrengoring_type;
        // echo $extraAntalKvadratmeter1;
        // echo $extraKvadratmeterPris1;
        // echo $extraFortjenesteHovedrengoring1;
        // echo $extraCalculatedHovedrengoring1;
        // die();
        // echo "<pre>";
        // print_r();
        // echo "</pre>";
        // die();
        $offerId = DB::table('tilbud')
                        ->where('id','=',@$id)
                        ->where('company_id','=',@$fetchCompany->id)
                        ->update(array('kundeid' => @$input["kunde"],
                                        'tilbudRettet' => time(),
                                        'tilbudOprettet' => mktime(0,0, 0, @$datoExplode[1], @$datoExplode[0], @$datoExplode[2]),
                                        'titel' => @$input["titel"],
                                        'status' => @$input["status"],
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
        return Redirect::to('tilbud/tekstnew/'.@$id.'/e');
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
                        ->where('tilbud.company_id','=',$fetchCompany->id)
                        ->where('tilbud.id','=',$id);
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
            $tilbud = $tilbud->first();  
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

    public function tekstPopupTilbud($id, $ptype, $foredit_id=0)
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
            $tilbud = DB::table('tilbud_foredit')
                        ->where('company_id','=',$fetchCompany->id)
                        ->where('foredit_id', '=', @$foredit_id)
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
                                                        'ptype' => @$ptype,
                                                        'foredit_id' => @$foredit_id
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
    

    public function updatedLokalerLine(Request $request)
    {
        $input = array();
        $input = @$request->post();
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
                        DB::table('tilbud_details')
                                ->where('row_key','=',@$d->data_key)
                                ->where('id','=',@$d->data_id)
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
                DB::rollBack();  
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
                DB::beginTransaction();
                foreach($data as $i=>$d)
                {
                    if(!empty($d->data_id) &&  $d->data_id != 'lokaltid')
                    {
                        DB::table('tilbud_details')
                                ->where('row_key','=',@$d->data_key)
                                ->where('id','=',@$d->data_id)
                                ->where('tilbud_id','=',@$input['tilbud_id'])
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
                DB::rollBack();
                $myretval = "0__E__8__AJTC__".time();
                Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                return $myretval;
                // Log::channel('custom')->critical('0__E__8__AjaxtilbudController__'.$e->getMessage());
                // return "0__E";
            }
        }
                
    }

    public function updatedIndexLine(Request $request)
    {
        $input = array();
        $input = @$request->post();
        $data = json_decode($input['data']);
        foreach($data as $i=>$d)
        {
            if(!empty($data[$i]->data_id) && $data[$i]->data_id == 'lokaltid')
            {
                 //Luqman Arshad code
                try 
                { 
                    DB::beginTransaction();
                    if(isset($input['data_type']) && $input['data_type'] == 'C')
                    {
                        if(@$data[$i]->data_key == 'lokaltid')
                        {
                            DB::table('tilbud_details')
                                ->where('row_key','=',@$data[$i]->data_key)
                                ->where('tilbud_temp_id','=',@$data[$i]->tilbud_id)
                                ->update(array('row_index' => 1500));
                        }
                        else 
                        {
                            DB::table('tilbud_details')
                                ->where('row_key','=',@$data[$i]->data_key)
                                ->where('tilbud_temp_id','=',@$data[$i]->tilbud_id)
                                ->update(array(
                                                'row_index' => @$data[$i]->data_index                  
                                                ));
                        }
                        
                    }
                    else 
                    {
                        if(@$data[$i]->data_key == 'lokaltid')
                        {
                            DB::table('tilbud_details')
                                ->where('row_key','=',@$data[$i]->data_key)
                                ->where('tilbud_id','=',@$data[$i]->tilbud_id)
                                ->update(array('row_index' => 1500)); 
                        }
                        else 
                        {
                            DB::table('tilbud_details')
                                ->where('row_key','=',@$data[$i]->data_key)
                                ->where('tilbud_id','=',@$data[$i]->tilbud_id)
                                ->update(array(
                                                'row_index' => @$data[$i]->data_index                  
                                                ));      
                        }
                         
                    }
                    DB::commit();
                }
                catch(\Exception $e)
                {
                    DB::rollBack();
                    $myretval = "0__E__9__AJTC__".time();
                    Log::channel('custom')->critical($myretval.'__'.Auth::user()->id.'__'.$e->getMessage());
                    return $myretval;
                }
            }
            else 
            {
                try 
                {
                    DB::beginTransaction();

                    if(isset($input['data_type']) && $input['data_type'] == 'C')
                    {
                        if(isset($data[$i]->data_key) && $data[$i]->data_key == 'lokaltid')
                        {
                            $data[$i]->data_index = 1500;
                        }
                        DB::table('tilbud_details')
                            ->where('id','=',@$data[$i]->data_id)
                            ->where('tilbud_temp_id','=',@$data[$i]->tilbud_id)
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
                        DB::table('tilbud_details')
                                ->where('id','=',@$data[$i]->data_id)
                                ->where('tilbud_id','=',@$data[$i]->tilbud_id)
                                ->update(array(
                                                'row_index' => @$data[$i]->data_index                  
                                                ));
                    }
                    DB::commit();
                }
                catch(\Exception $e)
                {
                    DB::rollBack();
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
                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //	CHECKING BY TABLE COUNT
                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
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

                return view('tilbud/tilbudopretnew', [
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
            //	IF NONE EXIST, THEN SEND TO SUBSCRIBE PAGE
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

                if(@$input['kundeNewOrOld'] != "kundeOld")
                {

                    $input['kunde_select'] = DB::table('kunder_temp')
                                                ->insertGetId(array(
                                                        'company_id' => $fetchCompany->id,
                                                        'navn' => @$input["firma"],
                                                        'cvr' => @$input["cvr"],
                                                        'adresse' => @$input["adresse"],
                                                        'postnummer' => @$input["postnummer"],
                                                        'by' => @$input["by"],
                                                        'telefon' => @$input["telefon"],
                                                        'email' => @$input["email"],
                                                        'opretet_tid' => time(),
                                                        'seneste_aktivitet' => time(),
                                                        'deaktiveret' => 0,
                                                        'mobiltelefon' => '',
                                                        'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                                                    ));
                }
                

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
                // echo "Stoppppp 2222222222222 <br><pre>";
                // print_r($skabelon);
                // echo "</pre>";
                // die();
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

                // echo "Stoppppp 2222222222222 <br><pre>";
                // print_r($skabelon);
                // echo "</pre>";
                // die();

                return '1__add__'.$tilbud_id;
            }
            else 
            {

                if(@$input['kundeNewOrOld'] != "kundeOld")
                {

                    $tilbud_temp_arr_data =DB::table('tilbud_temp')
                                                ->where('tilbud_temp.id','=',@$input['tilbud_id'])
                                                ->where('company_id','=',@$fetchCompany->id)
                                                ->first();
                    // DB::table('kunder_temp')
                    //         ->where('id','=',@$tilbud_temp_arr_data->kundeid)
                    //         ->where('company_id','=',@$fetchCompany->id)
                    //         ->delete();
                    if(@$tilbud_temp_arr_data->kundeid > 0)
                    {
                            DB::table('kunder_temp')
                                ->where('company_id','=',@$fetchCompany->id)
                                ->where('id','=',@$tilbud_temp_arr_data->kundeid)
                                ->update(array(
                                    'navn' => @$input["firma"],
                                    'cvr' => @$input["cvr"],
                                    'adresse' => @$input["adresse"],
                                    'postnummer' => @$input["postnummer"],
                                    'by' => @$input["by"],
                                    'telefon' => @$input["telefon"],
                                    'email' => @$input["email"],
                                    'opretet_tid' => time(),
                                    'seneste_aktivitet' => time(),
                                    'deaktiveret' => 0,
                                    'mobiltelefon' => '',
                                    'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                                ));

                            $input['kunde_select'] = @$tilbud_temp_arr_data->kundeid;
                    }
                    else
                    {
                        $input['kunde_select'] = DB::table('kunder_temp')
                                                    ->insertGetId(array(
                                                            'company_id' => $fetchCompany->id,
                                                            'navn' => @$input["firma"],
                                                            'cvr' => @$input["cvr"],
                                                            'adresse' => @$input["adresse"],
                                                            'postnummer' => @$input["postnummer"],
                                                            'by' => @$input["by"],
                                                            'telefon' => @$input["telefon"],
                                                            'email' => @$input["email"],
                                                            'opretet_tid' => time(),
                                                            'seneste_aktivitet' => time(),
                                                            'deaktiveret' => 0,
                                                            'mobiltelefon' => '',
                                                            'being_user' => isset($fetchCompany->member_ship)?$fetchCompany->member_ship:''
                                                        ));
                    }

                    if(isset($input["kontaktperson"]) && strlen($input["kontaktperson"]) >= 1)
                    {
                        DB::table('kunder_kontaktperson_temp')
                            ->where('kunde_id','=',@$input['kunde_select'])
                            ->delete();

                        DB::table('kunder_kontaktperson_temp')->insert(array('kunde_id'=>@$input['kunde_select'],
                                                                            'mobiltelefon' =>'',
                                                                            'navn'=>@$input["kontaktperson"],
                                                                            'telefon'=>'',
                                                                            'email'=>''));
                    }

                }

                DB::table('tilbud_temp')
                    ->where('tilbud_temp.id','=', @$input['tilbud_id'])
                    ->where('company_id','=',@$fetchCompany->id)
                    ->update(array(
                    'titel' => @$input['txttitel'],
                    'kundeid' => @$input['kunde_select'],
                    'status' => @$input['selStatus'],
                    'ren_hverdag' => @$input['hverdageBase'],
                    'tilbudRettet' => mktime(0,0, 0, @date('m'), @date('d'), @date('Y')),
                ));
                // echo "AAAAA = ". $input['kunde_select'] ;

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

    //start tommorrow 
    public function opretTilbud(Request $request ,$id=false)
    { 
        
        $input = array();
        
        $input = $request->post();
 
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
        // if(!empty($input['offer_name']) && $input['offer_name'] == 'vindues'){
        //     $input['dokumenterSorted_cus_smp_new'] = 'skab_forside,skab_vindue';        
        // }
        // else if(!empty($input['offer_name']) && $input['offer_name'] == 'hoved'){ 
        //     $input['dokumenterSorted_cus_smp_new'] = 'skab_forside,skab_hoved';        
        // }
        // else if(!empty($input['offer_name']) && $input['offer_name'] == 'gulv'){
        //     $input['dokumenterSorted_cus_smp_new'] = 'skab_forside,skab_gulv';        
        // }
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
                                        'companies.setting_lokaletypes_programcode',
                                        'companies.setting_payment',
                                        'companies.c_modul_basisydelse'));
        if($fetchCompany->member_ship == 'pro')
        {                            
            $input['basisydelse1_txt'] = str_replace(',', '.',@$input['basisydelse1_txt']);
            $input['basisydelse2_txt'] = str_replace(',', '.',@$input['basisydelse2_txt']);
            $input['basisydelse3_txt'] = str_replace(',', '.',@$input['basisydelse3_txt']);
        }
        else
        {
            $input['basisydelse1_txt'] = 0;
            $input['basisydelse2_txt'] = 0;
            $input['basisydelse3_txt'] = 0;
        }

        
        // echo "<pre>";
        // print_r(@$input["basisydelse1_cb"]);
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
            //Luqman Arshad code
            try { 
                DB::beginTransaction();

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
                        //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                        if($fetchCompany->member_ship == "pro")
                        {
                            $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                            
                            if(!empty($subs))
                                $verify_kunder = 1;
                        }
                        else
                        {
                            //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                            //	CHECKING BY TABLE COUNT
                            //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                            $kunder_count = DB::table('kunder')
                                                ->where('company_id', '=', $fetchCompany->id)
                                                ->count();
                            
                            if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                            {
                                $verify_kunder = 1;
                            }
                            else
                            {
                                
                                //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
                $dokumenterSorted_cus_smp_new = '';
                if(!empty($input["dokumenterSorted_cus_smp_new4"]))
                {
                    $dokumenterSorted_cus_smp_new = @$input["dokumenterSorted_cus_smp_new4"];
                }
                else if(!empty($input["dokumenterSorted_cus_smp_new3"]))
                {
                    $dokumenterSorted_cus_smp_new = @$input["dokumenterSorted_cus_smp_new3"];
                }
                else if(!empty($input["dokumenterSorted_cus_smp_new2"]))
                {
                    $dokumenterSorted_cus_smp_new = @$input["dokumenterSorted_cus_smp_new2"];
                }
                else
                {
                    $dokumenterSorted_cus_smp_new = @$input["dokumenterSorted_cus_smp_new"];
                }  
               
                // DB::enableQueryLog();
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
                    'dokumenterSorted_cus_smp_new' => @$dokumenterSorted_cus_smp_new,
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
                    $tilbud_for_delete = DB::table('tilbud_temp')
                                        ->where('id','=', $tilbudId)
                                        ->where('company_id','=',$fetchCompany->id)
                                        ->first();
                    $tilbud_kunde_id = $tilbud_for_delete->kundeid;
                    DB::table('kunder_temp')->where('id','=',$tilbud_kunde_id)->delete();
                    DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',$tilbud_kunde_id)->delete();
                }
                
                DB::table('tilbud_temp')
                    ->where('id','=',$tilbudId)
                    ->where('company_id','=',$fetchCompany->id)
                    ->delete();
                // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
                DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
                DB::table('tilbud_details')
                    ->where('tilbud_temp_id','=',$tilbudId)
                    ->where('company_id','=',$fetchCompany->id)
                    ->update(array(
                                    'tilbud_temp_id' => 0,
                                    'tilbud_id' => $offerId
                                    ));
            //$lastQuery = DB::getQueryLog();
            // dd($lastQuery);
                DB::commit();
                return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');
            
            } catch (\Exception $e) {
                DB::rollBack();  
                // Log the exception if needed
                \Log::error('Error creating tilbud: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Something went wrong. Please try again.');
            }
        }
        else
        {

                
            //	IF SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE

            
            if($fetchCompany->member_ship == "pro")
            {  
                // Luqman arshad code
                try { 
                    DB::beginTransaction();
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
                                //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                                if($fetchCompany->member_ship == "pro")
                                {
                                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                    
                                    if(!empty($subs))
                                        $verify_kunder = 1;
                                }
                                else
                                {
                                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                    //	CHECKING BY TABLE COUNT
                                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                    $kunder_count = DB::table('kunder')
                                                        ->where('company_id', '=', $fetchCompany->id)
                                                        ->count();
                                    
                                    if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                    {
                                        $verify_kunder = 1;
                                    }
                                    else
                                    {
                                        
                                        //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
                                if(auth()->user()->role === 'salg'){
                                        $kunder_user_role = 'salg';
                                        $user_idFk = auth()->user()->id;
                                        $salg_assign_user_idFk = auth()->user()->id;
                                    }else{
                                        $kunder_user_role = "NULL";
                                        $user_idFk = "NULL";
                                        $salg_assign_user_idFk = "NULL";
                                    }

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
                                    'kunder_user_role' => $kunder_user_role,
                                    'salg_assign_user_idFk'=> $salg_assign_user_idFk,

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
                            'materialer_cb' => @$input["materialer_cb"],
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
                                $tilbud_for_delete = DB::table('tilbud_temp')
                                                        ->where('id','=', $tilbudId)
                                                        ->where('company_id','=',$fetchCompany->id)
                                                        ->first();
                                $tilbud_kunde_id = $tilbud_for_delete->kundeid;
                                DB::table('kunder_temp')->where('id','=',$tilbud_kunde_id)->delete();
                                DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',$tilbud_kunde_id)->delete();
                            }
                            
                            DB::table('tilbud_temp')
                                ->where('id','=',$tilbudId)
                                ->where('company_id','=',$fetchCompany->id)
                                ->delete();
                            // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
                            DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
                            DB::table('tilbud_details')
                                ->where('tilbud_temp_id','=',$tilbudId)
                                ->where('company_id','=',$fetchCompany->id)
                                ->update(array(
                                                'tilbud_temp_id' => 0,
                                                'tilbud_id' => $offerId
                                                ));
                            DB::commit();
                            return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');
                        }
                    }
                } catch (\Exception $e) {
                    DB::rollBack();  
                    // Log the exception if needed
                    \Log::error('Error creating tilbud: ' . $e->getMessage());
                    return redirect()->back()->with('error', 'Something went wrong. Please try again.');
                }
            }
            else
            {
              
            // Luqman arshad code
                try {
                    DB::beginTransaction();
                    // die('333333333333333333333333333333');
                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                    //	CHECKING BY TABLE COUNT
                    //	IF COMPANY CREATE ANY TILBUD AS PER REQUIREMENTS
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
                                //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                                if($fetchCompany->member_ship == "pro")
                                {
                                    $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                    
                                    if(!empty($subs))
                                        $verify_kunder = 1;
                                }
                                else
                                {
                                    //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                    //	CHECKING BY TABLE COUNT
                                    //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                    $kunder_count = DB::table('kunder')
                                                        ->where('company_id', '=', $fetchCompany->id)
                                                        ->count();
                                    
                                    if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                    {
                                        $verify_kunder = 1;
                                    }
                                    else
                                    {
                                        
                                        //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
                                if(auth()->user()->role === 'salg'){
                                        $kunder_user_role = 'salg';
                                        $user_idFk = auth()->user()->id;
                                        $salg_assign_user_idFk = auth()->user()->id;
                                    }else{
                                        $kunder_user_role = "NULL";
                                        $user_idFk = "NULL";
                                        $salg_assign_user_idFk = "NULL";
                                    }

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
                                    'kunder_user_role' => $kunder_user_role,
                                  
                                    'salg_assign_user_idFk'=> $salg_assign_user_idFk,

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
                                $tilbud_for_delete = DB::table('tilbud_temp')
                                                        ->where('id','=', $tilbudId)
                                                        ->where('company_id','=',$fetchCompany->id)
                                                        ->first();
                                $tilbud_kunde_id = $tilbud_for_delete->kundeid;
                                DB::table('kunder_temp')
                                    ->where('id','=',$tilbud_kunde_id)
                                    ->delete();
                                DB::table('kunder_kontaktperson_temp')->where('kunde_id','=',$tilbud_kunde_id)->delete();
                            }
                            
                            DB::table('tilbud_temp')
                                ->where('id','=',$tilbudId)
                                ->where('company_id','=',$fetchCompany->id)
                                ->delete();
                            // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
                            DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
                            DB::table('tilbud_details')
                                ->where('tilbud_temp_id','=',$tilbudId)
                                ->where('company_id','=',$fetchCompany->id)
                                ->update(array(
                                                'tilbud_temp_id' => 0,
                                                'tilbud_id' => $offerId
                                                ));

                            return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');
                        }
                    }
                    else
                    {
                        //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
                        $verify = $this->verifyKunderSubscription($fetchCompany->id, $fetchCompany->member_ship, 'tilbud');   
                        
                        //	IF PAYMENT EXIST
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
                                    //	IF COMPANY SUBSCRIPTION TYPE IS PRO, LET IT CONTINUE
                                    if($fetchCompany->member_ship == "pro")
                                    {
                                        $subs = $this->verifyKunderSubscription($fetchCompany->id, 'pro');
                                        
                                        if(!empty($subs))
                                            $verify_kunder = 1;
                                    }
                                    else
                                    {
                                        //	FIRST TIME COMPANY CREATE AND SUBSCRIPTION TYPE IS OTHER THAN PRO
                                        //	CHECKING BY TABLE COUNT
                                        //	IF COMPANY CREATE ANY KUNDE AS PER REQUIREMENTS
                                        $kunder_count = DB::table('kunder')
                                                            ->where('company_id', '=', $fetchCompany->id)
                                                            ->count();
                                        
                                        if($kunder_count < Config::get('stripe.company_startup_kunde_limit'))
                                        {
                                            $verify_kunder = 1;
                                        }
                                        else
                                        {
                                            
                                            //	CHECKING IF ANY SUBSCRIPTION/PAYMENT EXIST FOR THIS COMPANY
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
                                    if(auth()->user()->role === 'salg'){
                                        $kunder_user_role = 'salg';
                                        $user_idFk = auth()->user()->id;
                                        $salg_assign_user_idFk = auth()->user()->id;
                                    }else{
                                        $kunder_user_role = "NULL";
                                        $user_idFk = "NULL";
                                        $salg_assign_user_idFk = "NULL";
                                    }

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
                                        'kunder_user_role' => $kunder_user_role,
                                        'salg_assign_user_idFk'=> $salg_assign_user_idFk,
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
                                
                                DB::table('tilbud_temp')
                                    ->where('id','=',$tilbudId)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->delete();
                                // DB::table('tilbud_details')->where('tilbud_temp_id','=',$tilbudId)->delete();
                                DB::table('skabeloner_temp')->where('titel','=',$tilbudId)->delete();
                                DB::table('tilbud_details')
                                    ->where('tilbud_temp_id','=',$tilbudId)
                                    ->where('company_id','=',$fetchCompany->id)
                                    ->update(array(
                                                    'tilbud_temp_id' => 0,
                                                    'tilbud_id' => $offerId
                                                    ));
                                DB::commit();               
                                return Redirect::to('tilbud/tekstnew/'.$offerId.'/e');                
                            }
                        } 
                    }
                } catch (\Exception $e) {      
                    DB::rollBack();  
                    // Log the exception if needed
                    \Log::error('Error creating tilbud: ' . $e->getMessage());
                    return redirect()->back()->with('error', 'Something went wrong. Please try again.');
                }
                 
            }
        }
    
    }
    // public function opretVinduespoleringTilbud(Request $request)
    // {
    //     $input = array();
    //     $input = $request->post();
    //  dd($input);
    // }
    function getTokenUrl(){
        echo csrf_token();
    }

    function savedLokaleDays(Request $request)
    {
        $input = array();
        $input = @$request->post();

        $fetchCompany = array();
        $fetchCompany = $this->fetchCompany();
        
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
                    $id = DB::table('tilbud_details')->insertGetId(array(
                                                                            'lokalerDays' => json_encode($lokalerDaysArr),
                                                                            'hverdag' => $find_index,
                                                                            'tilbud_temp_id' => $tilbud_id,
                                                                            'row_key' => $row_key,
                                                                            'company_id' => $fetchCompany->id
                                                                        ));
                }
            }
            else 
            {
                if(isset($find_index) && $find_index > 0)
                {
                    DB::table('tilbud_details')
                    ->where('id','=',@$id)
                    ->where('company_id','=',$fetchCompany->id)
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
                $tilbud_id = DB::table('tilbud')->insertGetId(array());
            }
            if($id == 0)
            {
                if(isset($find_index) && $find_index > 0)
                {
                    $id = DB::table('tilbud_details')->insertGetId(array(
                                                                            'lokalerDays' => json_encode($lokalerDaysArr),
                                                                            'hverdag' => $find_index,
                                                                            'tilbud_id' => $tilbud_id,
                                                                            'row_key' => $row_key,
                                                                            'company_id' => $fetchCompany->id
                                                                        ));
                }
            }
            else 
            {
                if(isset($find_index) && $find_index > 0)
                {
                    DB::table('tilbud_details')
                    ->where('company_id','=',$fetchCompany->id)
                    ->where('id','=',@$id)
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
            $fetchCompany = array();
            $fetchCompany = $this->fetchCompany();
            if(!empty(@$input['tdid']) && @$input['tdid'] != 'lokaltid')
            {
                    DB::table('tilbud_details')
                        ->where('id','=',@$input['tdid'])
                        ->where('company_id','=',$fetchCompany->id)
                        ->update(array(
                                        'hverdag' => @$input['hverdag'],
                                        'lokalerDays' => @$input['lokalerDays']
                                    )); 
                if(@$input['tilbud_type'] == 'C')
                {
                    DB::table('tilbud_temp')
                        ->where('id','=',@$input['tilbud_id'])
                        ->where('company_id','=',$fetchCompany->id)
                        ->update(array(
                                        'ren_hverdag' => @$input['hverdageBase']
                                    )); 
                }
                else 
                {
                    DB::table('tilbud')
                        ->where('id','=',@$input['tilbud_id'])
                        ->where('company_id','=',$fetchCompany->id)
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
    
}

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
use PDF;
// use Input;


use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Google\Cloud\Translate\V2\TranslateClient;

class TranslatorController extends Controller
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

    public function index(Request $request, $ln)
    {
        $input = array();
        $txt = $request->input('txt');
         
        $txt = str_replace('Æ', '&#198;', $txt);
        $txt = str_replace('Ø', '&#216;', $txt);
        $txt = str_replace('Å', '&#197;', $txt);
        $txt = str_replace('æ', '&#230;', $txt);
        $txt = str_replace('Æ', '&#198;', $txt);
        $txt = str_replace('ø', '&#248;', $txt);
        $txt = str_replace('å', '&#229;', $txt);
        if(isset($ln) && !empty($ln))
        {
            if($ln == 'da'){
                $default_ln = 'en';
            }
            else
            {
                $default_ln = 'da';
            }
        }
        else
        {
            $ln = 'da';
            $default_ln = 'en';
        }

        /*$txt = str_replace('Æ', '&#198;', $txt);
        $txt = str_replace('Ø', '&#216;', $txt);
        $txt = str_replace('Å', '&#197;', $txt);
        $txt = str_replace('æ', '&#230;', $txt);
        $txt = str_replace('Æ', '&#198;', $txt);
        $txt = str_replace('ø', '&#248;', $txt);
        $txt = str_replace('å', '&#229;', $txt);

        if(isset($ln) && !empty($ln))
        {
            if($ln == 'da'){
                $default_ln = 'en';
            }
            else
            {
                $default_ln = 'da';
            }
        }
        else
        {
            $ln = 'da';
            $default_ln = 'en';
        }*/
        // echo public_path('../keyfile/logical-dream-289609-bf574499bcfe.json');
        // die();

        if(!empty($txt)) {
            $translate = new TranslateClient([
                'keyFilePath' => public_path('../keyfile/logical-dream-289609-bf574499bcfe.json')
            ]);

            $result = $translate->translate($txt, [
                'source' => "da",       // input lang code
                'target' => "en"        // output lang code
            ]);
            // if($_GET['nofont']=='1'){
            //     echo $result['text'];
            // } else {
                echo $result['text'];
            // }
            // echo "<font><font>".$result['text'] . "</font></font>";

//        return view('translator/translate_live', [
//            'txt'        => $txt,
//            'ln'         => $ln,
//            'default_ln' => $default_ln
//        ]);
    }
}
}

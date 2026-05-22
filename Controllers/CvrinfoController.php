<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;


use Config;
use Redirect;
use Session;

class CvrinfoController extends Controller
{
    public function info($search, Request $request)
    {

//        dump($request->Input());
//        dump($request->Input('skip'));

        if(!empty($search)) {

            $retArr = array();

                $search2 = (int)$search;
                if ($search2 == $search) {

                    if (!empty($request->Input('skip'))) {
                        $skip = strip_tags(stripslashes($request->Input('skip')));

                        $result2 = DB::table('companies')
                            ->where('c_cvr', '=',$search)
                            ->where('c_email', '!=',$skip)
                            ->first(['c_cvr']);
                    } else {
                        $result2 = DB::table('companies')
                            ->where('c_cvr', '=',$search)
                            ->first(['c_cvr']);
                    }

                    if (!is_null($result2) > 0) {
                        $retArr['error'] = "CVR findes allerede";
                        echo json_encode($retArr);
                    } else {
                        echo $this->cvrapi($search, 'dk');
                    }
                } else {
                    $retArr['error'] = 'Ugyldig CVR';
                    echo json_encode($retArr);
                }


        }
    }

    function cvrapi($vat, $country)
    {

        // Strip all other characters than numbers
        $vat = preg_replace('/[^0-9]/', '', $vat);


        // Check whether VAT-number is invalid
        if( empty($vat) )
        {

            // Print error message
            return('Venligst angiv et CVR-nummer.');

        }else{

            // Start cURL
            $ch = curl_init();

            // Set cURL options
            curl_setopt( $ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; rv:1.7.3) Gecko/20041001 Firefox/0.10.1" );
            curl_setopt($ch, CURLOPT_URL, 'http://cvrapi.dk/api?search=' . $vat . '&country=' . $country);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt( $ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; rv:1.7.3) Gecko/20041001 Firefox/0.10.1" );
            curl_setopt($ch, CURLOPT_USERAGENT, 'clebiz for cleaning services');

            // Parse result
            $result = curl_exec($ch);

            // Close connection when done
            curl_close($ch);

            // Return our decoded result
            return $result;

        }

    }

}
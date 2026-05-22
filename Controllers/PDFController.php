<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use setasign\Fpdi\Fpdi;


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

class PDFController extends Controller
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

    public function index()
    {

        return view('/test/dashboard', []);
    }

    public function generatePDF(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');
        $input = array();
        $input = $request->input();

        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();
        // $data = [
        //     'title' => 'First PDF for Coding Driver',
        //     'heading' => 'Hello from Coding Driver Imran 245345345345',
        //     'content' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry`s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.'        
        //       ];
  
        // $pdf = PDF::loadView('test/generate_pdf', $data)->setpaper('A4', 'portrait');
        // $html = '<!DOCTYPE html>
        // <html>
        // <head>
        //     <title>Generate Pdf</title>
        // </head>
        // <body>
        //   <h1>Hello from Coding Driver Imran 245345345345</h1>
        //   <div>
        //      <p>Khan Sab. Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry`s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
        //   </div>
        // </body>
        // </html>';

        $file = public_path('dokumenters/'.$input["X"].'/tilbud/'.$input["I"].'/gltest.txt');

        // echo $file;
        // die();
        if(is_file($file))
        {
            $content = file_get_contents($file);
            $decode = json_decode($content);
            foreach($decode as $d)
	        {
	            if(!empty($d->html)) {
                    $html = '';
                    $html = str_replace('\"', '"', $d->html);

                    $html = str_replace('https://','http://',$html);
                    $html = str_replace('app.test.clebiz.dk','app.clebiz.dk',$html);

                    $html = str_replace('test.clebiz.dk/app/public','app.clebiz.dk',$html);

                    $pdf = PDF::loadHtml($html)->setOptions(['isRemoteEnabled'=> true,'fontHeightRatio'=> 1.0])->setpaper('A4', 'portrait');
                    file_put_contents(public_path("dokumenters/" . $_GET["X"] . '/tilbud/' . $_GET["I"] . '/' . $d->fil . '.pdf'), $pdf->output());
                }
            }
            return Redirect::to('test-dashboard')->with('message','Generated successfully');
        }
        else 
        {
            return Redirect::to('test-dashboard')->with('warning','error');
        }
        // return $pdf->output();
        // return $pdf->save('/path-to/my_stored_file.pdf')->stream();
        // return $pdf->download('codingdriver.pdf');
        // return view('/test/dashboard', []);
    }

    public function generatePrviewPDF(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');
        $input = array();
        $input = $request->input();


        $file = public_path('previews/'.$input["X"].'/tilbud/'.$input["I"].'/gltest.txt');

        if(is_file($file))
        {
            $content = file_get_contents($file);
            $decode = json_decode($content);
            foreach($decode as $d)
            {
                if(!empty($d->html)) {
                    $html = '';
                    $html = str_replace('\"', '"', $d->html);

                    $html = str_replace('https://','http://',$html);
                    $html = str_replace('app.test.clebiz.dk','app.clebiz.dk',$html);

                    $html = str_replace('test.clebiz.dk/app/public','app.clebiz.dk',$html);

                    $pdf = PDF::loadHtml($html)->setOptions(['isRemoteEnabled'=> true,'fontHeightRatio'=> 1.0])->setpaper('A4', 'portrait');
                    file_put_contents(public_path("previews/" . $_GET["X"] . '/tilbud/' . $_GET["I"] . '/' . $d->fil . '.pdf'), $pdf->output());
                }
            }
            return Redirect::to('test-dashboard')->with('message','Generated successfully');
        }
        else 
        {
            return Redirect::to('test-dashboard')->with('warning','error');
        }
        // return $pdf->output();
        // return $pdf->save('/path-to/my_stored_file.pdf')->stream();
        // return $pdf->download('codingdriver.pdf');
        // return view('/test/dashboard', []);
    }


    public function mergePDF($comp_hash, $tilbud_id) {
        set_time_limit(0);
        $filesToMerge = json_decode(file_get_contents('../dokumenters/'.$_GET["X"].'/tilbud/'.$_GET["I"].'/filer.txt'));

    }
    public function process(Request $request) {
        $file=Storage::disk('local')->put('first.pdf',file_get_contents('http://www.africau.edu/images/default/sample.pdf'));
        $file=Storage::disk('local')->put('second.pdf',file_get_contents('http://www.africau.edu/images/default/sample.pdf'));
        $files = [Storage::disk('local')->path("first.pdf"), Storage::disk('local')->path('second.pdf')];
        $this->merge($files,Storage::disk('local')->path('newtest.pdf'));
        return response()->file(Storage::disk('local')->path('newtest.pdf'));

    }

    public function merge($files, $outputPath)
    {
        $fpdi = new FPDI;
        foreach ($files as $file) {
            $filename  = $file;
            $count = $fpdi->setSourceFile($filename);
            for ($i=1; $i<=$count; $i++) {
                $template   = $fpdi->importPage($i);
                $size       = $fpdi->getTemplateSize($template);
                $fpdi->AddPage($size['orientation'], array($size['width'], $size['height']));
                $fpdi->useTemplate($template);
            }

        }
        $fpdi->Output($outputPath, 'F');
    }


public function singlPDF(Request $request){
        $inputs = $request->post();

        // echo "<pre>";
        // print_r($inputs);
        // echo "</pre>";
        // die();
        $cmp = md5($inputs["cmpID"]);
        $tilbutID = $inputs["tilbutID"];
        // $path = "./";
         $path = "dokumenters/";
         if(!file_exists($path)){
            mkdir($path);
         }
         $path .= $cmp;
         if(!file_exists($path)){
            mkdir($path);
         }

         $path .= "/preview";
         if(!file_exists($path)){
            mkdir($path);
         }
         $path .= "/".$tilbutID;
         if(!file_exists($path)){
            mkdir($path);
         }
         $path .= "/";

      $page_comt1="<style>@font-face{font-family:'gothambook';src:url('".secure_url('../storage/fonts/gothambook.ttf')."')format('truetype');}@font-face{font-family:'Gothambook';src:url('".secure_url('../storage/fonts/gothambook.ttf')."')format('truetype');}@font-face{font-family:'gothambold';src:url('".secure_url('../storage/fonts/gothambold.ttf')."') format('truetype');}@font-face{font-family:'gothambookb';font-style:bold;font-weight:bold;src:url('".secure_url('../storage/fonts/gothambook.ttf')."')format('truetype');}.pagebreak{page-break-before:always;}</style>";
   
       $content = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>'.$page_comt1.'</head><body>'.$inputs["singleContent"].'</body></html>';
       
       $content = str_replace('https://','http://',$content);

       $content = str_replace('app.test.clebiz.dk','app.clebiz.dk',$content);

       $content = str_replace('test.clebiz.dk/app/public','app.clebiz.dk',$content);
        if(strstr( $content, 'rotateCustomer1' ))
        {
            $content = str_replace('17px 0px 0px 52px','17px 0px 0px 60px',$content);
        }
        if(strstr( $content, 'rotateCustomer2' ))
        {
            $content = str_replace('60px 0px 0px 50px','60px 0px 0px 57px',$content);
        }
        if(strstr( $content, 'rotateCustomer3' ))
        {
            $content = str_replace('104px 0px 0px 48px','104px 0px 0px 55px',$content);
        }
    //    $content = str_replace('https://app.clebiz.dk/', '',$content);
         
       
    //    echo $content;
    //    exit;

       $pdf = PDF::setpaper('A4', 'portrait')
                    ->setOptions(['isRemoteEnabled'=> true,'fontHeightRatio'=> 1.0])
                    ->loadHtml($content);
        $pdf->save($path.'preview.pdf');
      
       echo json_encode(['url'=>$path."preview.pdf",'status'=>1]);
   }
  
}


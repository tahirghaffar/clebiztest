@extends('layouts.oldtemplate')
@section('content')
<?php
$tilbud = DB::table('tilbud')->where('company_id','=',$fetchCompany->id)->where('id','=',$id)->first();

$kunde = DB::table('kunder')->where('company_id','=',$fetchCompany->id)->where('id','=',$tilbud->kundeid)->first();



$data = json_decode($tilbud->tilbudsData);
 
 
$skabelon = DB::table('skabeloner')->where('titel','=',$tilbud->id)->where('company_id','=',$fetchCompany->id)->orderBy('id','DESC')->first();

if($skabelon->relation!=3 && $skabelon->relation!=4 && $skabelon->relation!=5 && $skabelon->relation!=6 && $skabelon->relation!=7 && $skabelon->relation!=8 && $skabelon->relation!=9 && $skabelon->relation!=10)
{ 
  
	$custom_template=$skabelon->relation==1? true: false;


	if($custom_template){
 

		foreach(explode(",",$data->dokumenterSorted_cus) as $d)
		{
			if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'intro') { $n = 'Index'; }
				if(substr($d, 5) == 'tilbud') { $n = 'Introduktionsbrev'; }
				if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
				if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
				if(substr($d, 5) == 'nservice' || substr($d, 5) == 'NService') { $n = 'Service'; }
				if(substr($d, 5) == 'bleg') { $n = 'Bilag'; }
				if(substr($d, 5) == 'eservice' || substr($d, 5) == 'EService') { $n = 'Service Aftale'; }
				if(substr($d, 5) == 'Kviltest' || substr($d, 5) == 'kviltest' ) { $n = 'Kvalitet'; }
				if(substr($d, 5) == 'Miljo' || substr($d, 5) == 'miljo' ) { $n = 'Miljø'; }
				if(substr($d, 5) == 'Personal' || substr($d, 5) == 'personal' ) { $n = 'Personale'; }


				$sider[] = array(
					'id' => substr($d, 5),
					'callid' => 'content'.ucfirst(substr($d, 5)),
					'type' => $d[0],
					'navn' => $n
					);

					
				
			}
			else {
				
				$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
				$sider[] = array(
						'id' => substr($d, 4),
						'callid' => $dok->titel, //NaVN
						'type' => $d[0],
						'ref' => $dok->filnavn, //Pdf
						'navn' => $dok->titel
						);
			}
			
		}
		if (!in_array('skab_aftale',explode(",",$data->dokumenterSorted_cus))) //tjek for Vinduer, Hoved, Gulv

		{ 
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
				'type' => 's',
				'navn' => 'Vinduespolering'
				);
			}
			
			if($data->priceGulv > 0)
			{
				$sider[] = array(
				'id' => 'gulv',
				'callid' => 'contentGulv',
				'type' => 's',
				'navn' => 'Gulv'
				);
			}

			if($data->extraHoved > 0)
			{
				$sider[] = array(
				'id' => 'hoved',
				'callid' => 'contentHoved',
				'type' => 's',
				'navn' => 'Hovedrengøring'
				);
			}
			
		}


		}else{

 
		foreach(explode(",",$data->dokumenterSorted) as $d)
		{  
			if($d[0] == "s"){ 
				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'intro') { $n = 'Introduktionsbrev'; }
				if(substr($d, 5) == 'tilbud') { $n = 'Tilbudsspecifikation'; }
				if(substr($d, 5) == 'service') { $n = 'Servicebeskrivelse'; }
				if(substr($d, 5) == 'rengoring') { $n = 'Rengøringsinstruktion'; }
				if(substr($d, 5) == 'aftale') { $n = 'Serviceaftale'; }



				$sider[] = array(
					'id' => substr($d, 5),
					'callid' => 'content'.ucfirst(substr($d, 5)),
					'type' => $d[0],
					'navn' => $n
					);
					
				if(substr($d, 5) == "aftale") //tjek for Vinduer, Hoved, Gulv
				{ 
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
					}
					
					if($data->priceGulv > 0)
					{
						$sider[] = array(
						'id' => 'gulv',
						'callid' => 'contentGulv',
						'type' => $d[0],
						'navn' => 'Gulv'
						);
					}

					if($data->extraHoved > 0)
					{  
						$sider[] = array(
						'id' => 'hoved',
						'callid' => 'contentHoved',
						'type' => $d[0],
						'navn' => 'Hovedrengøring'
						);
					}
					
				} 
			}
			else {
			
				$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
				$sider[] = array(
						'id' => substr($d, 4),
						'callid' => $dok->titel, //NaVN
						'type' => $d[0],
						'ref' => $dok->filnavn, //Pdf
						'navn' => $dok->titel
						);
			}
			
		}

	 

			if (!in_array('skab_aftale',explode(",",$data->dokumenterSorted))) //tjek for Vinduer, Hoved, Gulv

					{  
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
							'type' => 's',
							'navn' => 'Vinduespolering'
							);
						}
						
						if($data->priceGulv > 0)
						{
							$sider[] = array(
							'id' => 'gulv',
							'callid' => 'contentGulv',
							'type' => 's',
							'navn' => 'Gulv'
							);
						}
					 
						 
						if($data->offer_name == 'hoved'){

 							if($data->extraHoved > 0)
							{
								$sider[] = array(
								'id' => 'hoved',
								'callid' => 'contentHoved',
								'type' => 's',
								'navn' => 'Hovedrengøring'
								);
							}
							
						}
						
					}
			}
}
else if($skabelon->relation!=3 && $skabelon->relation==4)
{

	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
	{
		if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'index') { $n = 'Index'; }
				if(substr($d, 5) == 'intro') { $n = 'Intro'; }
				if(substr($d, 5) == 'profil') { $n = 'Profil'; }
				if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
				if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
				if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
				if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
				if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
				if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
				if(substr($d, 5) == 'personal') { $n = 'Personale'; }
				if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
				

			$sider[] = array(
				'id' => substr($d, 5),
				'callid' => 'content'.ucfirst(substr($d, 5)),
				'type' => $d[0],
				'navn' => $n
				);

				
			
		}
		else {
			
			$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
			$sider[] = array(
					'id' => substr($d, 4),
					'callid' => $dok->titel, //NaVN
					'type' => $d[0],
					'ref' => $dok->filnavn, //Pdf
					'navn' => $dok->titel
					);
		}
		
	}
	if (!in_array('skab_aftale',explode(",",$data->dokumenterSorted_cus_smp_new))) //tjek for Vinduer, Hoved, Gulv

			{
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
					'type' => 's',
					'navn' => 'Vinduespolering'
					);
				}
				
				if($data->priceGulv > 0)
				{
					$sider[] = array(
					'id' => 'gulv',
					'callid' => 'contentGulv',
					'type' => 's',
					'navn' => 'Gulv'
					);
				}

				if($data->extraHoved > 0)
				{
					$sider[] = array(
					'id' => 'hoved',
					'callid' => 'contentHoved',
					'type' => 's',
					'navn' => 'Hovedrengøring'
					);
				}
				
			}
}
else if($skabelon->relation!=3 && $skabelon->relation==5)
{

	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
	{
		if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'index') { $n = 'Index'; }
				if(substr($d, 5) == 'intro') { $n = 'Intro'; }
				if(substr($d, 5) == 'profil') { $n = 'Profil'; }
				if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
				if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
				if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
				if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
				if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
				if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
				if(substr($d, 5) == 'personal') { $n = 'Personale'; }
				if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
				

			$sider[] = array(
				'id' => substr($d, 5),
				'callid' => 'content'.ucfirst(substr($d, 5)),
				'type' => $d[0],
				'navn' => $n
				);

				
			
		}
		else {
			
			$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
			$sider[] = array(
					'id' => substr($d, 4),
					'callid' => $dok->titel, //NaVN
					'type' => $d[0],
					'ref' => $dok->filnavn, //Pdf
					'navn' => $dok->titel
					);
		}
		
	}
	if (!in_array('skab_aftale',explode(",",$data->dokumenterSorted_cus_smp_new))) //tjek for Vinduer, Hoved, Gulv

			{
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
					'type' => 's',
					'navn' => 'Vinduespolering'
					);
				}
				
				if($data->priceGulv > 0)
				{
					$sider[] = array(
					'id' => 'gulv',
					'callid' => 'contentGulv',
					'type' => 's',
					'navn' => 'Gulv'
					);
				}

				if($data->extraHoved > 0)
				{
					$sider[] = array(
					'id' => 'hoved',
					'callid' => 'contentHoved',
					'type' => 's',
					'navn' => 'Hovedrengøring'
					);
				}
				
			}
}else if($skabelon->relation!=3 && $skabelon->relation==6)
{

	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
	{
		if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'index') { $n = 'Index'; }
				if(substr($d, 5) == 'intro') { $n = 'Intro'; }
				if(substr($d, 5) == 'profil') { $n = 'Profil'; }
				if(substr($d, 5) == 'rengoring') { $n = 'Kundecenter'; }
				if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
				if(substr($d, 5) == 'nservice') { $n = 'Serviceplan'; }
				if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
				if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
				if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
				if(substr($d, 5) == 'personal') { $n = 'Personale'; }
				if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
				

			$sider[] = array(
				'id' => substr($d, 5),
				'callid' => 'content'.ucfirst(substr($d, 5)),
				'type' => $d[0],
				'navn' => $n
				);

				
			
		}
		else {
			
			$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
			$sider[] = array(
					'id' => substr($d, 4),
					'callid' => $dok->titel, //NaVN
					'type' => $d[0],
					'ref' => $dok->filnavn, //Pdf
					'navn' => $dok->titel
					);
		}
		
	}
	if (!in_array('skab_aftale',explode(",",$data->dokumenterSorted_cus_smp_new))) //tjek for Vinduer, Hoved, Gulv

			{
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
					'type' => 's',
					'navn' => 'Vinduespolering'
					);
				}
				
				if($data->priceGulv > 0)
				{
					$sider[] = array(
					'id' => 'gulv',
					'callid' => 'contentGulv',
					'type' => 's',
					'navn' => 'Gulv'
					);
				}

				if($data->extraHoved > 0)
				{
					$sider[] = array(
					'id' => 'hoved',
					'callid' => 'contentHoved',
					'type' => 's',
					'navn' => 'Hovedrengøring'
					);
				}
				
			}
}
else if($skabelon->relation!=3 && $skabelon->relation==7)
{

	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
	{
		if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'vindue') { $n = 'Vinduespolering'; }
				

			$sider[] = array(
				'id' => substr($d, 5),
				'callid' => 'content'.ucfirst(substr($d, 5)),
				'type' => $d[0],
				'navn' => $n
				);

				
			
		}
		else {
			
			$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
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
else if($skabelon->relation!=3 && $skabelon->relation==8)
{

	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
	{
		if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'hoved') { $n = 'Hovedrengøring'; } 
				

			$sider[] = array(
				'id' => substr($d, 5),
				'callid' => 'content'.ucfirst(substr($d, 5)),
				'type' => $d[0],
				'navn' => $n
				);

				
			
		}
		else {
			
			$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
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
else if($skabelon->relation!=3 && $skabelon->relation==9)
{

	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
	{
		if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'gulv') { $n = 'Gulv'; }
				

			$sider[] = array(
				'id' => substr($d, 5),
				'callid' => 'content'.ucfirst(substr($d, 5)),
				'type' => $d[0],
				'navn' => $n
				);

				
			
		}
		else {
			
			$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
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
else if($skabelon->relation!=3 && $skabelon->relation==10)
{
	
$lokalerTotal_db = DB::table('tilbud_details')
                ->where('tilbud_id','=', $tilbud->id)
                ->orderBy('row_index', 'ASC')
                ->orderBy('id', 'ASC')
                ->get();   
	$lokalerTotal = $lokalerTotal2 = array();
            foreach($lokalerTotal_db as $i=>$l2)
            {
                $lokalerTotal[$i]["lokalebetegnelse"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse));
                $lokalerTotal[$i]["lokalebetegnelse_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->lokalebetegnelse_trans));
                $lokalerTotal[$i]["kvm"] = number_format($l2->kvm,2,",",".");
                $lokalerTotal[$i]["hverdag"] = $l2->hverdag;
                $lokalerTotal[$i]["floortypecode"] = $l2->floortype.'.'.$l2->floorcode;
                $lokalerTotal[$i]["bemaerkning"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning));
                $lokalerTotal[$i]["bemaerkning_trans"] = str_replace('&#39;', "`", str_replace("'", "`", $l2->bemaerkning_trans));
                $lokalerTotal[$i]["sideskift_val"] = $l2->sideskift_val;
            }
	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
    {
        // Check if the document type is 's'
        if(isset($d[0]) && !empty($d[0]) && $d[0] == "s")
        {
            $doc_id = substr($d, 5); // Store the document ID for cleaner code
            $n = ''; // Initialize $n

            // --- Document Name Mappings ---
            if($doc_id == 'forside') { $n = 'Forside'; }
            if($doc_id == 'index') { $n = 'Index'; }
            if($doc_id == 'intro') { $n = 'Intro'; }
            if($doc_id == 'profil') { $n = 'Profil'; }
            if($doc_id == 'hotline2') { $n = 'Økonomi'; }
            
            if($doc_id == 'rengoring') { $n = 'Kundecenter'; }
            if($doc_id == 'servicecenter') { $n = 'Servicecenter'; }
            
            // --- Document to insert after: Hotline ---
            if($doc_id == 'hotline') { $n = 'Hotline'; }
 
            if($doc_id == 'nservice') { $n = 'Serviceplan'; }
            if($doc_id == 'hotline3') { $n = 'Serviceplan, Haveservice'; }
            if($doc_id == 'serviceplanejendomsservice') { $n = 'Serviceplan, Ejendomsservice'; }
            if($doc_id == 'serviceplanvintertjeneste') { $n = 'Serviceplan, Vintertjeneste'; }
            if($doc_id == 'serviceaftalefacility') { $n = 'Service Aftale'; }
            if($doc_id == 'kviltest') { $n = 'Kvalitet'; }
            if($doc_id == 'miljo') { $n = 'Miljø'; }
            if($doc_id == 'personal') { $n = 'Personale'; }
            
            if($doc_id == 'vinduespolering') { $n = 'Vinduespolering'; }
            if($doc_id == 'gulv') { $n = 'Gulv'; }
            if($doc_id == 'hovedrengøring') { $n = 'Hovedrengøring'; }
			if($doc_id == 'ydelser') { $n = 'Ydelser'; }

            // --- 1. Push the current document entry (e.g., Hotline) ---
            $sider[] = array(
                'id' => $doc_id,
                'callid' => 'content'.ucfirst($doc_id),
                'type' => $d[0],
                'navn' => $n
            );

            $tjeckSider[] = 'content'.ucfirst($doc_id);


          
  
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

                if(!empty($data->extraHoved))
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
	if (!in_array('skab_aftale',explode(",",$data->dokumenterSorted_cus_smp_new))) //tjek for Vinduer, Hoved, Gulv

			{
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
					'type' => 's',
					'navn' => 'Vinduespolering'
					);
				}
				
				if($data->priceGulv > 0)
				{
					$sider[] = array(
					'id' => 'gulv',
					'callid' => 'contentGulv',
					'type' => 's',
					'navn' => 'Gulv'
					);
				}

				if($data->extraHoved > 0)
				{
					$sider[] = array(
					'id' => 'hoved',
					'callid' => 'contentHoved',
					'type' => 's',
					'navn' => 'Hovedrengøring'
					);
				}
				
			}
}
else
{      
	// Start Else Case
	foreach(explode(",",$data->dokumenterSorted_cus_smp_new) as $d)
	{ 
		if($d[0] == "s"){

				if(substr($d, 5) == 'forside') { $n = 'Forside'; }
				if(substr($d, 5) == 'index') { $n = 'Index'; }
				if(substr($d, 5) == 'intro') { $n = 'Intro'; }
				if(substr($d, 5) == 'profil') { $n = 'Profilbrochure'; }
				if(substr($d, 5) == 'service') { $n = 'Økonomi'; }
				if(substr($d, 5) == 'rengoring') { $n = 'Resumé'; }
				if(substr($d, 5) == 'nservice') { $n = 'Service'; }
				if(substr($d, 5) == 'eservice') { $n = 'Service Aftale'; }
				if(substr($d, 5) == 'kviltest') { $n = 'Kvalitet'; }
				if(substr($d, 5) == 'miljo') { $n = 'Miljø'; }
				if(substr($d, 5) == 'personal') { $n = 'Personale'; }
				if(substr($d, 5) == 'ydelser') { $n = 'Ydelser'; }
				

			$sider[] = array(
				'id' => substr($d, 5),
				'callid' => 'content'.ucfirst(substr($d, 5)),
				'type' => $d[0],
				'navn' => $n
				);

				
			
		}
		else {
			
			$dok = DB::table('dokumenter')->where('id','=',substr($d, 4))->where('company_id','=',$fetchCompany->id)->first();
			$sider[] = array(
					'id' => substr($d, 4),
					'callid' => $dok->titel, //NaVN
					'type' => $d[0],
					'ref' => $dok->filnavn, //Pdf
					'navn' => $dok->titel
					);
		}
		
	}
	if (!in_array('skab_aftale',explode(",",$data->dokumenterSorted_cus_smp_new))) //tjek for Vinduer, Hoved, Gulv

			{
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
					'type' => 's',
					'navn' => 'Vinduespolering'
					);
				}
				
				if($data->priceGulv > 0)
				{
					$sider[] = array(
					'id' => 'gulv',
					'callid' => 'contentGulv',
					'type' => 's',
					'navn' => 'Gulv'
					);
				}

				if($data->extraHoved > 0)
				{
					$sider[] = array(
					'id' => 'hoved',
					'callid' => 'contentHoved',
					'type' => 's',
					'navn' => 'Hovedrengøring'
					);
				}
				
			}
}


?>

<div class="side">
<div class="sidebar-wrapper">
@include('layouts.oldtemplate.sidebar')
</div>

<div class="sub-sidebar-wrapper">
<ul>
	<li ><a href="{{ secure_url('/tilbud') }}"> Se tilbud</a></li>
	<li><a href="{{ secure_url('/tilbud/opret') }}"> Opret tilbud</a></li>
	<li class='current'><a href="{{ secure_url('/tilbud/pdf/'.$id) }}">PDF</a></li>
</ul>
</div>
</div>
<div class="main-content">
<h2>PDF filer</h2>
@include('layouts.oldtemplate.alert')
<div class="row ">
<div class="col-lg-12 col-md-12 col-sm-12">
	

@if(isset($message))
{{ $message }}
@endif 

<div class="widget" >
	<form class="widget-content" >
			<table cellpadding="0" cellspacing="0" border="0" class="table table-responsive table-striped display" width="100%">
<thead>
	<tr>
		<th>Fil</th>
		<th>Hent</th>
	</tr>
</thead>
<tbody>
	<?php
	$test = 0;
	 
	?> 
	@foreach($sider as $s)
		@if($skabelon->relation!=3 && $skabelon->relation==10)
			@if(
				strtolower($s['id']) === 'nservice' &&
				(
					!is_array($lokalerTotal) ||
					count($lokalerTotal) <= 1 ||
					empty(trim($s['navn']))
				)
			)
				@continue
			@endif
		@endif
	@if(strlen($s["id"]) >= 1)
	<?php
	$test++;
	?>
	<tr>
		<th>
		{{$s["navn"]}}
		</th>
		
	@if($s["type"] == "s")
		
			
		<th>

			@if(is_file('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/skab_'.strtolower($s["id"]).'.pdf'))
			
			<a href="{{ asset('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/skab_'.strtolower($s["id"]).'.pdf') }}" target="_blank">Hent</a>
			@else
			<i>Ikke dannet</i>
			@endif
			</th>
	@else
	<th>
			@if(is_file('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"]))
		
			<a href="{{ asset('dokumenters/'.md5($fetchCompany->id).'/'.$s["ref"]) }}" target="_blank">Hent</a>
			@else
			<i>Findes ikke</i>
			@endif
		
		
		</th>
		
	@endif
	</tr>
	@endif
@endforeach

</tbody>

</table>

@if(is_file('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/SamletTilbud.pdf'))
<a href="{{ secure_url('/') }}/dokumenters/{{ md5($fetchCompany->id) }}/tilbud/{{ $id }}/SamletTilbud.pdf" target="_blank" class="col-md-12 btn btn-primary btn-lg">Hent samlet tilbud</a>

@elseif(is_file('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/filer.txt') && filesize('dokumenters/'.md5($fetchCompany->id).'/tilbud/'.$id.'/filer.txt') >= 5)
<a href="{{ secure_url('/') }}/pdf-gen/MergePDF.php?X={{ md5($fetchCompany->id) }}&I={{ $id }}" target="_blank" class="col-md-12 btn btn-primary btn-lg">Hent samlet tilbud</a>

@else
<a href="{{ secure_url('/') }}/tilbud/tekst/{{ $id }}"  class="col-md-12 btn btn-primary btn-lg">Dan tilbudsdokumenter</a>
@endif

	</div>


</div>
</div>

<script type="text/javascript" src=" {{ asset('/assets_old/page/js/jquery.min171.js')}}"></script>

</div>

<script type="text/javascript" src="{{ asset('/assets_old/page/js2/jquery-ui.min.js')}}"></script>

<script type="text/javascript" src="{{ asset('/assets_old/page/js/datatable.js')}}"></script>

@endsection
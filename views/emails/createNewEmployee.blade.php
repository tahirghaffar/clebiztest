<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type">
    <title>{{ $details['title'] }}</title>
  </head>
  <body bgcolor="#ffffff" style="margin: 0 auto;padding:0px;background-color: #ffffff;font-family: Tahoma, Helvetica,Sans-serif;font-size: 12px;">
		
		<table border="0" cellpadding="10" cellspacing="10" style="font-family:Tahoma, Helvetica, sans-serif; font-size:12px;width:100%;background-color:#ffffff" bgcolor="ffffff" width="100%">
    	<tr>
    	<td align="center" valign="top" style="width:100%;" width="100%">
		
		<table style="font-family:Tahoma, sans-serif; font-size:12px;width: 750px;background-color:#ffffff;" bgcolor="ffffff" width="750px" border="0" cellpadding="15" cellspacing="15">
        <tr>
        <td align="left">
				<img align="center" src="http://clebiz.dk/images/Emailbanner.jpg" style="width: 750px"/>
            <br>
            <br>				
				<div style="margin-left:10px">
				<font style="font-size:26px;color:#00324a;">
                    {{ $details['title'] }}
				</font><br/><br/>
				
				
				<font style="font-family:Verdana, Geneva, sans-serif;font-size:14px;">		
                Kære {{ $details["toname"] }} ({{ $details["tocompany"] }})<br><br><br>
                {{ $details["fromname"] }} ({{ $details["tocompany"] }}) har givet dig adgang til tilbudsberegningssystemet Clebiz.<br><br>
				
				<font style="color:#00324a;font-size:14px;"><b>Her er dine Login oplysninger:</b></font>
				
				<table style="font-family:Tahoma, sans-serif; font-size:14px;width:100%;background-color:#7b919e;color:#ffffff;" bgcolor="7b919e" width="100%" border="0" cellpadding="5" cellspacing="5">
				
				<tr><td width="10%"><b>Brugernavn:</b></td><td  width="90%"> {{ $details["tomail"] }}</td></tr>	
				<tr><td><b>Adgangskode:</b></td><td> {{ $details["topassword"] }}</td></tr>
				</table><br/>
				
				<a href="http://localhost/clebiz_live/app/public/index.php/" style="color:#00324a;font-size:14px;"><b>Klik her for at logge på</b></a><br/><br/>
				Du kan altid se opstartsvideoer af systemet på vores hjemmeside <a style="color:#00324a;" href="http://www.clebiz.dk">www.clebiz.dk</a><br/><br/>
						
				Rigtig god fornøjelse !<br/><br/>
				
				<font style="font-size:20px;color:#00324a;">clebiz Premium - 599,00 pr mdr.</font><br/>				
				<ul>
				<li>Kundekartotek</li>
				<li>Dokument generering</li>
				<li>Mulighed for at personificere egne dokumenter</li>
				<li>Upload af egne dokumenter til tilbudsgivning</li>
				<li>Kalkulationssystem til tilbudsberegning</li>
				<li>Online adgang til alle dine tilbud mv. døgnet rundt</li>
				<li>Kundehistorik med notater</li>
				<li>Påmindelsesfunktion på forsiden</li>
				<li>Påmindelse på e-mail på aktuelle datoer</li>
				<li>Kalenderfunktion</li>
				</ul>
				
				</font>
		
			</td>
			</tr>
			</table>
			</div>
		<table border="0" cellpadding="0" cellspacing="0" width="100%" id="templateFooter">
                                        <tr>
                                            <td align="center" valign="top">
                                                  <!-- BEGIN FOOTER // -->
                                   <table cellpadding="0" cellspacing="0" width="740" border="0">
                                    <tr>
                                        <td style="color:#fff; font-size:18px; text-align:center; padding:10px 0" bgcolor="#59C275" colspan="4"><b>
                                        <a href="http://localhost/clebiz_live/app/public/index.php/" style="color:#fff; text-decoration:none; font-family:Helvetica;">Login til clebiz.dk</a></b></td>
                                    </tr>
                                    <tr style="margin-top:2px">
                                        <td style="">&nbsp;</td><td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4">
                                        <hr style="background-color:#B2BCC3">
                                        </td>
                                    </tr>
                                <tr>
                                    <td width="60" style="vertical-align:top">
                                     <img src="http://clebiz.dk/images/phoneSmall.png" style="width:55px; padding:6px 0 0">
                                    </td>
                                    <td width="200" style="vertical-align:top; padding-top:10px">
                                        <span><b style="font-family:Helvetica; color:#565f62 ; font-size:13px">Tal med os</b></span><br>
                                        <span><b style="font-family:Helvetica; color:#565f62; font-size:13px">Ring +45&nbsp;4167&nbsp;5920</b></span><br>
                                        <span><b style="font-family:Helvetica; color:#565f62; font-size:13px">Alle ugens dage kl.&nbsp; 10-17</b></span><br>
                                    </td>


                                      <td width="60" style="vertical-align:top">
                                    <img src="http://clebiz.dk/images/LaptopSmall.png" style="width:55px; padding:6px 0 0">
                                    </td>
                                     <td width="200" style="vertical-align:top; padding-top:10px">
                                        <span><b style="font-family:Helvetica; color:#565f62; font-size:13px">Fjenstyring</b></span><br>
                                        <span><b style="font-family:Helvetica; color:#565f62; font-size:13px">Vi kigger med på din computer</b></span><br>
                                        <span><b style="font-family:Helvetica; color:#565f62; font-size:13px">Alle hverdage kl.&nbsp; 09.00-1600</b></span><br>
                                    </td>

                                </tr>

                                    <tr>
                                       <td colspan="4">
                                        <hr style="background-color:#B2BCC3">
                                        </td>
                                    </tr>

                                    <tr style="margin-top:2px">
                                        <td>&nbsp;</td><td>&nbsp;</td>
                                    </tr>

                                    <tr>
                                        <td colspan="4">
                                        <span style="font-family:Helvetica; color:#171719; font-size:11px">
                                           <b> Du modtager denne mail fordi du har tilmeldt dig clebiz 14 dages prøveperiode.<br><br>
                                            clecoConsult<br>
                                            Tolderlundsvej 53<br>
                                            Odense C 5000<br>
                                            Denmark<br><br>
                                            Tilføj os til din adressebog<br><br>
                                            Vi ved din tid er vigtig. derfor er vi meget nøjagtige i din mails vi sender dig.<br>
                                            Skulle du mod forventning ikke ønske at modtage vores mail kan du altid framelde dig <u>her</u>.<b><br><br><br><br>

                                        </span>
                                        </td>

                                    </tr>
                                </table>
		</td>
		</tr>
		</table>
		</td>
		</tr>
		</table></body></html>
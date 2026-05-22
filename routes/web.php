<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailChimpController;
use App\Http\Controllers\StripeController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('home');
//     // return view('welcome');
// });

Auth::routes();

//----------------- Get ---------------------------

//----------------- Start Home ---------------------------
Route::get('/', 'HomeController@index')->name('home');
Route::get('/home', 'HomeController@index')->name('home');
//----------------- End Home ---------------------------
//----------------- Start Kunde ---------------------------
Route::get('/kunder', 'KunderController@index')->name('kunder');
Route::get('/kunder/opret', 'KunderController@opret')->name('kunderOpret');
Route::get('/kunder/vis/{id}', 'KunderController@vis')->name('kunderVis');
Route::get('/kunder/rediger/{id}', 'KunderController@rediger')->name('kunderRet');
Route::get('/kunder/kontaktopret/{id}', 'KunderController@kontaktopret')->name('kontaktOpret');
Route::get('/kunder/kontaktret/{id}/{uid}', 'KunderController@kontaktret')->name('kontaktRet');
Route::get('/kunder/kontaktslet/{id}/{uid}', 'KunderController@kontaktslet')->name('kontaktSlet');
Route::get('/kunder/paamindelseopret/{id}', 'KunderController@paamindelseopret')->name('paamindelseOpret');
Route::get('/kunder/paamindelseret/{id}/{uid}', 'KunderController@paamindelseret')->name('paamindelseRet');
Route::get('/kunder/paamindelseslet/{id}/{uid}', 'KunderController@paamindelseslet')->name('paamindelseSlet');
Route::get('/kunder/noteopret/{id}', 'KunderController@noteopret')->name('noteOpret');
Route::get('/kunder/noteret/{id}/{uid}', 'KunderController@noteret')->name('noteRet');
Route::get('/kunder/noteslet/{id}/{uid}', 'KunderController@noteslet')->name('noteSlet');
Route::get('/kunder/deaktiver/{id}', 'KunderController@deaktiver')->name('deaktiver');
Route::get('/kunder/getKunderData', 'KunderController@kunderData')->name('getKunderData');
Route::get('/kunder/uploadedkunde', 'KunderController@importkunderData')->name('importkunderData');
Route::get('/kunder/tilbagekunder', 'KunderController@tilbageKunder')->name('tilbageKunder');
Route::get('/getkunder', 'KunderController@getKundeRecords')->name('clebiz.getKundeRecords');

//----------------- End Kunde ---------------------------
//----------------- Start Indstillinger ---------------------------
Route::get('/indstillinger', 'IndstillingerController@index')->name('indstillinger');
Route::get('/indstillinger/stamdata', 'IndstillingerController@stamdata')->name('stamdata');
Route::get('/indstillinger/logo', 'IndstillingerController@logo')->name('logo');
Route::get('/indstillinger/prisertilbud', 'IndstillingerController@prisertilbud')->name('prisertilbud');
Route::get('/indstillinger/medarbejder', 'IndstillingerController@medarbejder')->name('medarbejder');
Route::any('/indstillinger/medarbejderEdit/{id}', 'IndstillingerController@savemedarbejderEdit')->name('opretmedarbejderEdit');

Route::get('/indstillinger/medarbejderslet', 'IndstillingerController@medarbejderslet')->name('medarbejderSlet');
Route::get('/indstillinger/getLokaletypeData', 'IndstillingerController@lokaletype_data')->name('getLokaletypeData');
Route::get('/indstillinger/getLokaletypeData2', 'IndstillingerController@lokaletype_data2')->name('getLokaletypeData2');
Route::get('/indstillinger/opretLokaleType', 'IndstillingerController@opretLokaleType')->name('opretLokaleType');
Route::get('/indstillinger/getLokaleTypeVal', 'IndstillingerController@getLokaleTypeVal')->name('getLokaleTypeVal');
Route::get('/indstillinger/sletmedarbejder', 'IndstillingerController@sletmedarbejder')->name('sletmedarbejder');
Route::get('/indstillinger/sletmedarbejder/deaktiver/{id}', 'IndstillingerController@indstillingerDeaktiverKunder')->name('IndstillingerDeaktiverKunder');
Route::get('/indstillinger/getProgramCode', 'IndstillingerController@getProgramCodeData')->name('getProgramCodeData');
Route::get('/indstillinger/opretLokaleTypeProgramCode', 'IndstillingerController@opretLokaleTypeProgramCodes')->name('opretLokaleTypeProgramCodes');

//----------------- End Indstillinger ---------------------------
//----------------- Start profil ---------------------------
Route::get('/profil', 'ProfilController@index')->name('profil');
//----------------- End profil ---------------------------
//----------------- Start dokumenter ---------------------------
Route::get('/dokumenter', 'DokumenterController@index')->name('dokumenter');
Route::get('/dokumenter/fjern/{id}', 'DokumenterController@fjern')->name('fjernDokumenter');
Route::get('/dokumenter/slet/{id}', 'DokumenterController@slet')->name('sletDokumenter');
Route::get('/dokumenter/deselect/{id}', 'DokumenterController@deselect')->name('deselectDokumenter');
Route::get('/dokumenter/upload', 'DokumenterController@upload')->name('uploadDokumenter');
Route::get('/dokumenter/skabelon/{id?}', 'DokumenterController@skabelon')->name('skabelonDokumenter');
Route::get('/dokumenter/assign/{id}', 'DokumenterController@assign')->name('assignDokumenter');
Route::get('/dokumenter/ret/{id}', 'DokumenterController@ret')->name('retSkabelonDokumenter');
//----------------- End dokumenter ---------------------------
//----------------- Start admin ---------------------------
//----------------- Start dashboard ---------------------------
Route::get('/admin/dashboard', 'AdminController@dashboard')->name('adminDashboard');
//----------------- End dashboard ---------------------------
//----------------- Start opdatering ---------------------------
Route::get('/admin/opdatering', 'AdminController@opdatering')->name('adminOpdatering');
Route::get('/admin/opdatering/opret', 'AdminController@opret')->name('adminOpretOpdatering');
Route::get('/admin/opdatering/aendre/{id}', 'AdminController@aendre')->name('adminAendreOpdatering');
Route::get('/admin/opdatering/slet/{id}', 'AdminController@slet')->name('adminSletOpdatering');
//----------------- End opdatering ---------------------------
//----------------- Start clecoplan ---------------------------
Route::get('/admin/clecoplan', 'AdminController@clecoplan')->name('adminClecoplan');
Route::get('/admin/clebizstats', 'AdminController@clebizstats')->name('adminClebizstats');
//----------------- Start clecoplan ---------------------------
//----------------- Start lokaler ---------------------------
Route::get('/admin/lokaler', 'AdminController@lokaler')->name('adminLokaler');
Route::get('/admin/lokaler/opret', 'AdminController@opretLokaler')->name('adminOpretLokaler');
Route::get('/admin/lokaler/ret/{id}', 'AdminController@retLokaler')->name('adminRetLokaler');
Route::get('/admin/lokaler/slet/{id}', 'AdminController@sletLokaler')->name('adminSletLokaler');
//----------------- End lokaler ---------------------------
//----------------- Start indstillinger ---------------------------
Route::get('/admin/indstillinger', 'AdminController@indstillinger')->name('adminIndstillinger');
//----------------- End indstillinger ---------------------------
//----------------- Start kunder ---------------------------
Route::get('/admin/kunder', 'AdminController@kunder')->name('adminkunder');
Route::get('/admin/kunder/opret', 'AdminController@opretKunder')->name('adminOpretkunder');
Route::get('/admin/kunder/ret/{id}', 'AdminController@retKunder')->name('adminRetKunder');
Route::get('/admin/kunder/slet/{id}', 'AdminController@sletKunder')->name('adminSletKunder');
Route::get('/admin/kunder/aktiver/{id}', 'AdminController@aktiverKunder')->name('adminAktiverKunder');
Route::get('/admin/kunder/deaktiver/{id}', 'AdminController@deaktiverKunder')->name('adminDeaktiverKunder');
//----------------- End kunder ---------------------------
//----------------- End admin ---------------------------
//----------------- Start tilbud ---------------------------
Route::get('/tilbud2', 'TilbudController@index')->name('tilbud');// This is accessing /gettilbud link whose name is getTilbudRecords
// Route::get('/tilbud/opret/{kunde?}', 'TilbudController@opret')->name('tilbudOpret');
Route::get('/tilbud/opret/{kunde?}', 'ImpAjaxtilbudController@opret')->name('tilbudOpret');
Route::get('/tilbud/runscript/{start?}', 'TilbudController@runScript')->name('runTilbudScript');
Route::get('/tilbud/tekstold/{id}', 'TilbudController@tekstoldTilbud')->name('tekstoldTilbud');
Route::get('/tilbud/tekst/{id}', 'TilbudController@tekstTilbud')->name('tekstTilbud');
Route::get('/tilbud/sticker/{id}', 'DormarkaterController@createStickers')->name('createStickers');
Route::get('/tilbud/stickernew/{id}', 'DormarkaterController@createStickers2')->name('createStickers');
Route::get('/tilbud/kopi/{id}/{offer_name?}', 'DormarkaterController@kopi')->name('kopifunc');
Route::get('/tilbud/pdf/{id}', 'TilbudController@showpdf')->name('showpdffunc');
// Route::get('/tilbud/ret/{id}', 'TilbudController@ret')->name('tilbudRet');
Route::get('/tilbud/ret/{id}', 'ImpAjaxtilbudController@retnew')->name('tilbudRet');
Route::get('/tilbud/slet/{id}', 'TilbudController@slet')->name('tilbudSlet');
Route::get('/gettilbud', 'TilbudController@getTilbudRecords')->name('clebiz.getTilbudRecords');

Route::get('/tilbud/opretnew/{kunde?}', 'ImpAjaxtilbudController@opret')->name('tilbudOpretnew');
Route::get('/tilbud/vinduespolering/{kunde?}', 'ImpAjaxtilbudController@opretVinduespolering')->name('tilbudvinduespolering');
Route::get('/tilbud/hovedrengoring/{kunde?}', 'ImpAjaxtilbudController@opretHovedrengoring')->name('tilbudHovedrengoring');
Route::get('/tilbud/gulv/{kunde?}', 'ImpAjaxtilbudController@opretGulv')->name('tilbudGulv');

Route::get('/tilbud/tekstnew/{id}/{type?}', 'AjaxtilbudController@tekstTilbud')->name('tekstTilbud');
Route::get('/tilbud/tekstnew2/{id}/{type?}', 'AjaxtilbudController@tekstTilbud2')->name('tekstTilbud2');

Route::get('/tilbud/tekstpopup/{id}/{ptype}/{foredit_id?}', 'AjaxtilbudController@tekstPopupTilbud')->name('tekstTilbudpopup');
Route::get('/tilbud/iframepopup', 'AjaxtilbudController@iframepopup')->name('tekstTilbudAutoSaved');
Route::get('/tilbud/tekstpopupautosave', 'AjaxtilbudController@tekstPopupTilbudAutoSaved')->name('tekstTilbudAutoSaved');

//----------------- End tilbud ---------------------------
//----------------- Test --------------------------------
Route::get('test-dashboard','PDFController@index');
Route::get('generate-pdf','PDFController@generatePDF');
Route::get('preview-pdf','PDFController@generatePrviewPDF');

//----------------- End Test ---------------------------
//----------------- Start Translator ---------------------------
Route::get('translator/{ln}/{txt}', 'TranslatorController@index')->name('translator');
//----------------- End Translator ---------------------------

// ********* kalender section *********************
Route::get('/kalender','KalanderController@kalender')->name('kalenderfunc');
Route::get('/kalendernote/{id?}','KalanderController@kalendernote')->name('kalendernotefunc');
Route::get('/kalendernote/paamindelseret/{uid}/{id}','KalanderController@updateEvent')->name('updateEventfunc');
// ********* cronjobs section *********************
Route::get('crons/pamindelser','CronjobsController@action_sendpaamindelser')->name('action_sendpaamindelser');

//----------------- POST ---------------------------
//----------------- Start Kunde ---------------------------
Route::post('/kunder/save', 'KunderController@save')->name('opretKunder');
Route::post('/kunder/rediger/{id}', 'KunderController@edit')->name('redigerKunder');
Route::post('/kunder/kontaktopret/{id}', 'KunderController@savekontakt')->name('opretKontakt');
Route::post('/kunder/kontaktret/{id}/{uid}', 'KunderController@editkontakt')->name('redigerKontakt');
Route::post('/kunder/paamindelseopret/{id}', 'KunderController@savepaamindelse')->name('opretPaamindelse');
Route::post('/kunder/paamindelseret/{id}/{uid}', 'KunderController@editpaamindelse')->name('redigerPaamindelse');
Route::post('/kunder/noteopret/{id}', 'KunderController@savenote')->name('opretNote');
Route::post('/kunder/noteret/{id}/{uid}', 'KunderController@editnote')->name('redigerNote');
Route::post('/kunder/upload_kunde', 'KunderController@uploadKunde')->name('uploadKundeExcel');
Route::post('/kunder/imported', 'KunderController@importedKunde')->name('importedKunde');
Route::post('/kunder/approve_kunders', 'KunderController@approveKunders')->name('approveKunders');

//----------------- End Kunde ---------------------------
//----------------- Start Indstillinger ---------------------------
Route::post('/indstillinger/stamdata', 'IndstillingerController@savestamdata')->name('opretStamdata');
Route::post('/indstillinger/logo', 'IndstillingerController@savelogo')->name('opretLogo');
Route::post('/indstillinger/medarbejder/opret', 'IndstillingerController@savemedarbejder')->name('opretMedarbejder');
Route::any('indstillinger/medarbejder/edit/{id}', 'IndstillingerController@updatemedarbejder')->name('opretMedarbejderUpdate');

Route::post('/indstillinger/prisertilbud/opret', 'IndstillingerController@saveprisertilbud')->name('opretPrisertilbud');
//----------------- End Indstillinger ---------------------------
//----------------- Start profil ---------------------------
Route::post('/profil/email', 'ProfilController@editEmail')->name('redigerEmail');
Route::post('/profil/password', 'ProfilController@editPassword')->name('redigerPassword');
Route::post('/profil/meta_data', 'ProfilController@editMetaData')->name('redigerMetaData');
//----------------- End profil ---------------------------
//----------------- Start dokumenter ---------------------------
Route::post('/dokumenter/uploaded', 'DokumenterController@uploaded')->name('uploadedDokumenter');
Route::post('/dokumenter/skabelon/opret', 'DokumenterController@saveSkabelon')->name('opretSkabelon');
Route::post('/dokumenter/skabelon/ret/{id}', 'DokumenterController@editSkabelon')->name('retSkabelon');
//----------------- End dokumenter ---------------------------
//----------------- Start admin ---------------------------
//----------------- Start opdatering ---------------------------
Route::post('/admin/opdatering/opret', 'AdminController@saveOpdatering')->name('opretOpdatering');
Route::post('/admin/opdatering/aendre/{id}', 'AdminController@editOpdatering')->name('adminRetOpdatering');
//----------------- End opdatering ---------------------------
//----------------- Start lokaler ---------------------------
Route::post('/admin/lokaler/opret', 'AdminController@saveLokaler')->name('oprettetLokaler');
Route::post('/admin/lokaler/ret/{id}', 'AdminController@editLokaler')->name('opdateretLokaler');
//----------------- End lokaler ---------------------------
//----------------- Start kunder ---------------------------
Route::post('/admin/kunder/opret', 'AdminController@saveKunder')->name('oprettetKunder');
Route::post('/admin/kunder/ret/{id}', 'AdminController@editKunder')->name('opdateretKunder');
//----------------- End kunder ---------------------------
//----------------- End admin ---------------------------
//----------------- Start tilbud ---------------------------
Route::post('/tilbud/opretLokaleType', 'TilbudController@saveTilbudLokaleType')->name('oprettetTilbudLokaleType');
Route::post('/tilbud/opretLokaleTypesProgramCodes', 'TilbudController@saveTilbudProgramCode')->name('opretLokaleTypesProgramCodes');
Route::post('/tilbud/getLokaleTypeandVal', 'TilbudController@getLokaleTypeandVal')->name('getLokaleTypeandVal');
Route::post('/tilbud/tekst/{id}', 'TilbudController@saveTekstTilbud')->name('oprettetTekstTilbud');
Route::post('/tilbud/tekstforedit/{id}', 'ImpAjaxtilbudController@saveTekstTilbudforEdit')->name('oprettetTekstTilbudforEdit');
Route::post('/tilbud/tekstPopup/{id}', 'TilbudController@saveTekstTilbudPopup')->name('oprettetTekstTilbudPopup');

Route::post('/tilbud/template/{id}','TilbudController@postTemplate')->name('postTemplate');
Route::post('/tilbud/oprettetTilbud','TilbudController@opretTilbud')->name('oprettetTilbud');
Route::post('/tilbud/oprettetnewTilbud/{id?}','AjaxtilbudController@opretTilbud')->name('oprettetnewTilbud');
Route::post('/tilbud/vinduespoleringTilbud','AjaxtilbudController@opretVinduespoleringTilbud')->name('opretVinduespoleringTilbud');
Route::post('/tilbud/ret/{id}','TilbudController@retTilbud')->name('rettetTilbud');
// Route::post('/tilbud/retnewTilbud/{id}','AjaxtilbudController@retTilbud')->name('rettetTilbud');
Route::post('/tilbud/retnewTilbud/{id}','ImpAjaxtilbudController@retTilbud')->name('rettetTilbud');
Route::post('/tilbud/retindex', 'AjaxtilbudController@updatedIndexLine')->name('clebiz.modifyIndex');
Route::post('/tilbud/retLokalerLine', 'AjaxtilbudController@updatedLokalerLine')->name('clebiz.modifyLokalerLine');
Route::post('/tilbud/insertTempTilbud', 'AjaxtilbudController@savedTempTilbud')->name('clebiz.savedTempTilbud');




Route::post('/tilbud/table/{id?}', 'DormarkaterController@getTable')->name('getTable');
Route::post('/tilbud/table2/{id?}', 'DormarkaterController@getTable2')->name('getTable');
Route::post('/kalender/geteventss','KalanderController@getEvents')->name('getEventsfunc');

Route::post('/kalender/geteventsHoliday','KalanderController@getEventsHoliday')->name('getEventsfuncHoliday');
Route::post('/kalender/submitKalenderEvent/{id}','KalanderController@submitKalenderEvent')->name('submitKalenderEventfunc');
//----------------- End tilbud ---------------------------



//----------------- Start PDF Merge ---------------------------
Route::get('merge-pdf/{comp_hash}/{tilbud_id}','PDFController@process');
//----------------- End PDF Merge ---------------------------
//Route::get('/send-mail-using-mailchimp', 'MailChimpController@index')->name('send.mail.using.mailchimp.index');
//Route::get('/send-trans-mail-using-mailchimp', 'MailChimpController@resetPasswordEmail')->name('send.mail.using.mailchimp.resetPasswordEmail');
Route::post('/pdfsigview', 'PDFController@singlPDF')->name('singlPDFfunc');
Route::get('/cvrinfo/{search}', 'CvrinfoController@info')->name('getcvrinfo');
Route::post('/finish', 'AdminController@regfinish');
Route::post('/acceptterms', 'AdminController@acceptterms');
Route::get('/nulstil', function(){ return redirect('/password/reset'); });
Route::post('/clogin', 'ProfilController@cloginForm')->name('clebiz.outside.login');
Route::get('/getregister', 'ProfilController@getRegister')->name('clebiz.outside.getregister');
Route::post('/regnew1user47789115793305103708xy789', 'ProfilController@postRegister')->name('clebiz.outside.postregister');
Route::get('/infoemail', 'ProfilController@getIfAlreadyEmail')->name('clebiz.outside.getifalreadyemail');
Route::post('/status', 'HomeController@changeTilbudStatus')->name('clebiz.changeTilbudStatus');
Route::post('/indstillinger/sabakari', 'KunderController@postSabakari')->name('clebiz.postSabakari');

Route::post('/assign/customer', 'KunderController@assignCustomer')->name('clebiz.assignCustomer');
Route::get('/infoemail', 'ProfilController@getIfAlreadyEmail')->name('clebiz.outside.getifalreadyemail');
Route::get('/abonnement', 'AbonnementController@index')->name('clebiz.getSubscriptionInfo');
Route::get('/kunder/subscribe/{id?}', 'AbonnementController@getUserSubscribe')->name('clebiz.getUserSubscribe');
Route::post('/abonnement/cancel', 'AbonnementController@postCancel')->name('clebiz.postCancel');
// Route::get('/product', 'AbonnementController@getProduct')->name('clebiz.getProduct');
Route::get('/thank_you', 'AbonnementController@getThankYou')->name('clebiz.getThankYou');
Route::post('/stripe/stripe_webhook/{function?}', 'StripeController@postStripeWebhook')->name('clebiz.postStripeWebhook');
Route::get('/stripe/stripe_checkout/{function?}', 'StripeController@getStripeCheckout')->name('clebiz.getStripeCheckout');
Route::get('/stripe/runStripeWebhook/{function?}', 'StripeController@getRunStripeWebhook')->name('clebiz.getRunStripeCheckout');

Route::get('/admin/stripe/payment/{c_id}', 'AdminController@payment')->name('adminpayment');

Route::get('/stripe/check_api', 'StripeController@checkStripeKey')->name('clebiz.postchStripeWebhook');

Route::get('/stripe/test_api', 'StripeController@testStripeKey')->name('clebiz.postTestStripeWebhook');

Route::get('/stripe/subscription', 'StripeController@getSubscription')->name('clebiz.getSubscription');
Route::get('/stripe/subscription/cancel', 'StripeController@cancelSubscription')->name('clebiz.cancelSubscription');
Route::get('/stripe/subscription/release/{sid}/{id}/{returnurl}/{cid?}', 'StripeController@releaseSubscription')->name('clebiz.releaseSubscription');

//----------------- Start opdatering ---------------------------
Route::get('/admin/dagenspamindelser', 'AdminController@dagenspamindelser')->name('adminDagensPamindelser');
Route::get('/admin/dagenspamindelser/opret', 'AdminController@opret_dagenspamindelser')->name('adminOpretdagensPamindelser');
Route::get('/admin/dagenspamindelser/aendre/{id}', 'AdminController@aendre_dagenspamindelser')->name('adminAendreDagensPamindelser');
Route::get('/admin/dagenspamindelser/slet/{id}', 'AdminController@slet_dagenspamindelser')->name('adminSletDagensPamindelser');
Route::post('/admin/dagenspamindelser/opret', 'AdminController@save_dagenspamindelser')->name('opretDagensPamindelser');
Route::post('/admin/dagenspamindelser/aendre/{id}', 'AdminController@edit_dagenspamindelser')->name('adminRetDagensPamindelser');
//----------------- End opdatering ---------------------------
Route::get('/stripe/testemail', 'StripeController@Test_email')->name('clebiz.testEmail');

Route::get('/admin/stripe/payments', 'AdminController@allUserPayment')->name('clebiz.allUserPayment');

Route::get('/expiredSubscriptionAlert', 'CronjobsController@expiredSubscriptionAlert')->name('clebiz.expiredSubscriptionAlert');
Route::get('/expiredTenBasisiAlert', 'CronjobsController@expiredTenBasisiAlert')->name('clebiz.expiredTenBasisiAlert');
Route::get('/product', 'ProductController@index')->name('clebiz.product');

Route::get('/subscribe/{id?}', 'AbonnementController@getUserSubscribe')->name('clebiz.getSubscribe');


// Route::get('/getShiftData/{start?}', 'TilbudController@shiftData')->name('getShiftData');
// Route::get('/importData/{ids}', 'TilbudController@importData')->name('importData');

// Route::get('/getShiftLimitedData/{start_id}/{end_id}', 'TilbudController@shiftDataLimit')->name('getShiftData');

Route::get('/tilbud/retnew/{id}', 'ImpAjaxtilbudController@retnew')->name('tilbudRetNew');
Route::get('/tilbud/vinduespoleringretnew/{id}', 'ImpAjaxtilbudController@vinduespoleringRetnew')->name('tilbudVinduespoleringretnew');

Route::get('/tilbud/hovedrengoringretnew/{id}', 'ImpAjaxtilbudController@hovedrengoringretnew')->name('tilbudHovedrengoringretnew');
Route::get('/tilbud/gulvretnew/{id}', 'ImpAjaxtilbudController@gulvretnew')->name('gulvretnew');

Route::post('/tilbud/saveline', 'AjaxtilbudController@savedLine')->name('clebiz.savedLine');
Route::post('/tilbud/savelineforedit', 'ImpAjaxtilbudController@savedLine')->name('clebiz.savedLine');
Route::post('/tilbud/saveProgramCode', 'AjaxtilbudController@savedProgramCode')->name('clebiz.savedProgramCode');

// Route::post('/tilbud/savetest', 'AjaxtilbudController@savedTest')->name('clebiz.savedTest');


Route::get('/tilbud/deleteline', 'AjaxtilbudController@deletedLine')->name('clebiz.deletedLine');
Route::get('/get_token', 'AjaxtilbudController@getTokenUrl')->name('clebiz.getTokenUrl');

Route::get('/tilbud/opretnewimpr/{kunde?}', 'ImpAjaxtilbudController@opret')->name('tilbudOpretnewimprove');
Route::get('/tilbud/retnewimpr/{id}', 'ImpAjaxtilbudController@retnew')->name('tilbudRetNew');

Route::post('tilbud/savelokalerlinetemp', 'ImpAjaxtilbudController@savedLokalerLineTemp')->name('clebiz.savedLokalerLineTemp');
Route::post('tilbud/updatelokalerlinetemp', 'ImpAjaxtilbudController@updatedLokalerLineTemp')->name('clebiz.updatedLokalerLineTemp');
Route::post('tilbud/savelokalerline', 'ImpAjaxtilbudController@savedLokalerLine')->name('clebiz.savedLokalerLine');
Route::post('tilbud/updatelokalerline', 'ImpAjaxtilbudController@updatedLokalerLine')->name('clebiz.updatedLokalerLine');
Route::post('/tilbud/saveProgramCodeforedit', 'ImpAjaxtilbudController@savedProgramCode')->name('clebiz.savedProgramCodeforedit');
Route::get('/tilbud/deletelineforedit', 'ImpAjaxtilbudController@deletedLine')->name('clebiz.deletedLineforedit');
Route::post('/tilbud/retLokalerLineforedit', 'ImpAjaxtilbudController@updatedLokalerLineforedit')->name('clebiz.modifyLokalerLineforedit');
Route::post('/tilbud/retindexforedit', 'ImpAjaxtilbudController@updatedIndexLineforedit')->name('clebiz.modifyIndexforedit');

Route::post('/tilbud/opretLokaleDays', 'AjaxtilbudController@savedLokaleDays')->name('clebiz.savedLokaleDays');
Route::post('/tilbud/opretLokaleDaysforedit', 'ImpAjaxtilbudController@savedLokaleDays')->name('clebiz.savedLokaleDaysforedit');
Route::get('/tilbud/tekstpopupforedit/{id}/{ptype}', 'ImpAjaxtilbudController@tekstPopupTilbud')->name('tekstTilbudpopup');
Route::get('readHtml/{id?}/{titel?}', 'ImpAjaxtilbudController@readHtml')->name('readHtml');
Route::get('readHtmlLimited/{limit?}/{pageno?}', 'ImpAjaxtilbudController@readHtmlLimited')->name('readHtml');
Route::get('readHtml2', 'ImpAjaxtilbudController@readHtml2')->name('readHtml');
Route::post('/readedHtml', 'ImpAjaxtilbudController@readedHtml')->name('clebiz.readedHtml');
Route::get('/getRegnew1UserToken', 'ProfilController@getRegisterFormToken')->name('clebiz.outside.getregisterformtoken');

Route::post('/tilbud/retFloorCodeforEdit', 'ImpAjaxtilbudController@updatedFloorCodeforEdit')->name('clebiz.modifyFloorCodeforEdit');
Route::post('/tilbud/previewtekst/{id}', 'TilbudController@previewTekstTilbud')->name('previewTekstTilbud');
Route::post('/tilbud/previewtekstforedit/{id}/{type}/{foredit_id?}', 'TilbudController@previewTekstTilbudforEdit')->name('previewTekstTilbudforEdit');
Route::get('fakecompanies', 'ProfilController@fakecompaniesrecord')->name('fakecompaniesrecord'); // created by tgh 26JUL23
Route::DELETE('delfakecompany/{id?}', 'ProfilController@delfakecompany')->name('delfakecompany'); // created by tgh 26JUL23
// Route::get('/tilbudpagination', 'TilbudPaginationController@index')->name('tilbudPagination');
// Route::get('/gettilbudpagination', 'TilbudPaginationController@getTilbudRecords')->name('clebiz.getTilbudRecordsPagination');
Route::get('/tilbud', 'TilbudPaginationController@index')->name('tilbudPagination');// This link accessing gettilbud2 by name of getTilbudRecordsPagination
Route::get('/gettilbud2', 'TilbudPaginationController@getTilbudRecords')->name('clebiz.getTilbudRecordsPagination');

Route::get('/stripe/product/cancel/{product_type}', 'StripeController@cancelProductSubscription')->name('clebiz.cancelProductSubscription');
Route::get('/stripe/product/release/{sid}/{id}', 'StripeController@releaseProductSubscription')->name('clebiz.releaseProductSubscription');
Route::get('/stripe/product/manualcancel/{sid}/{product_type}', 'StripeController@manualSubscriptionTesting')->name('clebiz.manualSubscriptionTesting');
Route::get('/logout', 'Auth\LogoutController@perform')->name('logout.perform');
Route::get('/saveCompanyUrl/{url?}', 'StripeController@save_company_url')->name('stripe.save_company_url');
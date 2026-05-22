@if($data['export'] != 0)

<html xmlns:o=""urn:schemas-microsoft-com:office:office"" xmlns:w=""urn:schemas-microsoft-com:office:word"" xmlns=""http://www.w3.org/TR/REC-html40""> 
<head>
  <title>Clebiz Tilbud Sticker</title>
  <!--[if gte mso 9]><xml><w:WordDocument><w:View>Print</w:View><w:Zoom>100</w:Zoom>"
wordHeader &= "<w:DoNotOptimizeForBrowser/></w:WordDocument></xml><![endif]-->
<style> 
  @page Section1 {
    size:8.25in 11.75in; 
    /*mso-first-footer:ff1; 
    mso-footer: f1; 
    mso-header: h1;  */
    /*margin:0.88in 0.40in 0.25in 0.40in ;*/
    margin:0.88in 0.25in 0.25in 0.55in ;
      /*mso-header-margin:.5in;
      mso-footer-margin:.5in; */
    /*mso-paper-source:0;*/

  }
  div.Section1 {
    page:Section1;
    }   
    </style>
  </head>
<body>
  <div class="Section1">

  <?php
  $counterTables = 0;
  ?>
 @endif
  @if(count($data['sticker']) > 0)
  <?php
  $counterSticker=0;
  ?>
  <style>
    #error_msg{
        position: fixed; 
        z-index: 1000; 
        top: 100px;
        display: none;
        right: 40px;
    } 
  </style>
  <div id="error_msg" class="alert alert-danger">
  </div>
  {{-- <pre>
    <?php
    echo $tilbud_id; 
    print_r($data['sticker']);
    ?>
  </pre> --}}
  <input type="hidden" id="tilbud_id" name="tilbud_id" value="{{ $tilbud_id }}" />
  <input type="hidden" id="error_counter" name="error_counter" value="0" />
  @foreach($data['sticker'] as $index=>$sticker_info)
  @if($data['export'] != 0)
    <?php
    $counterTables++;
    ?>
    @if($counterTables == 4)
      <br clear=all style='mso-special-character:line-break;page-break-before:always'>
      <?php
      $counterTables=1;
      ?>
    @endif
  @endif
  @if(count($sticker_info) > 0)

  <table style="font-size: 7pt; font-family:calibri;
  @if($data['export'] != 0)
  /*-ms-transform: translate(-20px);
  -webkit-transform: translate(-20px);
  transform: translate(-50px);*/
  @else
  -ms-transform: translate(0px);
  -webkit-transform: translate(0px);
  transform: translate(0px);
  margin-bottom: 0.2in;
  @endif">
    <tbody>
      <tr>
        <?php
        $firstRow = 1;
        $to_replace_with = array("&aelig;", "&AElig;", "&oslash;", "&Oslash;", "&aring;", "&Aring;");
        $to_find = array("æ", "Æ", "ø", "Ø", "å", "Å"); 
        ?>
        
        @foreach($sticker_info as $info)
        <td class="top_{{ $data['index'] }}" style="width: 1.14in; height: 0.27in;">
          @if($data['export'] == 0)
          <p class="pCheckBox"><input type="checkbox" id="code2_{{ $data['index'] }}" name="codes2[]" value="{{ strtoupper($info['code']) }}" onchange="getCode({{ $data['index'] }})" class="check" checked=""></p>
          @endif
          <?php
          $lenCounter = strlen('Lokaleart: '.str_replace($to_find, $to_replace_with,$info['title']).'&nbsp;- '.str_replace($to_find, $to_replace_with,$info['code']));
          $countFontSize = 7;
          ?>
          @if($lenCounter <= 32)
          <p style="font-size: {{ $countFontSize }}pt; word-wrap: break-word;">
          Lokaleart: <br>{{ str_replace($to_find, $to_replace_with,$info['title']) }} &ndash; @php echo str_replace($to_find, $to_replace_with,strtoupper($info['code'])); @endphp
          </p>
          @else
            @for($i=24; $i<=$lenCounter; $i=$i+24)
              @if($i >= 120)
                <?php
                $countFontSize = 0;
                break;
                ?>
              @else 
               <?php
               $countFontSize--;
               ?>
              @endif
            @endfor
            <p style="font-size: {{ $countFontSize }}pt; word-wrap: break-word;">
          Lokaleart: @php echo str_replace($to_find, $to_replace_with,$info['title']); @endphp &ndash; @php echo str_replace($to_find, $to_replace_with,strtoupper($info['code'])); @endphp &nbsp;
          </p>
          @endif
        </td>
        @if($firstRow < 5)
        <td class="top_{{ $data['index'] }}" style="width: 0.45in"></td>
        @endif
        <?php
          $data['index']++;
          $firstRow++;
        ?>
        @endforeach
        @for($r = $firstRow; $r <= 5; $r++)
        <td class="top_{{ $data['index'] }}" style="width: 1.14in; height: 0.27in;">
        &nbsp;
        </td>
        @if($r < 5)
        <td class="top_{{ $data['index'] }}" style="width: 0.45in"></td>
        @endif
        @endfor
      </tr>
      <tr>
        
        <?php
        $secondRow = 1;
        ?>
        @foreach($sticker_info as $info)
        <td class="top2_{{ $data['top'] }}" style="height: 0.2in;">
          <p>Dato: {{ $data['date'] }}<br /> Reng&oslash;ringsprogram:
        @if($info['hverdag'] != "000" && $info['hverdag'] == '0xx')
          0xx
        @elseif($info['hverdag'] != "000" && $info['hverdag'] < 1)
          110
        @else
          {{ $info['hverdag'] }}
        @endif</p>
        </td>
         @if($secondRow < 5)
        <td class="top2_{{ $data['top'] }}" ></td>
        @endif
        <?php
          $data['top']++;
          $secondRow++;
        ?>
        @endforeach
        @for($r = $secondRow; $r <= 5; $r++)
        <td class="top2_{{ $data['top'] }}" style="height: 0.2in;">
        &nbsp;
        </td>
        @if($r < 5)
        <td class="top2_{{ $data['top'] }}" ></td>
        @endif
        @endfor
      </tr>
      <tr>
        <?php
        $thirdRow = 1;
        ?>
        @foreach($sticker_info as $info)
        <?php
          $counterSticker++;
        ?>
        @if($info['hverdag'] != "000" && $info['hverdag'] == '0xx')
          <?php $info['hverdag'] = '0xx'; ?>
        @elseif($info['hverdag'] != "000" && $info['hverdag'] < 1)
          <?php $info['hverdag'] = '110'; ?>
        @endif
        
        <td  class="middel_{{ $data['middle'] }}" id="days_{{ $info['lokalerId'] }}" style="height: 1.35in; vertical-align: top; padding: 0in; padding-top: 0.07in; ">
        @if(!empty($info['lokalerDays'])) 
          <table style="font-size: 7pt;  margin: 0in;">
            <tbody>
              <tr>
                <td style="width: 0.38in;">&nbsp;</td>
                <td style="width: 0.21in; text-align: center; font-family: calibri;">S</td>
                <td style="width: 0.21in; text-align: center; font-family: calibri;">G</td>
                <td style="width: 0.21in; text-align: center; font-family: calibri;">I</td>
              </tr>
              <?php
              $first_code = 0;
              $second_code = 0;
              $third_code = 0;
              $dayName = '';
              $counter = 0;
              ?>
              @for($d = 0; $d < count($data['days']); $d++)
                  @if($d==0)
                  <?php 
                  $dayName = 'MAN'; 
                  $dayName2 = 'mon';
                  $dayNameId = 'mon_';
                  ?>
                  @elseif($d==1)
                  <?php 
                  $dayName = 'TIR'; 
                  $dayName2 = 'tue';
                  $dayNameId = 'tue_';
                  ?>
                  @elseif($d==2)
                  <?php 
                  $dayName = 'ONS'; 
                  $dayName2 = 'wed';
                  $dayNameId = 'wed_';
                  ?>
                  @elseif($d==3)
                  <?php 
                  $dayName = 'TOR'; 
                  $dayName2 = 'thu';
                  $dayNameId = 'thu_';
                  ?>
                  @elseif($d==4)
                  <?php 
                  $dayName = 'FRI'; 
                  $dayName2 = 'fri';
                  $dayNameId = 'fri_';
                  ?>
                  @elseif($d==5)
                  <?php 
                  $dayName = 'LØR'; 
                  $dayName2 = 'sat';
                  $dayNameId = 'sat_';
                  ?>
                  @elseif($d==6)
                  <?php 
                  $dayName = 'SØN'; 
                  $dayName2 = 'sun';
                  $dayNameId = 'sun_';
                  ?>
                  @endif
              @if($data['export'] != 0)
                  <tr>
                    <td>&nbsp;</td>
                    <td style="text-align: center; font-family: calibri;">
                      @if(!empty($data['ch_day'][$info['code'].$info['stickerCounter'].++$counter.'F']))
                        1
                      @else
                        0
                      @endif
                    </td>
                    <td style="text-align: center; font-family: calibri;">
                      @if(!empty($data['ch_day'][$info['code'].$info['stickerCounter'].++$counter.'S']))
                        1
                      @else
                        0
                      @endif
                    </td>
                    
                    <td style="text-align: center; font-family: calibri;">
               
                      @if(!empty($data['ch_day'][$info['code'].$info['stickerCounter'].++$counter.'T']))
                        1
                      @else
                        0
                      @endif
                    </td>
                  </tr>

                @else

                  @if($d == 0)
                  
                     @if(isset($data['days'][$d]) AND $data['days'][$d] !== 'x')
                      @if(isset($info['hverdag'][0]) AND !empty($info['hverdag'][0]))
                        <?php $first_code = $info['hverdag'][0]; ?>
                        
                      @endif
                      
                      @if(isset($info['hverdag'][1]) AND !empty($info['hverdag'][1]))
                        <?php $second_code = $info['hverdag'][1]; ?>
                      @endif
                      @if(isset($info['hverdag'][2]) AND !empty($info['hverdag'][2]))
                        <?php $third_code = $info['hverdag'][2]; ?>
                      @endif
                     @endif
                  @endif
                  
                  <tr>
                    <td>&nbsp;</td>
                    <td style="text-align: center;">
                      @if($info['lokalerDays'][$dayName2][0] > 0)
                    <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'0_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'F' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'F' }}" class="ch_day" checked="true" />
                      @else
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'0_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'F' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'F' }}" class="ch_day" />
                      @endif
                    </td>
                    <td>
                      @if($info['lokalerDays'][$dayName2][1] > 0)
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'1_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'S' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'S' }}" class="ch_day" checked="true" />
                      @else
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'1_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'S' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'S' }}" class="ch_day" >
                      @endif
                    </td>
                    <td style="text-align: center;">
                      @if($info['lokalerDays'][$dayName2][2] > 0)
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'2_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'T' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'T' }}" class="ch_day" checked="true" />
                      @else
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'2_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'T' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'T' }}" class="ch_day" />
                      @endif
                    </td>
                  </tr>
                  <?php 
                  $first_code--;
                  $second_code--;
                  $third_code--;
                  ?>
                @endif
              @endfor
            </tbody>
          </table>
          
      @else    
          
          <table style="font-size: 7pt;  margin: 0in;">
            <tbody>
              <tr>
                <td style="width: 0.38in;">&nbsp;</td>
                <td style="width: 0.21in; text-align: center; font-family: calibri;">S</td>
                <td style="width: 0.21in; text-align: center; font-family: calibri;">G</td>
                <td style="width: 0.21in; text-align: center; font-family: calibri;">I</td>
              </tr>
              <?php
              $first_code = 0;
              $second_code = 0;
              $third_code = 0;
              $dayName = '';
              $counter = 0;
              ?>
              @for($d = 0; $d < count($data['days']); $d++)
                  @if($d==0)
                  <?php 
                  $dayName = 'MAN'; 
                  $dayName2 = 'mon';
                  $dayNameId = 'mon_';
                  ?>
                  @elseif($d==1)
                  <?php 
                  $dayName = 'TIR'; 
                  $dayName2 = 'tue';
                  $dayNameId = 'tue_';
                  ?>
                  @elseif($d==2)
                  <?php 
                  $dayName = 'ONS'; 
                  $dayName2 = 'wed';
                  $dayNameId = 'wed_';
                  ?>
                  @elseif($d==3)
                  <?php 
                  $dayName = 'TOR'; 
                  $dayName2 = 'thu';
                  $dayNameId = 'thu_';
                  ?>
                  @elseif($d==4)
                  <?php 
                  $dayName = 'FRI'; 
                  $dayName2 = 'fri';
                  $dayNameId = 'fri_';
                  ?>
                  @elseif($d==5)
                  <?php 
                  $dayName = 'LØR'; 
                  $dayName2 = 'sat';
                  $dayNameId = 'sat_';
                  ?>
                  @elseif($d==6)
                  <?php 
                  $dayName = 'SØN'; 
                  $dayName2 = 'sun';
                  $dayNameId = 'sun_';
                  ?>
                  @endif
              @if($data['export'] != 0)
                  <tr>
                    <td>&nbsp;</td>
                    <td style="text-align: center; font-family: calibri;">
                      @if(!empty($data['ch_day'][$info['code'].$info['stickerCounter'].++$counter.'F']))
                        1
                      @else
                        0
                      @endif
                    </td>
                    <td style="text-align: center; font-family: calibri;">
                      @if(!empty($data['ch_day'][$info['code'].$info['stickerCounter'].++$counter.'S']))
                        1
                      @else
                        0
                      @endif
                    </td>
                    
                    <td style="text-align: center; font-family: calibri;">
               
                      @if(!empty($data['ch_day'][$info['code'].$info['stickerCounter'].++$counter.'T']))
                        1
                      @else
                        0
                      @endif
                    </td>
                  </tr>

                @else

                  @if($d == 0)
                  
                     @if(isset($data['days'][$d]) AND $data['days'][$d] !== 'x')
                      @if(isset($info['hverdag'][0]) AND !empty($info['hverdag'][0]))
                        <?php $first_code = $info['hverdag'][0]; ?>
                        
                      @endif
                      
                      @if(isset($info['hverdag'][1]) AND !empty($info['hverdag'][1]))
                        <?php $second_code = $info['hverdag'][1]; ?>
                      @endif
                      @if(isset($info['hverdag'][2]) AND !empty($info['hverdag'][2]))
                        <?php $third_code = $info['hverdag'][2]; ?>
                      @endif
                     @endif
                  @endif
                  
                  <tr>
                    <td>&nbsp;</td>
                    <td style="text-align: center;">
                      @if(count($data['gemmes']) <= 0)
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'0_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'F' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'F' }}" class="ch_day"  @if($first_code > 0) checked="true" @endif>
                      @else
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'0_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'F' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'F' }}" class="ch_day" @if(in_array($info['code'].$counterSticker.$counter.'F', $data['gemmes'])) checked="true" @endif>
                      @endif
                    </td>
                    <td style="text-align: center;">
                      @if(count($data['gemmes']) <= 0)
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'1_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'S' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'S' }}" class="ch_day" @if($second_code > 0) checked="true" @endif>
                      @else
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'1_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'S' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'S' }}" class="ch_day" @if(in_array($info['code'].$counterSticker.$counter.'S', $data['gemmes'])) checked="true" @endif>
                      @endif
                    </td>
                    <td style="text-align: center;">
                      @if(count($data['gemmes']) <= 0)
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'2_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'T' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'T' }}" class="ch_day" @if($third_code > 0) checked="true" @endif>
                      @else
                          <input lokalerid="{{ $info['lokalerId'] }}" hverdag="{{ $info['hverdag'] }}" row_key="{{ $info['row_key'] }}" id="{{ $dayNameId.'2_'.$info['lokalerId'] }}" type="checkbox" value="{{ $dayName }}" name="ch_day[{{ $info['code'].$counterSticker.++$counter.'T' }}]" indexvalue="{{ $info['code'].$counterSticker.$counter.'T' }}" class="ch_day" @if(in_array($info['code'].$counterSticker.$counter.'T', $data['gemmes'])) checked="true" @endif>
                      @endif
                    </td>
                  </tr>
                  <?php 
                  $first_code--;
                  $second_code--;
                  $third_code--;
                  ?>
                @endif
              @endfor
            </tbody>
          </table>
        @endif
        </td>
         @if($thirdRow < 5)
        <td class="top2_{{ $data['top'] }}" ></td>
        @endif
        <?php
          $data['top']++;
          $thirdRow++;
        ?>
        @endforeach
        @for($r = $thirdRow; $r <= 5; $r++)
        <td class="middel_{{ $data['middle'] }}" style="height: 1.35in; vertical-align: top; padding: 0in; padding-top: 0.07in; ">
        &nbsp;
        </td>
        @if($r < 5)
        <td class="top2_{{ $data['top'] }}"></td>
        @endif
        @endfor
      </tr>
      <tr>
        <?php
        $forthRow=1;
        ?>
        @foreach($sticker_info as $info)
        <td class="bottom_{{ $data['bottom'] }}" style="height: 0.30in; font-size: 5pt;
        @if($data['export'] != 0)
        padding-top:3px; 
        @endif
        ">
          <p>Periodiske opgaver: 1 x mdl. <br /> (se reng&oslash;ringsplan)</p>
        </td>
         @if($forthRow < 5)
        <td class="top2_{{ $data['top'] }}" ></td>
        @endif
        <?php
          $data['top']++;
          $forthRow++;
        ?>
        @endforeach
        @for($r = $forthRow; $r <= 5; $r++)
        <td class="bottom_{{ $data['bottom'] }}" style="height: 0.30in; font-size: 5pt;
        @if($data['export'] != 0)
        padding-top:3px; 
        @endif
        ">
        &nbsp;
        </td>
        @if($r < 5)
        <td class="top2_{{ $data['top'] }}" ></td>
        @endif
        @endfor
      </tr>
    </tbody>
  </table>
  @if($data['export'] != 0)
  <p style="margin-bottom: 0.85in;">&nbsp;</p>
  @endif
  @endif
  @endforeach
  @endif
@if($data['export'] != 0)
</div>
</body>
</html>
@else
  @if(count((array)$data['sticker']) > 0)
    <script language="javascript">
      $('body').on('change', '.ch_day', function(){
            var tilbud_id = $('#tilbud_id').val();
            var lokalerid = $(this).attr('lokalerid');
            var row_key = $(this).attr('row_key');
            var hverdag = $(this).attr('hverdag');
            var st_id = $(this).attr('id');
            const myArray = hverdag.split("");
            var first_val = myArray[0];
            var second_val = myArray[1];
            var third_val = myArray[2];
            var count_first = 0;
            var count_second = 0;
            var count_third = 0;
            // console.log(tilbud_id);
            // console.log(lokalerid);
            // console.log(row_key);
            // console.log(hverdag);
            // console.log(st_id);
            // console.log(first_val);
            // console.log(second_val);
            // console.log(third_val);
            if($('#mon_0_'+lokalerid).is(":checked"))
            {
                count_first = count_first + 1;
            }
            if($('#tue_0_'+lokalerid).is(":checked"))
            {
                count_first = count_first + 1;
            }
            if($('#wed_0_'+lokalerid).is(":checked"))
            {
                count_first = count_first + 1;
            }
            if($('#thu_0_'+lokalerid).is(":checked"))
            {
                count_first = count_first + 1;
            }
            if($('#fri_0_'+lokalerid).is(":checked"))
            {
                count_first = count_first + 1;
            }
            if($('#sat_0_'+lokalerid).is(":checked"))
            {
                count_first = count_first + 1;
            }
            if($('#sun_0_'+lokalerid).is(":checked"))
            {
                count_first = count_first + 1;
            }


            if($('#mon_1_'+lokalerid).is(":checked"))
            {
                count_second = count_second + 1;
            }
            if($('#tue_1_'+lokalerid).is(":checked"))
            {
                count_second = count_second + 1;
            }
            if($('#wed_1_'+lokalerid).is(":checked"))
            {
                count_second = count_second + 1;
            }
            if($('#thu_1_'+lokalerid).is(":checked"))
            {
                count_second = count_second + 1;
            }
            if($('#fri_1_'+lokalerid).is(":checked"))
            {
                count_second = count_second + 1;
            }
            if($('#sat_1_'+lokalerid).is(":checked"))
            {
                count_second = count_second + 1;
            }
            if($('#sun_1_'+lokalerid).is(":checked"))
            {
                count_second = count_second + 1;
            }


            if($('#mon_2_'+lokalerid).is(":checked"))
            {
                count_third = count_third + 1;
            }
            if($('#tue_2_'+lokalerid).is(":checked"))
            {
                count_third = count_third + 1;
            }
            if($('#wed_2_'+lokalerid).is(":checked"))
            {
                count_third = count_third + 1;
            }
            if($('#thu_2_'+lokalerid).is(":checked"))
            {
                count_third = count_third + 1;
            }
            if($('#fri_2_'+lokalerid).is(":checked"))
            {
                count_third = count_third + 1;
            }
            if($('#sat_2_'+lokalerid).is(":checked"))
            {
                count_third = count_third + 1;
            }
            if($('#sun_2_'+lokalerid).is(":checked"))
            {
                count_third = count_third + 1;
            }
            var error_counter = parseInt($('#error_counter').val());

            if((count_first > parseInt(first_val)) || (count_second > parseInt(second_val)) || (count_third > parseInt(third_val)))
            {
                // alert('Program Koden er ikke den samme som den valgte programkode.');
                $('#error_msg').html("Program Koden er ikke den samme som den valgte programkode.");
                $('#error_msg').show();
                setTimeout(function(){
                                        $('#error_msg').hide();
                                      }, 3000);
                // $('#error_msg').fadeOut(5000);
                if($('#'+st_id).is(":checked"))
                {
                  error_counter = error_counter + 1;
                  // console.log('1111111111111111111111111111111111111111111');
                }
                else
                {
                  error_counter = error_counter - 1;
                  // console.log('2222222222222222222222222222222222222');
                }
                $('#error_counter').val(error_counter);
                $('#days_'+lokalerid).css('background-color', '#f000000f');
                $('#submitHent').prop('disabled', true);
                return false;
            }
            if((count_first < parseInt(first_val)) || (count_second < parseInt(second_val)) || (count_third < parseInt(third_val)))
            {
                 $('#error_msg').html("Program Koden er ikke den samme som den valgte programkode.");
                 $('#error_msg').show();
                 setTimeout(function(){
                                        $('#error_msg').hide();
                                      }, 3000);
                //  $('#error_msg').fadeOut(5000);
                 if($('#'+st_id).is(":checked"))
                {
                  error_counter = error_counter + 1;
                  // console.log('333333333333333333333333333333333333333');
                }
                else
                {
                  error_counter = error_counter - 1;
                  // console.log('44444444444444444444444444444444');
                }
                 $('#error_counter').val(error_counter);
                 $('#days_'+lokalerid).css('background-color', '#f000000f');
                 $('#submitHent').prop('disabled', true);
                // alert('Program Koden er ikke den samme som den valgte programkode.');
                return false;
            }
            if($('#'+st_id).is(":checked"))
            {
              error_counter = error_counter + 1;
              $('#days_'+lokalerid).css('background-color', '#ffffff');
              // console.log('555555555555555555555555555555555555555');
              // $('#ids_selected').val('');
            }
            else
            {
              error_counter = error_counter - 1;
              $('#days_'+lokalerid).css('background-color', '#ffffff');
              // console.log('6666666666666666666666666666');
              // $('#ids_selected').val('');
            }
            $('#error_counter').val(error_counter);
            if(error_counter == 0)
            {
              $('#days_'+lokalerid).css('background-color', '#ffffff');
              $('#submitHent').prop('disabled', false);
            }
            let lokalerDaysMonArr = [];
            let lokalerDaysTueArr = [];
            let lokalerDaysWedArr = [];
            let lokalerDaysThuArr = [];
            let lokalerDaysFriArr = [];
            let lokalerDaysSatArr = [];
            let lokalerDaysSunArr = [];
            let i = 0;
            if($('#mon_0_'+lokalerid).is(":checked"))
            {
              lokalerDaysMonArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysMonArr[i] = 0;
              i = i + 1;
            }
            if($('#mon_1_'+lokalerid).is(":checked"))
            {
              lokalerDaysMonArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysMonArr[i] = 0;
              i = i + 1;
            }
            if($('#mon_2_'+lokalerid).is(":checked"))
            {
              lokalerDaysMonArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysMonArr[i] = 0;
              i = i + 1;
            }

            i = 0;
            if($('#tue_0_'+lokalerid).is(":checked"))
            {
              lokalerDaysTueArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysTueArr[i] = 0;
              i = i + 1;
            }
            if($('#tue_1_'+lokalerid).is(":checked"))
            {
              lokalerDaysTueArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysTueArr[i] = 0;
              i = i + 1;
            }
            if($('#tue_2_'+lokalerid).is(":checked"))
            {
              lokalerDaysTueArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysTueArr[i] = 0;
              i = i + 1;
            }

            i = 0;
            if($('#wed_0_'+lokalerid).is(":checked"))
            {
              lokalerDaysWedArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysWedArr[i] = 0;
              i = i + 1;
            }
            if($('#wed_1_'+lokalerid).is(":checked"))
            {
              lokalerDaysWedArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysWedArr[i] = 0;
              i = i + 1;
            }
            if($('#wed_2_'+lokalerid).is(":checked"))
            {
              lokalerDaysWedArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysWedArr[i] = 0;
              i = i + 1;
            }

            i = 0;
            if($('#thu_0_'+lokalerid).is(":checked"))
            {
              lokalerDaysThuArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysThuArr[i] = 0;
              i = i + 1;
            }
            if($('#thu_1_'+lokalerid).is(":checked"))
            {
              lokalerDaysThuArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysThuArr[i] = 0;
              i = i + 1;
            }
            if($('#thu_2_'+lokalerid).is(":checked"))
            {
              lokalerDaysThuArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysThuArr[i] = 0;
              i = i + 1;
            }

            i = 0;
            if($('#fri_0_'+lokalerid).is(":checked"))
            {
              lokalerDaysFriArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysFriArr[i] = 0;
              i = i + 1;
            }
            if($('#fri_1_'+lokalerid).is(":checked"))
            {
              lokalerDaysFriArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysFriArr[i] = 0;
              i = i + 1;
            }
            if($('#fri_2_'+lokalerid).is(":checked"))
            {
              lokalerDaysFriArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysFriArr[i] = 0;
              i = i + 1;
            }

            i = 0;
            if($('#sat_0_'+lokalerid).is(":checked"))
            {
              lokalerDaysSatArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysSatArr[i] = 0;
              i = i + 1;
            }
            if($('#sat_1_'+lokalerid).is(":checked"))
            {
              lokalerDaysSatArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysSatArr[i] = 0;
              i = i + 1;
            }
            if($('#sat_2_'+lokalerid).is(":checked"))
            {
              lokalerDaysSatArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysSatArr[i] = 0;
              i = i + 1;
            }

            i = 0;
            if($('#sun_0_'+lokalerid).is(":checked"))
            {
              lokalerDaysSunArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysSunArr[i] = 0;
              i = i + 1;
            }
            if($('#sun_1_'+lokalerid).is(":checked"))
            {
              lokalerDaysSunArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysSunArr[i] = 0;
              i = i + 1;
            }
            if($('#sun_2_'+lokalerid).is(":checked"))
            {
              lokalerDaysSunArr[i] = 1;
              i = i + 1;
            }
            else
            {
              lokalerDaysSunArr[i] = 0;
              i = i + 1;
            }

            // console.log('//////////////// Mon /////////////////////');
            // $.each(lokalerDaysMonArr, function(index, value){
            //   console.log(index + ": " + value + '<br>');
            // });

            // console.log('//////////////// Tue /////////////////////');
            // $.each(lokalerDaysTueArr, function(index, value){
            //   console.log(index + ": " + value + '<br>');
            // });
            
            $.post(
            '{{ secure_url("/tilbud/opretLokaleDays") }}',
            {
                tdid : lokalerid,
                tilbud_id : tilbud_id,
                tilbudType : 'E',
                row_key : row_key, 
                lokalerDaysMon : lokalerDaysMonArr,
                lokalerDaysTue : lokalerDaysTueArr, 
                lokalerDaysWed : lokalerDaysWedArr,
                lokalerDaysThu : lokalerDaysThuArr,
                lokalerDaysFri : lokalerDaysFriArr,
                lokalerDaysSat : lokalerDaysSatArr,
                lokalerDaysSun : lokalerDaysSunArr,
                _token : '{{ csrf_token() }}'
            },
            function(data)
            {
              
            }).fail(function(){
                            alert('1. Internal Server Error');
                        });

      });
      function getCode(val)
      {
        if($('#code2_'+val).prop("checked") == false)
        {
          $('#code_'+val).val("");
          $('#code_second_'+val).val("");
          
          // $('#print_stricker .top_'+val).hide();
          // $('#print_stricker .top2_'+val).hide();
          // $('#print_stricker .middel_'+val).hide();
          // $('#print_stricker .bottom_'+val).hide();
        }
        else
        {
          var value = $('#code2_'+val).val(); 
          $('#code_'+val).val(value);
          $('#code_second_'+val).val(value);
          // $('#print_stricker .top_'+val).show();
          // $('#print_stricker .top2_'+val).show();
          // $('#print_stricker .middel_'+val).show();
          // $('#print_stricker .bottom_'+val).show();
        }
      }
    </script>
  @endif
@endif
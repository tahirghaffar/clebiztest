
        <ul>
            <li 
                @if($menu == 'home')
                  class="current"
                @endif
                >
                <a 
                    @if($menu == 'home')
                      class="current"
                    @endif 
                    href="{{ secure_url('/home') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Overblik">
                <i class="icon-home"></i>
              </a>
            </li>
            <li
              @if($menu == 'kunder')
                class="current"
              @endif 
              >
              <a 
                  @if($menu == 'kunder')
                    class="current"
                  @endif 
                  href="{{ secure_url('/kunder') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Kunder">
                <i class="icon-group"></i>
              </a>
            </li>
            <li
              @if($menu == 'dokumenter')
                class="current"
              @endif 
              >
              <a 
                  @if($menu == 'dokumenter')
                    class="current"
                  @endif 
                  href="{{ secure_url('/dokumenter') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Dokumenter">
                <i class="icon-folder-open"></i>
              </a>
            </li>
            <li
              @if($menu == 'tilbud')
                class="current"
              @endif 
              >
              <a 
                  @if($menu == 'tilbud')
                    class="current"
                  @endif 
                  href="{{ secure_url('/tilbud') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Tilbud">
                <i class="icon-book"></i>
              </a>
            </li>
            {{-- <li 
              @if($menu == 'abonnement')
                class="current"
              @endif 
              >  
              <a 
                  @if($menu == 'abonnement')
                    class="current"
                  @endif 
                  href="{{ secure_url('/abonnement') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Abonnement">
                <i class="icon-rss-sign"></i>
              </a>
            </li> --}}
            <li
              @if($menu == 'kalender')
                class="current"
              @endif 
              >
              <a 
                  @if($menu == 'kalender')
                    class="current"
                  @endif 
                  href="{{ secure_url('/kalender') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Kalender">
                  @php
                  if(isset($fetchCompany->id))
                  {
                    $company_info_id = $fetchCompany->id;
                  }
                  else if(isset($company_info->id))
                  {
                    $company_info_id = $company_info->id;
                  }
                  $paamindelser = DB::table('paamindelser')
                                      ->where('company_id','=',$company_info_id)
                                      ->where('tidspunkt','>=',mktime(0,0,0, date("m", time()), date("d",time()), date("Y",time())))
                                      ->where('tidspunkt','<=',mktime(23,59,59, date("m", time()), date("d",time()), date("Y",time())))
                                      ->orderby('tidspunkt','ASC')->get();  

                  @endphp  
                  @if(count($paamindelser) >= 1)                 
                  <span class="badge">{{ count($paamindelser) }}</span>     
                  @endif         
                  <i class="icon-calendar"></i>
              </a>
            </li>
            @if($has_admin)
            <li
              @if($menu == 'admin')
                class="current"
              @endif
              >
              <a 
                  @if($menu == 'admin')
                    class="current"
                  @endif 
                  href="{{ secure_url('admin/dashboard') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Administration">
                <i class="icon-legal"></i>
              </a>
            </li>
            @endif
          </ul>  
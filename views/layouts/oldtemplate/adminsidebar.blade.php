
        <ul>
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
            <li
              @if($menu == 'clebiz')
                class="current"
              @endif
              >
              <a 
                  @if($menu == 'clebiz')
                    class="current"
                  @endif 
                  href="{{ secure_url('admin/clecoplan') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Clebiz">
                  <i class="icon-building"></i>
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
                  href="{{ secure_url('admin/kunder') }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Kunder">
                  <i class="icon-dollar"></i>
              </a>
            </li>
            @endif
          </ul>  
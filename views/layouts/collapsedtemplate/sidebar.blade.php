
    <!-- Brand Logo -->
    <a href="{{ secure_url('/home') }}" class="brand-link">
      <img src="{{ asset('assets/dist/img/clebiz6060.png') }}" alt="Clebiz" class="brand-image img-circle elevation-3" style="opacity:.8; background:#fff;">
      <span class="brand-text font-weight-light">{{ config('app.name', 'Laravel') }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('assets/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Overblik
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ secure_url('/member/kunder') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Se kunder</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ secure_url('/member/kalender') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Se påmindelser</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ secure_url('/member/tilbud') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Se tilbud</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Kunder
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ secure_url('/member/kunder') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Se kunder</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ secure_url('/member/kunder/opret') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Opret kunde</p>
                  </a>
                </li>
              </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-folder-open"></i>
              <p>
                Dokumenter
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ secure_url('/member/dokumenter') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Se dokumenter</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ secure_url('/member/dokumenter/upload') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Upload dokument</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ secure_url('/member/dokumenter/skabelon') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Opret skabelon</p>
                  </a>
                </li>
              </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Tilbud
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ secure_url('/member/tilbud') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Se tilbud</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ secure_url('/member/tilbud/opret') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Opret tilbud</p>
                  </a>
                </li>
              </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-rss-square"></i>
              <p>
                Abonnement
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ secure_url('/member/abonnement') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Betalingshistorik</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ secure_url('/member/kunder/subscribe') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Abonnere</p>
                  </a>
                </li>
                {{-- @if($company->member_ship != 'basis') --}}
                <li class="nav-item">
                    <a href="{{ secure_url('/member/product') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Produkt</p>
                    </a>
                  </li>
                  {{-- @else  --}}
                  {{-- <li class="nav-item">
                    <a href="{{ secure_url('/member//kunder/subscribe/3') }}" class="nav-link">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Produkt</p>
                    </a>
                  </li> --}}
                  {{-- @endif --}}
              </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>
                Kalender
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ secure_url('/member/kalender') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Se kalender</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ secure_url('/member/kalendernote') }}" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Tilføj påmindelse</p>
                  </a>
                </li>
              </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="nav-icon far fa-circle text-danger"></i>
              <p class="text">{{ __('Logout') }}</p>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
          </li>
         
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  
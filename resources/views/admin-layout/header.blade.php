<!--begin::Header-->
    <nav class="col-12 col-sm-12 app-header navbar navbar-expand bg-body"> <!--begin::Container-->
      <div class="container-fluid"> <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
          <li class="nav-item"> <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"> 
            <i
                class="bi bi-list"></i> </a> </li>
          <li class="nav-item d-none d-md-block"> <a href="#" class="nav-link">Home</a> </li>
        </ul> <!--end::Start Navbar Links--> <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto"> 
          <!--begin::Navbar Search-->
          <!-- <li class="nav-item"> <a class="nav-link" data-widget="navbar-search" href="#" role="button"> <i
                class="bi bi-search"></i> </a>
          </li>  -->
          <!--end::Navbar Search--> 
          <!--begin::Messages Dropdown Menu-->          
          <!-- <li class="nav-item"> <a class="nav-link" href="#" data-lte-toggle="fullscreen"> <i data-lte-icon="maximize"
                class="bi bi-arrows-fullscreen"></i> <i data-lte-icon="minimize" class="bi bi-fullscreen-exit"
                style="display: none;"></i> </a> 
          </li>  -->
          <!--end::Fullscreen Toggle--> 
          <!--begin::User Menu Dropdown-->
          <li class="nav-item dropdown user-menu"> <a href="#" class="nav-link dropdown-toggle"
              data-bs-toggle="dropdown"> 
              <!-- <img src="{{ asset('images/user.png') }}"
                class="user-image rounded-circle shadow" alt="User Image">  -->
                <i class="bi bi-person-fill"></i>
                <span class="d-none d-md-inline"></span> {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end"> 
              <!--begin::Menu Body-->
              <!--end::Menu Body--> <!--begin::Menu Footer-->
              <li class="user-footer border">
                <a href="{{ route('profile.show') }}" class="btn btn-default btn-flat">Profile</a>
              </li>
              <li class="user-footer border">
                <form method="POST" action="{{ route('logout') }}" x-data>
                  @csrf
                  <button type="submit" class=" btn btn-default btn-flat px-4 py-2 text-sm ">
                    {{ __('Log Out') }}
                  </button>
                </form>
              </li> <!--end::Menu Footer-->
            </ul>
          </li> <!--end::User Menu Dropdown-->
        </ul> <!--end::End Navbar Links-->
      </div> <!--end::Container-->
    </nav> 
    <!--end::Header--> 
    <!--begin::Sidebar-->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark"> <!--begin::Sidebar Brand-->
        <div class="sidebar-brand"> 
          <!--begin::Brand Link--> <a href="{{ url('/dashboard') }}" class="brand-link">
          <!--begin::Brand Image--> <img src="{{ asset('images/Sarpay-logo.jpg') }}" alt=" Site Logo"
            class="brand-image opacity-75 shadow">
        </div>
      <!--end::Sidebar Brand--> <!--begin::Sidebar Wrapper-->
      <div class="sidebar-wrapper">
        <nav class="mt-2"> <!--begin::Sidebar Menu-->
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
            aria-label="Main navigation" data-accordion="false" id="navigation">
            <li class="nav-item fw-bold"> <a href="{{ url('/admin/dashboard') }}" class="nav-link @if(Request::segment(2) == 'dashboard') active @endif"> 
                <i class="nav-icon bi bi-speedometer"></i>
                <p>Dashboard </p>
                <!-- {{ Request::segment(2) }} -->
              </a> 
            </li>
          
            <li class="nav-item fw-bold"> <a href="{{ route('admin.news.index') }}"  class="nav-link @if(Request::segment(2) == 'news') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  သတင်း
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.photo-news.index') }}"  class="nav-link @if(Request::segment(2) == 'photo-news') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  ဓာတ်ပုံ ကဏ္ဍ
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.swaeson.index') }}"  class="nav-link @if(Request::segment(2) == 'swaeson') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  စွယ်စုံကျမ်း 
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.pyithu-book.index') }}"  class="nav-link @if(Request::segment(2) == 'pyithu-book') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  ပြည်သူ့လက်စွဲစာစဉ်  
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.shwethway-journals.index') }}"  class="nav-link @if(Request::segment(2) == 'shwethway-journals') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  ရွှေသွေး ဂျာနယ်  
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.thuta_padaythar.index') }}"  class="nav-link @if(Request::segment(2) == 'thuta_padaythar') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  သုတပဒေသာ စာစောင်   
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.sarpay_yaychansin.index') }}"  class="nav-link @if(Request::segment(2) == 'sarpay_yaychansin') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  စာပေရေချမ်းစဉ်    
                </p>
              </a>
              
            </li>

            <li class="nav-item fw-bold"> <a href="{{ route('admin.pyantan.index') }}"  class="nav-link @if(Request::segment(2) == 'pyantan') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  ပြန်တမ်းများ   
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.new_book.index') }}"  class="nav-link @if(Request::segment(2) == 'new_book') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  အသစ်ထွက်ရှိ‌သော စာအုပ်များ   
                </p>
              </a>
              
            </li>
            <li class="nav-item fw-bold"> <a href="{{ route('admin.monthly_book.index') }}"  class="nav-link @if(Request::segment(2) == 'monthly_book') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  လစဉ်ပေးပို့သော စာအုပ်များ   
                </p>
              </a>
              
            </li>

            <li class="nav-item fw-bold"> <a href="{{ url('/admin/category') }}"  class="nav-link @if(Request::segment(2) == 'category') active @endif"> <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  Category
                </p>
              </a>
              
            </li>
            
            <li class="nav-item"> 
              <a href="{{ route('logout') }}" class="nav-link"> <i class="nav-icon bi bi-box-arrow-in-right"></i>
                <form method="POST" action="{{ route('logout') }}" x-data>
                  @csrf
                  <button type="submit" >
                    {{ __('Log Out') }}
                  </button>
              </form>
              </a>
            </li>
            
          </ul> <!--end::Sidebar Menu-->
        </nav>
      </div> <!--end::Sidebar Wrapper-->
    </aside> 
    <!--end::Sidebar--> 
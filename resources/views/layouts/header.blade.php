<div class="container" >
    <div class="row" style="background-color: #3d566e; height: 50px; border-bottom: 3px solid #e74c3c; font-weight: bold;font-size: 0.9rem;">
        <div class="col-lg-12">
            <nav class="navbar navbar-expand-lg navbar-light" >
                <button class="navbar-toggler bg-danger" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- {{ Request::segment(1) }} -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent"  >
                    <ul class="navbar-nav mr-auto ">
                        <li class="nav-item" > 
                            <a class="nav-link @if(Request::segment(1) == '') active @elseif(Request::segment(1) == 'index') active  @endif" href="{{ url('/index') }}">ပင်မစာမျက်နှာ </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(Request::segment(1) == 'news') active @endif" href="{{ url('/news') }}">သတင်းကဏ္ဍ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(Request::segment(1) == 'galleries') active @endif" href="{{ url('/galleries') }}">ဓာတ်ပုံကဏ္ဍ</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle @if(Request::segment(1) == 'book') active @endif" href="#" id="navbarDropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            စာ‌ပေဗိမာန် 
                            </a>
                            <div class="dropdown-menu rounded-0" aria-labelledby="navbarDropdown1" style="margin-top:1px;background-color: #df4c3d;" >
                                <a class="dropdown-item dropdown-a" href="{{ url('/book/swaesone-info') }}" style="text-decoration:none;font-size: 0.9rem;"> <i class="bi bi-caret-right"></i> စွယ်စုံကျမ်း</a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/book/pyithu-info') }}"style="text-decoration:none;font-size: 0.9rem;"> <i class="bi bi-chevron-right"></i>ပြည်သူ့လက်စွဲ စာစဉ်</a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/book/shwethway-info') }}" style="text-decoration:none;font-size: 0.9rem;"> <i class="bi bi-chevron-right"></i>ရွှေသွေး ဂျာနယ် </a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/book/thuta-info') }}" style="text-decoration:none;font-size: 0.9rem;"> <i class="bi bi-chevron-right"></i>သုတပဒေသာ စာစောင် </a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/book/sarpay-yaychansin') }}" style="text-decoration:none;font-size: 0.9rem;"> <i class="bi bi-chevron-right"></i>စာပေရေချမ်းစဉ် </a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/book/pyantan-info') }}" style="text-decoration:none;font-size: 0.9rem;"> <i class="bi bi-chevron-right"></i>ပြန်တမ်းများ </a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/book/history') }}" style="text-decoration:none;font-size:0.9rem;"> <i class="bi bi-chevron-right"></i>သမိုင်းအကျဉ်း </a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                စာအုပ်စာစောင်များ <i class="bi bi-chevron-down"></i>
                            </a>
                            <div class="dropdown-menu rounded-0" aria-labelledby="navbarDropdown2" style="margin-top:1px;background-color: #df4c3d;">
                                <a class="dropdown-item dropdown-a" href="/book/new_book" style="text-decoration:none;font-size: 0.9rem;"><i class="bi bi-chevron-right"></i>အသစ်ထွက်ရှိသော စာအုပ်များ </a>
                                <a class="dropdown-item dropdown-a" href="#" style="text-decoration:none;font-size: 0.9rem;"><i class="bi bi-chevron-right"></i>လစဉ်ပေးပို့သော စာအုပ်များ </a>
                                <a class="dropdown-item dropdown-a" href="#" style="text-decoration:none;font-size: 0.9rem;"><i class="bi bi-chevron-right"></i>စာပေဆုရ စာအုပ်များ </a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown3" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                စာကြည့်တိုက်များ <i class="bi bi-chevron-down"></i>
                            </a>
                            <div class="dropdown-menu rounded-0" aria-labelledby="navbarDropdown3" style="margin-top:1px;background-color: #df4c3d;">
                                <a class="dropdown-item dropdown-a" href="{{ url('/libraries/public-lib') }}" style="text-decoration:none;font-size: 0.9rem;color:white;"><i class="bi bi-chevron-right"></i>ပြည်သူ့စာကြည့်တိုက် </a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/libraries/ref-lib') }}" style="text-decoration:none;font-size: 0.9rem;color:white;"><i class="bi bi-chevron-right"></i>ရည်ညွှန်းစာကြည့်တိုက် </a>
                                <a class="dropdown-item dropdown-a" href="{{ url('/libraries/child-lib') }}" style="text-decoration:none;font-size: 0.9rem;color:white;"><i class="bi bi-chevron-right"></i>ကလေးစာကြည့်တိုက် </a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/pages/bookshop') }}">စာအုပ်အရောင်းဆိုင်</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/pages/development') }}">စာပေဖွံ့ဖြိုးရေး </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</div>
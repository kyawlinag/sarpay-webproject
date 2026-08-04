@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> ပြည်သူ့ စာကြည့်တိုက် </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a>  &gt; <span class="active"> ပြည်သူ့ စာကြည့်တိုက် </span>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="card library-card" style="border:none;">
                    <img src="{{ asset('images/publicL2.jpg') }}" class="img-thumbnail img-fluid library-image" alt="" >
                    <div class="card-body px-0">
                        <h2 class="library-title"> ပြည်သူ့စာကြည့်တိုက်  </h2>
                        <p class="library-text">
                            စာပေဗိမာန်ကို ၁၉၅၅ ခုနှစ် မေလတွင် ၅၂၉-၅၃၁ ကုန်သည်လမ်းသို့ ပြောင်းရွှေ့ဖွင့်လှစ်ခဲ့ပြီးနောက် ၁၉၅၆ ခုနှစ် မတ်လ ၁၃ ရက်နေ့တွင် စာပေဗိမာန် ပြည်သူ့စာကြည့်တိုက်ကို ဖွင့်လှစ် ခဲ့သည်။ စာပေဗိမာန် စာကြည့်တိုက်ကို နံနက် ၁၀း၀၀ နာရီမှ ညနေ ၀၆း၀၀ နာရီအထိနှင့် စနေနေ့တွင် နေ့လယ် ၁၂း၀၀ နာရီမှ ညနေ ၀၆း၀၀ နာရီ အထိ ဖွင့်လှစ် ပေးခဲ့သည်။ စာပေဗိမာန် စာကြည့်တိုက်တွင် အသင်းဝင်လိုပါက အသင်းဝင်နိုင်သည်။ သာမာန်အသင်းသားအဖြစ် အသင်း ဝင်ကြေး ၂၀၀၀၊ နှစ်စဉ်ကြေး ၁၅၀၀ ပေးသွင်းပြီး စာဖတ်ခွင့်၊ မိတ္တူကူးခွင့် ရှိသည်။ အထူးအသင်းသားအဖြစ် အသင်းဝင်ကြေး ၅၀၀၀၊ နှစ်စဉ်ကြေး ၃၀၀၀ ပေးသွင်းပြီး စာဖတ်ခွင့်၊ မိတ္တူကူးခွင့်အပြင် စာအုပ်နှစ်အုပ် တစ်အုပ်လျှင် ၁၀ ရက် အခမဲ့ငှားခွင့်ရှိသည်။ ပြည်သူ့စာကြည့်တိုက်တွင် ဖတ်ရှုနိုင်သောနေ့စဉ် ထုတ်သတင်းစာများမှာ
                        </p>
                        <ul style="list-style:none;font-family:pyidaungsu;color: #555;font-size: 0.9em;" >
                            <li>(က) မြန်မာ့အလင်း</li>
                            <li>(ခ) ကြေးမုံ</li>
                            <li>(ဂ) The New Light Of Myanmar</li>
                            <li>(ဃ) မြို့တော်သတင်း </li>
                            တို့ ဖြစ်ပါသည်။
                        </ul>
                        <p class="library-text">
                            စာပေဗိမာန်ပြည်သူ့စာကြည့်တိုက်တွင် စာဖတ်သူပြည်သူများစိတ် အေးချမ်းစွာ စာပေဖတ်ရှု့လေ့လာနိုင်ရန်"ပညာရှာသူ တို့ဝိုင်းကူ" ဟူသောဆောင်ပုဒ်နှင့်အညီ ဝန်ထမ်းများက စာအုပ်စာတမ်းများဖြင့်ဝန်ဆောင်မှုပေးလျက်ရှိပါသည်။ စာကြည့်တိုက်တွင်အထူးအသင်းဝင်၊ သာမန်အသင်းဝင်၊ ကလေးအသင်းဝင်များကိုစာအုပ်များငှားရမ်းပေးခြင်းဖြင့်ဝန်ဆောက်မှုပေးလျက်ရှိသည်။ စာဖတ်သူများအပြင် သုတေသနပြုစုသူ၊ စာတမ်းပြုစုသူများကိုလည်း ရည်းညွှန်းကိုးကားရန် အတွက် စာအုပ်စာတမ်းများဖြင့် ကူညီဆောင်ရွက်ပေးလျက်ရှိပါသည်။ စာကြည့်တိုက်သို့လက်တွေ့ကွင်းဆင်း လေ့လာသူများကိုလည်း ဝန်ဆောင်မှုပေးလျက်ရှိပါသည်။

ယခုအခါ ရန်ကုန်တက္ကသိုလ်စာကြည့်တိုက်နှင့် သုတပညာဌာနက ကြီးမှူးဖွင့်လှစ်သည့် စာကြည့်တိုက်နှင့် သုတပညာဘွဲ့လွန်ဒီပလိုမာသင်တန်းအမှတ်စဉ် (၂၉) မှ သင်တန်းသူနှစ်ဦးသည် ကွင်းဆင်းလေ့လာလျက်ရှိရာ စာကြည့်တိုက်ဝန်ထမ်းများက လိုအပ်သည်များကူညီဆောင်ရွက်ပေးလျက်ရှိပါသည်။
                        </p>

                        <h2 class="library-title"> အသင်းဝင်ပုံစံ စည်းကမ်းချက်များ  </h2>

                        <img src="{{ asset('images/member-Form.jpg') }}" class="img-thumbnail img-fluid library-image" alt="" >
                        
                        <h2 class="library-title"> ပြည်သူ့စာကြည့်တိုက်တွင် အများပြည်သူများ စာဖတ်ရှုနေပုံ </h2>

                        <div class="row">
                            <section class="gallery-section mb-5 col-sm-12 col-md-12 col-lg-12">
                                                               
                                <div class="row g-4">
                                    <div class="col-sm-6 col-md-4 col-lg-4 ">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="0">
                                                <img src="{{ asset('images/pbOne.jpg') }}" alt="Meeting" class="img-fluid">
                                                <div class="hover-overlay"><span>🔍 View</span></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="1">
                                                <img src="{{ asset('images/pbTwo.jpg') }}" alt="Meeting" class="img-fluid">
                                                <div class="hover-overlay"><span>🔍 View</span></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="2">
                                                <img src="{{ asset('images/pbThree.jpg') }}" alt="Meeting" class="img-fluid">
                                                <div class="hover-overlay"><span>🔍 View</span></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content bg-dark border-0">
                        <div class="modal-header border-0 position-absolute top-0 end-0 z-3">
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div id="lightboxCarousel" class="carousel slide" data-bs-ride="false">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="{{ asset('images/pbOne.jpg') }}" class="d-block w-100" alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('images/pbTwo.jpg') }}" class="d-block w-100" alt="Image 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('images/pbThree.jpg') }}" class="d-block w-100" alt="Image 3">
                                    </div>
                                    
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#lightboxCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#lightboxCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-swaeson-info")
            </div>
        </div>
    </div>

@endsection
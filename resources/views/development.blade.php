@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> စာပေဖွံ့ဖြိုးရေး</div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span class="active"> စာပေဖွံ့ဖြိုးရေး  </span>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="card library-card" style="border:none;">
                    
                    <div class="card-body px-0">
                        <h2 class="library-title"> မြန်မာစာပေဖွံ့ဖြိုးရေးအတွက် စာပေဗိမာန်၏ ဆောင်ရွက်ချက်များ </h2>
                        <p class="library-text">
                            စာပေဗိမာန်အဖွဲ့သည် မြန်မာစာပေဖွံ့ဖြိုးရေးကို ရှေးရှု၍ စာပေနှီးနှောဖလှယ်ပွဲများနှင့် စာတမ်း ဖတ်ပွဲများကို ၁၉၆၅ခုနှစ်မှစ၍ကျင်းပခဲ့သည်။ ၂၀၀၀ပြည့်နှစ် ဇွန်လ(၁၉)ရက်မှ (၂၀)ရက်အထိကျင်းပပြုလုပ်ခဲ့ပါသည်။ စာပေစာတမ်းဖတ်ပွဲအထိ စာပေနှီးနှောဖလှယ်ပွဲနှင့် စာတမ်းဖတ်ပွဲပေါင်း (၂၄) ကြိမ် ကျင်းပခဲ့သည်။
                        </p>
                        <div class="row">
                            <section class="gallery-section mb-5 col-sm-12 col-md-12 col-lg-12">
                                                               
                                <div class="row g-4">
                                    <div class="col-sm-6 col-md-4 col-lg-4 ">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="0">
                                                <img src="{{ asset('images/dev1.jpg') }}" alt="Meeting" class="img-fluid">
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="1">
                                                <img src="{{ asset('images/dev2.jpg') }}" alt="Meeting" class="img-fluid">
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="2">
                                                <img src="{{ asset('images/dev3.jpg') }}" alt="Meeting" class="img-fluid">
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <h4 class="fw-bold">စာတမ်းဖတ်ပွဲများ </h4>
                        <p class="library-text">
                            စာပေဗိမာန်အဖွဲ့က ကြီးမှူးကျင်းပခဲ့သည့် စာပေနှီးနှောဖလှယ်ပွဲနှင့် စာတမ်းဖတ်ပွဲများမှာ အောက်ပါ အတိုင်းဖြစ်သည်။
                        </p>

                        <ul style="list-style:none;font-family:pyidaungsu;color: #555;font-size: 0.9em;" >
                            <li>(၁) ကလေးစာပေနှီးနှောဖလှယ်ပွဲ (၁၉၆၅) </li>
                            <li>(၂) သိပ္ပံစာပေနှီးနှောဖလှယ်ပွဲ (၁၉၆၇) ဖေဖော်ဝါရီ ၁၃-၁၈</li>
                            <li>(၃) စာကြည့်တိုက်လုပ်ငန်းနှီးနှောဖလှယ်ပွဲ (၁၉၆၈)</li>
                            <li>(၄) ဘာသာပြန်စာပေနှီးနှောဖလှယ်ပွဲ (၁၉၆၉) ၂၃-၂၇ </li>
                            <li>(၅) ပြဇာတ်နှင့်ပြဇာတ်စာပေနှီးနှောဖလှယ်ပွဲ (၁၉၇၀)</li>
                            <li>(၆) အတ္ထိုပ္ပတ္တိစာပေနှီးနှောဖလှယ်ပွဲ (၁၉၇၁)</li>
                            <li>(၇) နိုင်ငံတကာစာအုပ်နှစ် စာတမ်းဖတ်ပွဲ (၁၉၇၂)</li>
                            <li>(၈) ကလေးလူငယ်စာပေနှီးနှောဖလှယ်ပွဲ (၁၉၇၃) စက်တင်ဘာလ ၁၉-၂၁</li>
                            <li>(၉) စာနယ်ဇင်းသမိုင်းစာတမ်းဖတ်ပွဲ (၁၉၇၃)</li>
                            <li>(၁၀) သုတစာပေစာတမ်းဖတ်ပွဲ (၁၉၇၅) </li>
                            <li>(၁၁) ဝတ္ထုတိုစာတမ်းဖတ်ပွဲ (၁၉၇၈) </li>
                            <li>(၁၂) ဝတ္ထုရှည်စာတမ်းဖတ်ပွဲ (၁၉၇၉) ဒီဇင်ဘာ ၂၆-၂၈</li>
                            <li>(၁၃) ခရီးသွားစာပေစာတမ်းဖတ်ပွဲ (၁၉၇၉) </li>
                            <li>(၁၄) မြန်မာကဗျာစာတမ်းဖတ်ပွဲ (၁၉၈၁)</li>
                            <li>(၁၅) မြန်မာစကားပြေ စာတမ်းဖတ်ပွဲ (၁၉၈၁) </li>
                            <li>(၁၆) ပညာရပ်ဆိုင်ရာမြန်မာစာပေစာတမ်းဖတ်ပွဲ (၁၉၈၃)</li>
                            <li>(၁၇) မြန်မာရည်ညွှန်းစာအုပ်စာတမ်းဖတ်ပွဲ (၁၉၈၄) </li>
                            <li>(၁၈) ဝေဖန်ရေးစာပေစာတမ်းဖတ်ပွဲ (၁၉၈၅)</li>
                            <li>(၁၉) စာတမ်းငယ်စာပေစာတမ်းဖတ်ပွဲ (၁၉၈၆) </li>
                            <li>(၂၀) ဘာသာပြန်စာပေစာတမ်းဖတ်ပွဲ (၁၉၈၇)</li>
                            <li>(၂၁) ရိုးရာပုံပြင်စာတမ်းဖတ်ပွဲ (၁၉၈၇)</li>
                            <li>(၂၂) ဂန္တဝင်စာပေစာတမ်းဖတ်ပွဲ (၁၉၉၁)</li>
                            <li>(၂၃) ဇာတိမာန်စာပေစာတမ်းဖတ်ပွဲ (၁၉၉၂)</li>
                            <li>(၂၄) ဘာသာပြန်စာပေဖွံ့ဖြိုးတိုးတက်ရေးစာတမ်းဖတ်ပွဲ (၂၀၀၀)</li>
                        </ul>
                        <div class="row">
                            <section class="gallery-section mb-5 col-sm-12 col-md-12 col-lg-12">
                                                               
                                <div class="row g-4">
                                    <div class="col-sm-6 col-md-4 col-lg-4 ">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="0">
                                                <img src="{{ asset('images/dev4.jpg') }}" alt="Meeting" class="img-fluid">
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="1">
                                                <img src="{{ asset('images/dev5.jpg') }}" alt="Meeting" class="img-fluid">
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="2">
                                                <img src="{{ asset('images/dev6.jpg') }}" alt="Meeting" class="img-fluid">
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <h4 class="fw-bold">စာအုပ်စာပေပြပွဲများ </h4>
                        <p class="library-text">
                            စာပေဗိမာန်အဖွဲ့သည် မြန်မာစာပေဖွံ့ဖြိုးတိုးတက်ရေးအတွက် စာအုပ်ပြပွဲများကိုလည်း အခါအားလျော်စွာ ကျင်းပပေးခဲ့သည်။ ၁၉၇၂ ခုနှစ် နိုင်ငံတကာစာအုပ်နှစ်တွင် ရန်ကုန်မြို့တပ်မတော်ခန်းမတွင် စာနယ်ဇင်းတိုင်း ခေတ်သမိုင်း စာအုပ်ပြပွဲပြသခဲ့သည်။
                        </p>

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
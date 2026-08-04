@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> ကလေးစာကြည့်တိုက် </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a>  &gt; <span class="active"> ကလေးစာကြည့်တိုက် </span>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="card library-card" style="border:none;">
                    <img src="{{ asset('images/child-lib.jpg') }}" class="img-thumbnail img-fluid library-image" alt="" >
                    <div class="card-body px-0">
                        <h2 class="library-title"> ကလေးစာကြည့်တိုက် </h2>
                        <p class="library-text">
                            ကလေးစာကြည့်တိုက်ကို ၂၀၀၁ ခုနှစ် အောက်တိုဘာ ၁ ရက်နေ့တွင် တိုးချဲ့ဖွင့်လှစ်ခဲ့ပါသည်။
                        </p>
                        <h6 class="fw-bold">တည်နေရာ</h6>
                        <p class="library-text">
                            စာပေဗိမာန်ရုံး၏ မြေညီထပ်တွင် တည်ရှိပါသည်။
                        </p>
                        <h6 class="fw-bold">အသုံးပြုနိုင်ခွင့်</h6>
                        <p class="library-text">
                            အသက် ၁၂ နှစ်အောက် ကလေးများသာ အသုံးပြုနိုင်ပါသည်။ အသင်း ဝင်စရာမလိုဘဲ အခမဲ့ စာဖတ်ခြင်း၊ ဉာဏ်စမ်း Game ကစားခြင်း၊ တီဗွီကြည့်ခြင်းများ ခွင့်ပြုထားပါသည်။
                        </p>
                        <h6 class="fw-bold">ရည်ရွယ်ချက်</h6>
                        <p class="library-text">
                            ကလေးသူငယ်များ၏ ဉာဏ်ရည်မြင့်မားစေရန်၊ ဗဟုသုတနှင့် စာဖတ်ရှိန်မြှင့်တင်နိုင်ရန်၊ စာကြည့်တိုက်ကို အသုံးပြုတတ်စေရန်အတွက် ရည်ရွယ်ပြီးဖွင့်လှစ်ထားခြင်း ဖြစ်ပါသည်။
                        </p>
                        <h6 class="fw-bold">ထားရှိထားသော စာအုပ်၊စာပေပစ္စည်းများ</h6>
                        <p class="library-text">
                            <ul style="list-style:none;font-family:pyidaungsu;color: #555;font-size: 0.9em;" >
                                <li>- ကလေးဆိုင်ရာ စာပေမျိုးစုံ၊ ပန်းချီဆွဲခြင်း နှင့် ရောင်စုံခြယ် စာအုပ်များ</li>
                                <li>- ကစားစရာ(၁၄)မျိူး</li>
                                <li>- တီဗွီဂိမ်းစက်ဖြင့် ကစားနိုင်ခြင်း</li>
                                <li>- ပညာပေးဇာတ်လမ်း၊ ရုပ်ရှင်တို့ ကြည့်ရှုနိုင်ရန် တီဗွီ၊ ဒီဗီဒီစက်များ</li>
                                <li>- ပုံပြင်၊ စာစီစာကုံး၊ ကဗျာစာအုပ်၊ ကလေးစာပေ၊ ကာတွန်း၊ ဉာဏ်စမ်းစာအုပ် အစရှိသည့် ဗဟုသုတရဖွယ် စာအုပ်များ ထားရှိပါသည်။</li>
                            </ul>
                        </p>
                        <p class="library-text">
                            ကလေးစာကြည့်တိုက်တွင် ၂၀၁၃ ခုနှစ်အထိ မြန်မာစာအုပ် ၁၂၂၀၊ အင်္ဂလိပ်စာအုပ် ၁၆၅၈၊ မဂ္ဂဇင်း ၇၃၄၊ ဂျာနယ် ၂၉၆၀၊ ကာတွန်း ၁၈၁၊ စုစုပေါင်း ၆၇၅၃ အုပ် ထားရှိပါသည်။ စာအုပ်များကို ပြင်ပသို့မငှားပါ။ စာဖတ်ခန်းတွင်သာ ဖတ်ရှုရပါသည်။
                        </p>
                        
                        
                        <h2 class="library-title"> ကလေးစာကြည့်တိုက်တွင် ကလေးများစာအုပ်စာစောင်များ ဖတ်ရှုနေပုံ </h2>

                        <div class="row">
                            <section class="gallery-section mb-5 col-sm-12 col-md-12 col-lg-12">
                                                               
                                <div class="row g-4">
                                    <div class="col-sm-6 col-md-4 col-lg-4 ">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="0">
                                                <img src="{{ asset('images/childOne.jpg') }}" alt="Meeting" class="img-fluid">
                                                <div class="hover-overlay"><span>🔍 View</span></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="1">
                                                <img src="{{ asset('images/childTwo.jpg') }}" alt="Meeting" class="img-fluid">
                                                <div class="hover-overlay"><span>🔍 View</span></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="2">
                                                <img src="{{ asset('images/childThree.jpg') }}" alt="Meeting" class="img-fluid">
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
                                        <img src="{{ asset('images/childOne.jpg') }}" class="d-block w-100" alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('images/childTwo.jpg') }}" class="d-block w-100" alt="Image 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('images/childThree.jpg') }}" class="d-block w-100" alt="Image 3">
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
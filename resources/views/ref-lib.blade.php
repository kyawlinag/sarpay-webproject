@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> ရည်ညွှန်းစာကြည့်တိုက် </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a>  &gt; <span class="active"> ရည်ညွှန်းစာကြည့်တိုက် </span>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="card library-card" style="border:none;">
                    <img src="{{ asset('images/publicL2.jpg') }}" class="img-thumbnail img-fluid library-image" alt="" >
                    <div class="card-body px-0">
                        <h2 class="library-title"> ရည်ညွှန်းစာကြည့်တိုက်  </h2>
                        <p class="library-text">
                            စာပေဗိမာန်စာကြည့်တိုက်၏ ဌာနစိတ်တစ်ခုဖြစ်သော ရည်ညွှန်းစာပေဌာနစိတ်တွင် စာဖတ်သူများ ရည်ညွှန်းကိုးကားနိုင်ရန်အတွက် ဘာသာရပ်စုံ စာအုပ်များ ထားရှိပါသည်။ (၃၁-၅-၂၀၁၃) ခုနှစ် အထိ မြန်မာစာအုပ် ၄၄၈၂ အုပ်၊ အင်္ဂလိပ်စာအုပ် ၅၉၅၅ အုပ် စုစုပေါင်း ၁၀၄၃၇ အုပ် ထားရှိပါသည်။ ရည်ညွှန်းစာဖတ်ခန်းရှိ စာအုပ်များကို ပြင်ပသို့ ငှားရမ်းခွင့် မပြုပါ။ စာဖတ်ခန်းတွင်သာ ဖတ်ရှုလေ့လာနိုင်ပြီး စာအုပ်၏ အစိတ်အပိုင်းအချို့ကို မိတ္တူ ကူးလိုပါက ကူးယူနိုင်ရန် ခွင့်ပြုထားပါသည်။ ကျမ်းပြုစုသူများ၊ ဘာသာရပ်စုံ ကဏ္ဍအလိုက် လေ့လာဆည်းပူးနိုင်ရန် စီစဉ်ထားပါသည်။
                        </p>
                        
                        
                        <h2 class="library-title"> ရည်ညွှန်းစာကြည့်တိုက် ဓာတ်ပုံများ </h2>

                        <div class="row">
                            <section class="gallery-section mb-5 col-sm-12 col-md-12 col-lg-12">
                                                               
                                <div class="row g-4">
                                    <div class="col-sm-6 col-md-4 col-lg-4 ">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="0">
                                                <img src="{{ asset('images/ref-lib.jpg') }}" alt="Meeting" class="img-fluid">
                                                <div class="hover-overlay"><span>🔍 View</span></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="1">
                                                <img src="{{ asset('images/ref-lib2.jpg') }}" alt="Meeting" class="img-fluid">
                                                <div class="hover-overlay"><span>🔍 View</span></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 col-lg-4">
                                        <div class="gallery-card">
                                            <div class="img-container" data-bs-toggle="modal" data-bs-target="#galleryModal" data-slide-to="2">
                                                <img src="{{ asset('images/ref-lib3.jpg') }}" alt="Meeting" class="img-fluid">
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
                                        <img src="{{ asset('images/ref-lib.jpg') }}" class="d-block w-100" alt="Image 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('images/ref-lib2.jpg') }}" class="d-block w-100" alt="Image 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{ asset('images/ref-lib3.jpg') }}" class="d-block w-100" alt="Image 3">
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
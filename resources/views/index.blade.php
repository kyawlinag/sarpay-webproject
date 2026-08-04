@extends('layouts.app')

@section('content')
    <div class="container ">
        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md">
                        
                        <div class="showcase-wrapper">
                            <!-- 1. The Main Timed Slideshow -->
                            <div class="carousel-container">
                                <div id="timedCarousel" class="carousel slide" data-bs-ride="false">
                                    
                                    <div class="carousel-inner">
                                        @foreach($latestNews as $news)
                                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $news->feature_image) }}" class="d-block w-100 h-100" alt="{{ $news->title }}">
                                            <div class="carousel-caption d-none d-md-block text-left text-black p-0 w-100" style="background-color: rgba(255, 255, 255, 0.7);position: absolute; bottom: 0; left: 0; right: 0;">
                                                <h5>{{ $news->title }}</h5>
                                                <p>{{ $news->created_at->format('F j, Y') }}</p>
                                            </div>
                                        </div>

                                        @endforeach
                                        
                                        <!-- <div class="carousel-item active">
                                            <img src="https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcRNsRt8-qZMZCR-CEsZNDqVlal4do7s0rEZ3XFrCWXAt8hzyAyZ2epgnQwo_IydfWFpeWdJK0sk9yMMWRM" class="d-block w-100" alt="Mountain Lake">
                                            <div class="carousel-caption d-none d-md-block">
                                                <h5>Alpine Landscape</h5>
                                                <p>Image 1 of 4 from the synchronized gallery.</p>
                                            </div>
                                        </div>
                                        <div class="carousel-item">
                                            <img src="https://encrypted-tbn2.gstatic.com/licensed-image?q=tbn:ANd9GcS3c_xENNr4sri33COM5s12J7CiREFM8p_V-W1gDagd_WTagUfJC3WiER8VCAZPbwVuvcINC4eX0sCvUkM" class="d-block w-100" alt="Ocean Cliffs">
                                            <div class="carousel-caption d-none d-md-block">
                                                <h5>Coastal Cliffs</h5>
                                                <p>Image 2 of 4 from the synchronized gallery.</p>
                                            </div>
                                        </div>
                                        <div class="carousel-item">
                                            <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcRCytEQMnlCDVKrXVd1jwnJxmhCVR_36GJj2pl0XdDQd9-8XO9yj_4TwrCxaBoQ-hGACfFRltHFRLMUIT0" class="d-block w-100" alt="Misty Forest">
                                            <div class="carousel-caption d-none d-md-block">
                                                <h5>Misty Woodlands</h5>
                                                <p>Image 3 of 4 from the synchronized gallery.</p>
                                            </div>
                                        </div>
                                        <div class="carousel-item">
                                            <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcSJo134nMreGMyUt5TQO0Hdvj8LKt4qzprlCwOQ3P-3g5oM3wU81RweP2_AfOBg-7OLTtPJOkmvvZVA7HI" class="d-block w-100" alt="Desert Dunes">
                                            <div class="carousel-caption d-none d-md-block">
                                                <h5>Desert Horizon</h5>
                                                <p>Image 4 of 4 from the synchronized gallery.</p>
                                            </div>
                                        </div> -->
                                    </div>

                                    <!-- Arrows -->
                                    <button class="carousel-control-prev" type="button" data-bs-target="#timedCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#timedCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                    </button>

                                    <!-- Progress Bar Tracking Time -->
                                    <div class="carousel-progress-container">
                                        <div class="carousel-progress-bar" id="progressBar"></div>
                                    </div>

                                </div>
                            </div>

                            <!-- 2. The Slider Image Gallery Interlinked Underneath -->
                            <div class="thumbnail-gallery-slider" id="thumbGallery">
                                @foreach($latestNews as $news)
                                <div class="thumb-item active-thumb" data-slide-index="0">
                                    <img src="{{ asset('storage/' . $news->feature_image) }}" alt="Thumb {{ $loop->iteration }}">
                                </div>

                                @endforeach
                                <!-- <div class="thumb-item active-thumb" data-slide-index="0">
                                    <img src="https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcRNsRt8-qZMZCR-CEsZNDqVlal4do7s0rEZ3XFrCWXAt8hzyAyZ2epgnQwo_IydfWFpeWdJK0sk9yMMWRM" alt="Thumb 1">
                                </div>
                                <div class="thumb-item" data-slide-index="1">
                                    <img src="https://encrypted-tbn2.gstatic.com/licensed-image?q=tbn:ANd9GcS3c_xENNr4sri33COM5s12J7CiREFM8p_V-W1gDagd_WTagUfJC3WiER8VCAZPbwVuvcINC4eX0sCvUkM" alt="Thumb 2">
                                </div>
                                <div class="thumb-item" data-slide-index="2">
                                    <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcRCytEQMnlCDVKrXVd1jwnJxmhCVR_36GJj2pl0XdDQd9-8XO9yj_4TwrCxaBoQ-hGACfFRltHFRLMUIT0" alt="Thumb 3">
                                </div>
                                <div class="thumb-item" data-slide-index="3">
                                    <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcSJo134nMreGMyUt5TQO0Hdvj8LKt4qzprlCwOQ3P-3g5oM3wU81RweP2_AfOBg-7OLTtPJOkmvvZVA7HI" alt="Thumb 4">
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- End of slide show -->

                <div class="row">
                    <div class="container mt-1">
                        <div class="main-title-container">
                            <div class="main-title-bg">စာကြည့်တိုက်များ</div>
                        </div>

                        <div class="row g-4">
                            
                            <div class="col-md-4">
                                <div class="card library-card" style="border:none;">
                                    <img src="{{ asset('images/publicL.jpg') }}" class="img-thumbnail img-fluid library-image" alt="" >

                                    <div class="card-body px-0">
                                        <h2 class="library-title">ပြည်သူ့စာကြည့်တိုက်</h2>
                                        <p class="library-text">
                                            စာပေဗိမာန်ကို ၁၉၅၅ ခုနှစ် မေလတွင် ၅၂၉-၅၃၁ ကုန်သည်လမ်းသို့ ပြောင်းရွှေ့ဖွင့်လှစ်ခဲ့ပြီးနောက် ၁၉၅၆ ခုနှစ် မတ်လ ၁၃ ရက်နေ့တွင် စာပေဗိမာန် ပြည်သူ့စာကြည့်တိုက်ကို ဖွင့်လှစ်ခဲ့သည်။
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card library-card" style="border:none;">
                                    <img src="{{ asset('images/publicL2.jpg') }}" class="img-thumbnail img-fluid library-image" alt="" >
                                    <div class="card-body px-0">
                                        <h2 class="library-title">ရည်ညွှန်းစာကြည့်တိုက်</h2>
                                        <p class="library-text">
                                            စာပေဗိမာန်စာကြည့်တိုက်၏ ဌာနစိတ်တစ်ခုဖြစ်သော ရည်ညွှန်းစာပေဌာနစိတ်တွင် စာဖတ်သူများ ရည်ညွှန်းကိုးကားနိုင်ရန်အတွက် ဘာသာရပ်စုံ စာအုပ်များ ထားရှိပါသည်။
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card library-card" style="border:none;">
                                    <img src="{{ asset('images/publicL3.jpg') }}" class="img-thumbnail img-fluid library-image" alt="" >
                                    <div class="card-body px-0">
                                        <h2 class="library-title">ကလေးစာကြည့်တိုက်</h2>
                                        <p class="library-text">
                                            ကလေးစာကြည့်တိုက်ကို ၂၀၀၁ ခုနှစ် အောက်တိုဘာ ၁ ရက်နေ့တွင် တိုးချဲ့ဖွင့်လှစ်ခဲ့ပါသည်။ စာပေဗိမာန်ရုံး၏ မြေညီထပ်တွင် တည်ရှိပါသည်။
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                 <!-- For Library List -->
                
                <hr class="mt-0">
                <div class="row mt-3">
                    <div class="main-title-container">
                        <div class="main-title-bg"> ဓာတ်ပုံများ </div>
                    </div>
                </div>
                <div class="row">
                    <div class="slider-wrapper">
    
                        <button class="slider-nav-btn btn-prev" onclick="scrollSlider(-300)">&lt;</button>

                        <div class="gallery-slider-track" id="galleryTrack">
                        
                        <div class="gallery-card" data-bs-toggle="modal" data-bs-target="#previewModal" 
                            data-img="https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcRNsRt8-qZMZCR-CEsZNDqVlal4do7s0rEZ3XFrCWXAt8hzyAyZ2epgnQwo_IydfWFpeWdJK0sk9yMMWRM" 
                            data-caption="ပညာရေးဆိုင်ရာစကားဝိုင်းကျင်းပနေစဉ်">
                            <div class="image-hover-container">
                            <img src="https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcRNsRt8-qZMZCR-CEsZNDqVlal4do7s0rEZ3XFrCWXAt8hzyAyZ2epgnQwo_IydfWFpeWdJK0sk9yMMWRM" alt="Seminar view">
                            <div class="image-overlay">
                                <button class="btn btn-light btn-sm fw-bold shadow-sm">View Details</button>
                            </div>
                            </div>
                            <div class="card-caption-box">
                            ပညာရေးဆိုင်ရာစကားဝိုင်းကျင်းပနေစဉ်
                            </div>
                        </div>

                        <div class="gallery-card" data-bs-toggle="modal" data-bs-target="#previewModal" 
                            data-img="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcRCytEQMnlCDVKrXVd1jwnJxmhCVR_36GJj2pl0XdDQd9-8XO9yj_4TwrCxaBoQ-hGACfFRltHFRLMUIT0" 
                            data-caption="တက္ကသိုလ်ဆရာမများအသင်းမှကျင်းပသောပညာရေးဆိုင်ရာအခမ်းအနား">
                            <div class="image-hover-container">
                            <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcRCytEQMnlCDVKrXVd1jwnJxmhCVR_36GJj2pl0XdDQd9-8XO9yj_4TwrCxaBoQ-hGACfFRltHFRLMUIT0" alt="Presentation stage">
                            <div class="image-overlay">
                                <button class="btn btn-light btn-sm fw-bold shadow-sm">View Details</button>
                            </div>
                            </div>
                            <div class="card-caption-box">
                            တက္ကသိုလ်ဆရာမများအသင်းမှကျင်းပသောပညာရေးဆိုင်ရာအခမ်းအနား
                            </div>
                        </div>

                        <div class="gallery-card" data-bs-toggle="modal" data-bs-target="#previewModal" 
                            data-img="https://encrypted-tbn2.gstatic.com/licensed-image?q=tbn:ANd9GcS3c_xENNr4sri33COM5s12J7CiREFM8p_V-W1gDagd_WTagUfJC3WiER8VCAZPbwVuvcINC4eX0sCvUkM" 
                            data-caption="စာပေဗိမာန်စာပေစကားဝိုင်း (ဓမ္မရတနာဆရာတော်များ) အခမ်းအနားကျင်းပနေစဉ်">
                            <div class="image-hover-container">
                            <img src="https://encrypted-tbn2.gstatic.com/licensed-image?q=tbn:ANd9GcS3c_xENNr4sri33COM5s12J7CiREFM8p_V-W1gDagd_WTagUfJC3WiER8VCAZPbwVuvcINC4eX0sCvUkM" alt="Panel discussion">
                            <div class="image-overlay">
                                <button class="btn btn-light btn-sm fw-bold shadow-sm">View Details</button>
                            </div>
                            </div>
                            <div class="card-caption-box">
                            စာပေဗိမာန်စာပေစကားဝိုင်း (ဓမ္မရတနာဆရာတော်များ) အခမ်းအနားကျင်းပနေစဉ်
                            </div>
                        </div>

                        </div>

                        <button class="slider-nav-btn btn-next" onclick="scrollSlider(300)">&gt;</button>

                    </div>
                </div>

                <!-- for modal box  -->
                <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                        <div class="modal-header border-0 pb-0">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body pt-0">
                            <img src="" id="modalTargetImg" class="modal-img-preview mb-3 shadow-sm" alt="Preview Image">
                            <h5 class="text-center mt-2 px-3 fw-bold" id="modalTargetCaption"></h5>
                        </div>
                        </div>
                    </div>
                </div>

                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-home")
            </div>
        </div>
    </div>
@endsection
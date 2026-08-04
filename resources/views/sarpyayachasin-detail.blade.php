@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> စာပေရေချမ်းစဉ် </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span> စာပေဗိမာန်ထုတ် စာအုပ်များ </span> 
                &gt; <span class="active"> စာပေရေချမ်းစဉ် </span>
            </div>
        </div>
        <hr>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="row mt-4">
                    <div class="col-12 col-md-5">
                        <img src="{{ asset('images/sarpay-yaychansin.jpg') }}" class="img-fluid img-thumbnail w-100" alt="">
                    </div>
                    <div class="col-12 col-md-7">
                        <h4 class="pyithu-book-title">၂၀၁၈ ခုနှစ် နိုဝင်ဘာလအတွက် စာပေရေချမ်းစင်စာစဉ် ထွက်ရှိ</h4>
                        
                        <p class="article-text text-justify">
                            ၂၀၁၈ ခုနှစ်၊ နိုဝင်ဘာလအတွက် စာပေရေချမ်းစင်စာစဉ် (အတွဲ- ၆၊ အမှတ်- ၁၁) ကို ထုတ်ဝေဖြန့်ချိပြီး ဖြစ်သည်။ လစဉ်ထုတ်ဝေဖြန့်ချိလျက်ရှိသည့် စာပေရေချမ်းစင်စာစဉ်များကို စိတ်ဝင်တစား စောင့်မျှော်ဖတ်ရှုလျက်ရှိသည့် စာချစ်သူ ပြည်သူတို့ ကဏ္ဍမျိုးစုံ ဖတ်ရှုနိုင်ရန် အတွက် ကောင်းနိုးရာရာ ကဗျာ၊ ကာတွန်း၊ ဆောင်းပါး စသည့်ကဏ္ဍများဖြင့် စာစဉ်များတွင် ဝေဝေဆာဆာ ဖော်ပြထားသည်။  နိုင်ငံရေး၊ စီးပွားရေး၊ လူမှုရေး၊ ပညာရေး၊ ကျန်းမာရေး၊ အားကစား၊ သိပ္ပံနှင့်နည်းပညာ၊ စိုက်ပျိုးမွေးမြူရေး၊ ယဉ်ကျေးမှုနှင့် အနုပညာ၊ အတ္ထုပ္ပတ္တိ၊ ပြည်သူ့နီတိ၊ ကလေးစာပေဟူ၍ အကြောင်းရပ် ၁၂ မျိုးပါဝင်သဖြင့် ကြိုက်နှစ်သက်ရာ စာစဉ်များကို တစ်နေရာတည်း၊ တစ်ချိန်တည်းတွင် အဆင်ပြေစွာ ဖတ်ရှုနိုင်ပြီဖြစ်ပါသည်။

online တွင် ဖတ်ရှုလိုသူများအတွက် www.moi.gov.mm/ppd  website တွင် ဝင်ရောက် ဖတ်ရှုနိုင်ပြီ ဖြစ်ပါသည်။

ထွက်ရှိပြီးသော စာပေရေချမ်းစင်စာစဉ်များကို စောင့်မျှော်ဖတ်ရှုကြသည့် မိဘပြည်သူများထံ အရောက်ပို့ဆောင်ပေးပြီး ဖြစ်ပါသည်။ စာပေရေချမ်းစင်စာစဉ် များကို စိတ်ဝင်တစား ဖတ်ရှု အားပေးကြသည့် မိဘပြည်သူများအား စာပေရေချမ်းစင်စာစဉ် စီစဉ်သူ စာပေဗိမာန် အယ်ဒီတာ အဖွဲ့က ကျေးဇူးအထူး တင်ပါသည်။
                        </p>
                        <a href="{{ url('book/shwethway-info/shwethway-book-detail') }}" type="button" class="detail-read mt-3">Download PDF </a>
                    </div>
                    <hr class="mt-4">


                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="suggest-book-title text-white d-inline-block p-2">
                            <h4 class="image-title">ဆက်စပ် စာအုပ်များ </h4>
                        </div>
                        <hr class="mt-0">
                    </div>
                </div>
                <div class="row">
                    <div class="col col-md-4">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/yaychansin-book.jpg') }}" alt="First slide">
                        <p class="pyithu-book-author">အတွဲ (၃)၊ အမှတ် (၁၁)၊ အားကစားဆိုင်ရာစာစဉ်</p>
                    </div>
                    <div class="col col-md-4">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/yaychansin-book.jpg') }}" alt="First slide">
                        <p class="pyithu-book-author">အတွဲ (၃)၊ အမှတ် (၁၁)၊ အားကစားဆိုင်ရာစာစဉ်</p>
                    </div>
                    <div class="col col-md-4">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/yaychansin-book.jpg') }}" alt="First slide">
                        <p class="pyithu-book-author">အတွဲ (၃)၊ အမှတ် (၁၁)၊ အားကစားဆိုင်ရာစာစဉ်</p>
                    </div>
                </div>
                
                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-pyithu")
            </div>
        </div>



    </div>

@endsection

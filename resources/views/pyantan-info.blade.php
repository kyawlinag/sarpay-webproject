@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> ပြန်တမ်းများ </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span> စာပေဗိမာန်ထုတ် စာအုပ်များ </span> 
                &gt; <span class="active"> ပြန်တမ်းများ </span>
            </div>
        </div>
        <hr>

        <div class="row mt-2">
            <div class="col-md-8">

                <div class="row mt-4">
                    <div class="col col-md-4">
                        <img src="{{ asset('images/pyantan.jpg') }}" class="img-fluid img-thumbnail" alt="">
                    </div>
                    <div class="col col-md-8">
                        <h4 class="photo-news-title">၂၀၂၅ ခုနှစ်၊ ဩဂုတ်လ ၂၉ ရက်ထုတ် အတွဲ (၇၈)၊ အမှတ် (၃၅) ပြန်တမ်းစာစောင်ကို စာပေဗိမာန် စာအုပ်အရောင်းဆိုင်များမှ တစ်ဆင့် စတင်ဖြန့်ချိ</h4>
                        <p class="article-text mt-3">
                            လူမှုဝန်ထမ်း၊ ကယ်ဆယ်ရေးနှင့် ပြန်လည်နေရာချထားရေး ဝန်ကြီးဌာန (ဝန်ကြီးရုံး) အမိန့်ကြော်ငြာစာ၊ ဟိုတယ်နှင့် ခရီးသွားလာရေးဝန်ကြီးဌာန (ဝန်ကြီးရုံး) အမိန့်ကြော်ငြာစာ၊ ပြည်ထောင်စုရာထူးဝန်အဖွဲ့ အမိန့်ကြော်ငြာစာတို့ ပါဝင်ပါ သည်။
                        </p>
                        <a href="{{ url('/book/pyantan-info/pyantan-detail') }}" type="button" class="detail-read float-end mt-3">အသေးစိတ်ကြည့်ရှူရန် <i class="bi bi-chevron-double-right"></i></a>
                    </div>
                    <hr class="mt-4">
                </div> 

                
                
                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-home")
            </div>
        </div>



    </div>

@endsection

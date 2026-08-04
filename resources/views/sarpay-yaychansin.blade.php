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
                    <div class="col col-md-4">
                        <img src="{{ asset('images/sarpay-yaychansin.jpg') }}" class="img-fluid img-thumbnail" alt="">
                    </div>
                    <div class="col col-md-8">
                        <h4 class="photo-news-title">၂၀၁၈ ခုနှစ် နိုဝင်ဘာလအတွက် စာပေရေချမ်းစင်စာစဉ် ထွက်ရှိ</h4>
                        <p class="article-text mt-3">
                            ၂၀၁၈ ခုနှစ်၊ နိုဝင်ဘာလအတွက် စာပေရေချမ်းစင်စာစဉ် (အတွဲ- ၆၊ အမှတ်- ၁၁) ကို ထုတ်ဝေဖြန့်ချိပြီး ဖြစ်သည်။ လစဉ်ထုတ်ဝေဖြန့်ချိလျက်ရှိသည့် စာပေရေချမ်းစင်စာစဉ်များကို စိတ်ဝင်တစား စောင့်မျှော်ဖတ်ရှုလျက်ရှိသည့် စာချစ်သူ ပြည်သူတို့ ကဏ္ဍမျိုးစုံ ဖတ်ရှုနိုင်ရန် အတွက် ကောင်းနိုးရာရာ
                        </p>
                        <a href="{{ url('/book/sarpay-yaychansin/sarpyayachasin-detail') }}" type="button" class="detail-read float-end mt-3">အသေးစိတ်ကြည့်ရှူရန် <i class="bi bi-chevron-double-right"></i></a>
                    </div>
                    <hr class="mt-4">
                </div> 

                <div class="row mt-4">
                    <div class="col col-md-4">
                        <img src="{{ asset('images/yaychansin-book.jpg') }}" class="img-fluid img-thumbnail" alt="">
                    </div>
                    <div class="col col-md-8">
                        <h4 class="photo-news-title">၂၀၁၈ ခုနှစ် အောက်တိုဘာလအတွက် စာပေရေချမ်းစင်စာစဉ် ထွက်ရှိ</h4>
                        <p class="article-text mt-3">
                            ၂၀၁၈ ခုနှစ်၊ အောက်တိုဘာလအတွက် စာပေရေချမ်းစင်စာစဉ် (အတွဲ- ၆၊ အမှတ်- ၁၀) ကို ထုတ်ဝေဖြန့်ချိပြီး ဖြစ်သည်။ လစဉ်ထုတ်ဝေဖြန့်ချိလျက်ရှိသည့် စာပေရေချမ်းစင်စာစဉ်များကို စိတ်ဝင်တစား စောင့်မျှော်ဖတ်ရှုလျက်ရှိသည့် စာချစ်သူ ပြည်သူတို့ ကဏ္ဍမျိုးစုံ ဖတ်ရှုနိုင်ရန်အတွက် ကောင်းနိုးရာရာ
                        </p>
                        <a href="{{ url('/book/sarpay-yaychansin/sarpyayachasin-detail') }}" type="button" class="detail-read float-end mt-3">အသေးစိတ်ကြည့်ရှူရန် <i class="bi bi-chevron-double-right"></i></a>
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

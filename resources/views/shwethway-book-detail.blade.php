@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> ရွှေသွေးဂျာနယ် </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span> စာပေဗိမာန်ထုတ် စာအုပ်များ </span> 
                &gt; <span class="active"> ရွှေသွေးဂျာနယ် </span>
            </div>
        </div>
        <hr>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="row mt-4">
                    <div class="col-12 col-md-5">
                        <img src="{{ asset('images/shwethway-book.jpg') }}" class="img-fluid img-thumbnail w-100" alt="">
                    </div>
                    <div class="col-12 col-md-7">
                        <h4 class="book-info-title">၂၀-၉-၂၀၂၅ ရက်ထုတ် ရွှေသွေးဂျာနယ် အတွဲ (၅၇)၊ အမှတ် (၃၈) e-book ထွက်ရှိ</h4>
                        
                        <p class="pyithu-book-price">
                            တန်ဖိုး - ၃၅၀၀ကျပ်
                        </p>

                        <p class="article-text text-justify">
                            ပြန်ကြားရေးဝန်ကြီးဌာန၊ ပုံနှိပ်ရေးနှင့် ထုတ်ဝေရေးဦးစီးဌာန၊ စာပေဗိမာန်ရုံးသည် အသက် (၁၂) နှစ်နှင့် အောက်ကလေးငယ်များ ဖတ်ရှုနိုင်ရန် ရည်ရွယ်၍ ရွှေသွေးဂျာနယ်ကို အပတ်စဉ် စနေနေ့တိုင်း ထုတ်ဝေလျက်ရှိရာ ၂၀၂၆ ခုနှစ်၊ မေလ ၂၃ ရက် (စနေနေ့)တွင် ထွက်ရှိမည့် ရွှေသွေးဂျာနယ် အတွဲ (၅၈)၊ အမှတ် (၂၁) ၌ အခြားသူများက ဝိုင်းဝန်းကဲ့ရဲ့ကြသော်လည်း မိမိလုပ်ကိုင်ရမည့်အလုပ်ကို ဇွဲ၊ လုံ့လ၊ ဝီရိယ ထားကာ အဆက်မပြတ် လုပ်ကိုင်ခဲ့သော ယုန်လေးဖြူဖွေးအကြောင်းကို သရုပ်ဖော်ထားသည့် “ယုန်ကလေး ဖြူဖွေး” မျက်နှာဖုံးကာတွန်း၊ တောအရပ်တွင် နေထိုင်သည့် မိသားစုများ၏ နေထိုင် စားသောက်ပုံအကြောင်းကို ဗဟုသုတရဖွယ် သရုပ်ဖော်ထားသည့် “လယ်ဟင်းလျာ” နှစ်မျက်နှာ ကာတွန်း၊ ချင့်ချိန်စဉ်းစားတတ်ပြီး လိမ္မာပါးနပ်မှုရှိသောကြောင့် ကျား၏ အစာအဖြစ်မှ လွတ်မြောက် ခဲ့ရသော တောခွေးအကြောင်းကို သရုပ်ဖော်ထားသည့် “ပါးနပ်သော တောခွေး”  နှစ်မျက်နှာကာတွန်း၊ အန္တရာယ်ကျရောက်ပါက မိမိကိုယ်မိမိ ကာကွယ်နိုင်ရန် သဘာဝက ပေးထားသော အရာကို အခြားသတ္တဝါ များအပေါ် အနိုင်ကျင့်ရာတွင် အသုံးပြုခဲ့သောကြောင့် ဒုက္ခရောက်ခဲ့ရသည့် ရှဉ့်နက်များအကြောင်းကို သရုပ်ဖော်ထားသော “သူ့အလှည့် ကိုယ့်အလှည့်” နှစ်မျက်နှာကာတွန်း၊ သူငယ်ချင်းကောင်းနှင့်တွေ့၍ မကောင်းမှုပြုခြင်းမှ ရှောင်ရှားနိုင်ခဲ့သည့် ရန်ပိုင်စိုးအကြောင်းကို သရုပ်ဖော်ထားသည့် “ရန်ပိုင်စိုး” တစ်မျက်နှာကာတွန်း၊ စကားကို လိမ်မပြောရန် ပြောဆိုဆုံးမသည်ကို အခွင့်ကောင်းယူကာ မိမိလုပ်ထား သည့် အပြစ်မှ လွတ်အောင် ပြောတတ်သည့် ဖြတ်ထိုးဉာဏ်ကောင်းသော ပိုင်ပိုင်လေးအကြောင်းကို သရုပ်ဖော်ထားသည့် “မှန်တာကို ပြောမယ်” မျက်နှာဝက်ကာတွန်းတို့ ပါဝင်ပါသည်။
                        </p>

                        <a href="{{ url('book/shwethway-info/shwethway-book-detail') }}" type="button" class="detail-read mt-3">Download PDF </a>
                        
                    </div>
                    <hr class="mt-4">


                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="main-title-container">
                            <div class="main-title-bg"> ဆက်စပ် စာအုပ်များ </div>
                        </div>
                        <hr class="mt-0">
                    </div>
                </div>
                <div class="row">
                    <div class="col col-md-4">
                        <a href="#" class="pyithu-book-author">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/shwethway-book.jpg') }}" alt="First slide">
                        <p >အတွဲ (၄၈)၊ အမှတ် (၃၀)၊ ၂၃-၇-၂၀၁၆ ရက်ထုတ်စာစောင်</p>
                        </a>
                    </div>
                    <div class="col col-md-4">
                        <a href="#" class="pyithu-book-author">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/shwethway-book.jpg') }}" alt="First slide">
                        <p >အတွဲ (၄၈)၊ အမှတ် (၃၀)၊ ၂၃-၇-၂၀၁၆ ရက်ထုတ်စာစောင်</p>
                        </a>
                    </div>
                    <div class="col col-md-4">
                        <a href="#" class="pyithu-book-author">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/shwethway-book.jpg') }}" alt="First slide">
                        <p>အတွဲ (၄၈)၊ အမှတ် (၃၀)၊ ၂၃-၇-၂၀၁၆ ရက်ထုတ်စာစောင်</p>
                        </a>
                    </div>
                </div>
                
                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-shwethway")
            </div>
        </div>



    </div>

@endsection

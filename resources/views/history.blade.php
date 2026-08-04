@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> သမိုင်းအကျဉ်း </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span> စာပေဗိမာန်ထုတ် စာအုပ်များ </span> 
                &gt; <span class="active"> သမိုင်းအကျဉ်း </span>
            </div>
        </div>
        <hr>

        <div class="row mt-2">
            <div class="col-md-8">
                <div class="row">
                    <div class="col col-md-6">
                        <ul class="history-ul">
                            <a href="{{ url('/book/history-one') }}" class=""><li>၁။ နိဒါန်း</li></a>
                            <a href="{{ url('/book/history-two') }}" class=""><li>၂။ မြန်မာနိုင်ငံဘာသာပြန်စာပေအသင်းဖွဲ့စည်းခြင်း</li></a>
                            <a href="{{ url('/book/history-three') }}" class=""><li>၃။ ရည်ရွယ်ချက်များ(တာဝန်များ) ပြောင်းလဲသတ်မှတ်ခြင်း</li></a>
                            <a href="{{ url('/book/history-four') }}" class=""><li>၄။ အုပ်ချုပ်ရေးကောင်စီတိုးချဲ့ဖွဲ့စည်းခြင်း </li></a>
                            <a href="{{ url('/book/history-five') }}" class=""><li>၅။ စာပေဗိမာန်ဖွဲ့စည်းပုံ</li></a>
                            <a href="{{ url('/book/history-six') }}" class=""><li>၆။ အမြဲတမ်းအုပ်ချုပ်အတွင်းရေးမှူးခန့်ထားခြင်း</li></a>
                        </ul>
                      
                    </div>
                    <div class="col col-md-6">
                        <ul class="history-ul">
                            <a href="{{ url('/book/history-seven') }}" class=""><li>၇။ အလုပ်အမှုဆောင်အဖွဲ့များ ဖွဲ့စည်းခြင်း</li></a>
                            <a href="{{ url('/book/history-eight') }}" class=""><li>၈။ စာအုပ်များပုံနှိပ်ခြင်းနှင့် ပုံနှိပ်စက်များဝယ်ယူခြင်း</li></a>
                            <a href="{{ url('/book/history-nine') }}" class=""><li>၉။ ကျောင်းသုံးစာအုပ်များ ရိုက်နှိပ်ခြင်း</li></a>
                            <a href="{{ url('/book/history-ten') }}" class=""><li>၁၀။ ဖြန့်ချိခြင်း</li></a>
                            <a href="{{ url('/book/history-eleven') }}" class=""><li>၁၁။ အစိုးရ၏ ထောက်ပံ့မှုများ</li></a>
                            <a href="{{ url('/book/history-end') }}" class=""><li>၁၂။ တော်လှန်ရေးကောင်စီခေတ်နောက်ပိုင်းအခြေအနေ</li></a>
                        </ul>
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

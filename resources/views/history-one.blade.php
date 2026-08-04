@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        
        <div class="row">
            <div class="col-6 col-md-6">
                <a href="{{ url('/book/history') }}" type="button" class="detail-read mt-3"><i class="bi bi-arrow-left-short"></i> သမိုင်းအကျဉ်း </a>
            </div>
            <div class="col-6 col-md-6 text-right">
                <a href="{{ url('/book/history-two') }}" type="button" class="detail-read mt-3"> ဆက်လက်ဖတ်ရှူရန် <i class="bi bi-arrow-right-short"></i></a>
            </div>
        </div>
        <div class="row mt-3 mb-5">
            <div class="col-12 col-sm-12 col-md-12 logo">
                <h4> ၁။ နိဒါန်း </h4>
            </div>
            <div class="col-12 col-sm-12 col-md-12 logo">
                <p class="article-text mt-3">
                    ၁။ ၁၉၄၇ ခုနှစ်၊ ဇွန်လ ၇ ရက်တွင် ရန်ကုန်မြို့၊ ပြည်လမ်း၊ အမှတ် ၃၆၁ ရှိ ဆိုရန်တိုဗီလာ (Sorrentovilla) အဆောက်အဦ၌ လွပ်လပ်ရေးရပြီးနောက် မြန်မာနိုင်ငံပြန်လည်ထူထောင်ရေးအတွက် ဗိုလ်ချူပ်အောင်ဆန်းခေါင်းဆောင်၍ <strong>“ပြည်ထောင်စုမြန်မာနိုင်ငံတော် စီးပွားရေးအတွက် နှစ်နှစ်စီမံကိန်း (ဆိုရန်တိုဗီလာစီမံကိန်း) ရေးဆွဲရေး” </strong> ကွန်ဖရင့်တစ်ခု ကျင်းပခဲ့ပါသည်။
                </p>
                <p class="article-text mt-3">
                    ၂။ ထိုကွန်ဖရင့်တွင် ဗိုလ်ချုပ်အောင်ဆန်းက “စာအုပ်များ ထုတ်ဝေရေးကိစ္စတွင် ကျယ်ပြန့်သော လူထုလက်သို့ ပေါက်ရောက်နိုင်သော ဘာသာပြန်စာပေများ ထုတ်ဝေရေးကို အာရုံပြုသင့်ကြသည်။ ဘာသာပြန်ဌာနကြီးတစ်ခုကို ကျွန်ုပ်တို့ ဖွင့်လှစ်သင့်ကြသည်” ဟူ၍ လမ်းညွှန် မှာကြားခဲ့ပါသည်။
                </p>
            </div>
        </div>

    </div>

@endsection

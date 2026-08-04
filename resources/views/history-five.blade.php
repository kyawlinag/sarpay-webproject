@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        
        <div class="row">
            <div class="col-6 col-md-6">
                <a href="{{ url('/book/history-four') }}" type="button" class="detail-read mt-3"><i class="bi bi-arrow-left-short"></i> ၄။ အုပ်ချုပ်ရေးကောင်စီတိုးချဲ့ဖွဲ့စည်းခြင်း  </a>
            </div>
            <div class="col-6 col-md-6 text-right">
                <a href="{{ url('/book/history-six') }}" type="button" class="detail-read mt-3"> ဆက်လက်ဖတ်ရှူရန် <i class="bi bi-arrow-right-short"></i></a>
            </div>
        </div>
        <div class="row mt-3 mb-5">
            <div class="col-12 col-sm-12 col-md-12 logo">
                <h4> ၅ ။ စာပေဗိမာန် ဖွဲ့စည်းပုံ  </h4>
            </div>
            <div class="col-12 col-sm-12 col-md-12 logo">
                <p class="article-text mt-3">

                    ၉။ အုပ်ချုပ်မှုကောင်စီ၏ ဆုံးဖြတ်ချက်များ၊ ညွှန်ကြားချက်များကို စာတည်းစာပြုဌာနခွဲ၊ မဂ္ဂဇင်းဌာနခွဲ၊ အုပ်ချုပ်မှုဌာနခွဲနှင့် ပြန်ကြားရေးနှင့် ဖြန့်ချိရေးဌာနခွဲတို့က အကောင်အထည်ဖော် ဆောင်ရွက်ရပါသည်။ ၎င်းဌာနခွဲတို့၏ ဖွဲ့စည်းပုံမှာ အောက်ပါအတိုင်းဖြစ်ပါသည် -
                        
                        <ul style="list-style:none;font-family:pyidaungsu;color: #555;font-size: 0.9em;">
                            <li>
                                <strong> (က) စာတည်း စာပြုဌာနခွဲ။ အောက်ပါအတိုင်း ဝန်ထမ်း (၅၅) ဦးရှိပါသည်။ </strong>
                                <table class="table table-border" >
                                    <tbody>
                                        <tr>
                                            <td> ( ၁ )</td>
                                            <td> စာတည်းမှူး </td>
                                            <td> ၁ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၂ )</td>
                                            <td> တာဝန်ခံစာတည်း </td>
                                            <td> ၃ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၃ )</td>
                                            <td> စာတည်း </td>
                                            <td> ၆ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၄ )</td>
                                            <td> လက်ထောက်စာတည်း </td>
                                            <td> ၁၄ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၅ )</td>
                                            <td> စာပြု </td>
                                            <td> ၁၆ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၆ )</td>
                                            <td> ပန်းချီ-ပုံဆွဲ </td>
                                            <td> ၈ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၇ )</td>
                                            <td> စာရေးစာချီ </td>
                                            <td> ၅ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၈ )</td>
                                            <td> ရုံးလုလင် </td>
                                            <td> ၂ ဦး </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </li>
                            <li>
                                <strong> (ခ) မဂ္ဂဇင်းဌာနခွဲ။ အောက်ပါအတိုင်း ဝန်ထမ်း (၁၄) ဦးရှိပါသည် - </strong>
                                <table class="table table-border" >
                                    <tbody>
                                        <tr>
                                            <td> ( ၁ )</td>
                                            <td> တာဝန်ခံစာတည်း  </td>
                                            <td> ၁ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၂ )</td>
                                            <td> တွဲဖက်တာဝန်ခံစာတည်း </td>
                                            <td> ၁ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၃ )</td>
                                            <td> လက်ထောက်စာတည်း </td>
                                            <td> ၈ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၄ )</td>
                                            <td> စာရေးစာချီ </td>
                                            <td> ၂ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၅ )</td>
                                            <td> ရုံးလုလင် </td>
                                            <td> ၂ ဦး </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </li>
                            <li>
                                <strong> (ဂ) အုပ်ချုပ်မှုဌာနခွဲ။ အောက်ပါအတိုင်း ဝန်ထမ်း (၅၃) ဦးရှိပါသည် - </strong>
                                <table class="table table-border" >
                                    <tbody>
                                        <tr>
                                            <td> ( ၁ )</td>
                                            <td> တာဝန်ခံဌာနမှူး  </td>
                                            <td> ၁ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၂ )</td>
                                            <td> စာရင်းအင်းဘက်ဆိုင်ရာအမှူထမ်း </td>
                                            <td> ၅ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၃ )</td>
                                            <td> ပုံနှိပ်ဘက်ဆိုင်ရာအမှူထမ်း </td>
                                            <td> ၂၄ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၄ )</td>
                                            <td> စာအုပ်ချုပ်ဘက်ဆိုင်ရာ အမှူထမ်း </td>
                                            <td> ၁၃ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၅ )</td>
                                            <td> ရုံးလုလင် </td>
                                            <td> ၃ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၆ )</td>
                                            <td> မော်တော်ကားမောင်းသူ </td>
                                            <td> ၂ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၇ )</td>
                                            <td> နေ့ညအစောင့် </td>
                                            <td> ၃ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၈ )</td>
                                            <td> တံမြက်လှဲ </td>
                                            <td> ၂ ဦး </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </li>
                            <li>
                                <strong> (ဃ) ပြန်ကြားရေးနှင့် ဖြန့်ချိရေးဌာနခွဲ။ အောက်ပါအတိုင်း ဝန်ထမ်း (၈) ဦး ရှိပါသည် - </strong>
                                <table class="table table-border" >
                                    <tbody>
                                        <tr>
                                            <td> ( ၁ )</td>
                                            <td> ဖြန့်ချိရေးမှူး </td>
                                            <td> ၁ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၂ )</td>
                                            <td> စာရေးစာချီ </td>
                                            <td> ၄ ဦး </td>
                                        </tr>
                                        <tr>
                                            <td> ( ၃ )</td>
                                            <td> ရုံးလုလင် </td>
                                            <td> ၃ ဦး </td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </li>

                        </ul>
               </p>
                
            </div>
        </div>

    </div>

@endsection

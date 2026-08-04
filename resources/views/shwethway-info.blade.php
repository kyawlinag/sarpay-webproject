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
                    <div class="col col-md-4">
                        <img src="{{ asset('images/shwethway-book.jpg') }}" class="img-fluid img-thumbnail" alt="">
                    </div>
                    <div class="col col-md-8">
                        <h4 class="photo-news-title">၂၀-၉-၂၀၂၅ ရက်ထုတ် ရွှေသွေးဂျာနယ် အတွဲ (၅၇)၊ အမှတ် (၃၈) e-book ထွက်ရှိ</h4>
                        <p class="article-text mt-3">
                            တန်ဖိုး - ၄၀၀ ကျပ်
                        </p>
                        <a href="{{ url('book/shwethway-info/shwethway-book-detail') }}" type="button" class="detail-read float-end mt-3">အသေးစိတ်ကြည့်ရှူရန် <i class="bi bi-chevron-double-right"></i></a>
                    </div>
                    <hr class="mt-4">
                </div> 
                
                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-shwethway")
            </div>
        </div>



    </div>

@endsection

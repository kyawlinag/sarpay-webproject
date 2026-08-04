@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> အသစ်ထွက်ရှိသော စာအုပ်များ </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> 
                &gt; <span class="active"> အသစ်ထွက်ရှိသော စာအုပ်များ  </span>
            </div>
        </div>
        <hr>

        <div class="row mt-2">
            <div class="col-md-8">
                <a href="{{ url('/book/new_book') }}" class="btn btn-outline-secondary btn-sm mb-3">⬅ နောက်သို့ ပြန်သွားမည်</a>
        
                <div class="row mt-4">
                    <div class="col-12 col-md-4">
                        @if($NewBook->image)
                                <img src="{{ asset('storage/' . $NewBook->image) }}" alt="Meeting Image" class="img-fluid rounded w-100" style="height: 200px; object-fit: cover;">
                        @else
                                <span class="text-muted">ပုံမရှိပါ</span>
                        @endif
                    </div>
                    <div class="col-12 col-md-8">
                        <h4 class="pyithu-book-title fw-bold"> စာအုပ်အမည် : {{ $NewBook->name }}</h4>
                        <p class="pyithu-book-price">
                            စာရေးသူ  - {{ $NewBook->author }} ကျပ်
                        </p>
                        <p class="pyithu-book-price">
                            တန်ဖိုး - {{ $NewBook->price }} ကျပ်
                        </p>

                        <p class="article-text text-justify">
                            <strong>အညွှန်း  : </strong>{{ $NewBook->reference }}
                        </p>
                        
                    </div>
                    <hr class="mt-4">


                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="suggest-book-title text-white d-inline-block p-2">
                            <h4 class="image-title text-dark">ဆက်စပ် စာအုပ်များ </h4>
                        </div>
                        <hr class="mt-0">
                    </div>
                </div>
                <div class="row">
                    
                    <div class="col col-md-4">
                        <a href="#" class="pyithu-book-author">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/thuta-book.jpg') }}" alt="First slide">
                        <p >စာပေဗိမာန် စာအုပ်ဆိုင်များတွင် ၂၀၁၆ ခုနှစ် နိုဝင်ဘာလထုတ် သုတပဒေသာစာစောင် ရောင်းချ</p>
                        </a>
                    </div>
                
                    <div class="col col-md-4">
                        <a href="#" class="pyithu-book-author">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/thuta-book.jpg') }}" alt="First slide">
                        <p >စာပေဗိမာန် စာအုပ်ဆိုင်များတွင် ၂၀၁၆ ခုနှစ် နိုဝင်ဘာလထုတ် သုတပဒေသာစာစောင် ရောင်းချ</p>
                        </a>
                    </div>
                    <div class="col col-md-4">
                        <a href="#" class="pyithu-book-author">
                        <img class="d-block w-100 img-fluid img-thumbnail" src="{{ asset('images/thuta-book.jpg') }}" alt="First slide">
                        <p >စာပေဗိမာန် စာအုပ်ဆိုင်များတွင် ၂၀၁၆ ခုနှစ် နိုဝင်ဘာလထုတ် သုတပဒေသာစာစောင် ရောင်းချ</p>
                        </a>
                    </div>
                </div>
                
                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-thuta")
            </div>
        </div>



    </div>

@endsection

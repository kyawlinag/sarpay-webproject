@extends('layouts.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-between align-items-center news-header">
            <div class="main-title"> ပြည်သူ့လက်စွဲစာစဉ် </div>
            <div class="breadcrumb-custom">
                <a href="#">ပင်မစာမျက်နှာ</a> &gt; <span> စာပေဗိမာန်ထုတ် စာအုပ်များ </span> 
                &gt; <span class="active"> ပြည်သူ့လက်စွဲစာစဉ်  </span>
            </div>
        </div>
        <a href="{{ url('book/pyithu-info') }}" class="btn btn-outline-secondary btn-sm mb-3">⬅ နောက်သို့ ပြန်သွားမည်</a>
        <hr>
        
        <div class="row mt-2">
            <div class="col-md-8">
                
                <div class="row mt-4">
                    <div class="col-12 col-md-4">
                        @if($pyithuBook->image)
                                <img src="{{ asset('storage/' . $pyithuBook->image) }}" alt="Meeting Image" class="img-fluid img-thumbnail rounded w-100" style="height: 200px; object-fit: cover;">
                        @else
                                <span class="text-muted">ပုံမရှိပါ</span>
                        @endif
                    </div>
                    <div class="col-12 col-md-8">
                        <h4 class="pyithu-book-title">စာအုပ်အမည် - {{ $pyithuBook->book_name }}</h4>
                        <p class="pyithu-book-author">
                            စာရေးဆရာအမည် - {{ $pyithuBook->author }}
                        </p>
                        <p class="pyithu-book-price">
                            တန်ဖိုး - {{ $pyithuBook->price }} ကျပ်
                        </p>
                        <h6>အညွှန်း - </h6>

                        <p class="article-text text-justify">
                            {{ $pyithuBook->reference }}
                        </p>

                        <!-- PDF ဒေါင်းလုဒ် ခလုတ် -->
                        @if($pyithuBook->pdf)
                            <a href="{{ asset('storage/' . $pyithuBook->pdf) }}" 
                            download="{{ $pyithuBook->title }}.pdf" 
                            class="w-full inline-flex justify-center items-center bg-green-600 hover:bg-green-700 text-dark font-semibold py-3 px-4 rounded-lg shadow transition mt-5">
                                
                                
                                PDF ဒေါင်းလုဒ်ရယူရန်
                            </a>
                        @else
                            <button class="w-full bg-gray-300 text-gray-500 font-semibold py-3 px-4 rounded-lg cursor-not-allowed" disabled>
                                PDF ဖိုင်မရှိပါ
                            </button>
                        @endif
                        
                    </div>
                    <hr class="mt-4">


                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="suggest-book-title text-white d-inline-block p-2">
                            <h4 class="image-title text-dark fw-bold">ဆက်စပ် စာအုပ်များ </h4>
                        </div>
                        <hr class="mt-0 ">
                    </div>
                </div>
                <div class="row">
                    @if($relatedPyithu->count() > 0)
                        @foreach($relatedPyithu as $related)
                        <div class="col col-md-4">
                            <a href="{{ route('pyithu-info.detail', $related->id) }}" class="pyithu-book-author">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="img-fluid img-thumbnail w-full h-100 object-cover">
                            @else
                                <div class="w-full h-40 bg-gray-200 flex items-center justify-center text-gray-400 text-xs">
                                    ပုံမရှိပါ
                                </div>
                            @endif
                            <p >{{ $related->book_name }}</p>
                            </a>
                        </div>
                        @endforeach

                    @else
                        <p class="text-gray-500 text-sm italic">ဆက်စပ်စာအုပ်များ မရှိသေးပါ။</p>
                    @endif
                </div>
                
                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-pyithu")
            </div>
        </div>



    </div>

@endsection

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
        
        <hr>

        <div class="row mt-2">
            <div class="col-md-8">
                @forelse($pyithuBook as $pyithu_book)
                <div class="row mt-4">
                    <div class="col col-md-4">
                        @if($pyithu_book->image)
                                <img src="{{ asset('storage/' . $pyithu_book->image) }}" alt="Meeting Image" class="img-fluid img-thumbnail rounded w-100 h-100" style="height: 200px; object-fit: cover;">
                        @else
                                <span class="text-muted">ပုံမရှိပါ</span>
                        @endif
                    </div>
                    <div class="col col-md-8">
                        <h4 class="photo-news-title">စာအုပ်အမည် -{{ $pyithu_book->book_name }} </h4>
                        <p class="article-text">
                            စာရေးဆရာအမည် - {{ $pyithu_book->author }}
                        </p>
                        <p class="article-text">
                            တန်ဖိုး - {{ $pyithu_book->price }}
                        </p>
                        <p class="article-text">
                            <strong> အညွှန်း </strong> :- {{ Str::limit($pyithu_book->reference,150) }}
                        </p>
                        <a href="{{ route('pyithu-info.detail', $pyithu_book->id) }}" type="button" class="detail-read float-end mt-3">အသေးစိတ်ကြည့်ရှူရန် <i class="bi bi-chevron-double-right"></i></a>
                    </div>
                    
                </div> 
                @empty
                <div class="col-8">
                    <div class="alert alert-warning">လက်ရှိတွင် သတင်းများ မရှိသေးပါ။</div>
                </div>
                @endforelse
                <hr class="mt-4">



                
            </div>

            <!-- for side bar -->
            <div class="col-md-4">
                @include("sides-bar/sidebar-pyithu")
            </div>
        </div>



    </div>

@endsection

@extends('admin-layout.app')
@section('content')
<div class="container mt-5">
        
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between ">
                <h4 class="mb-0">သတင်း ပြင်ဆင်ရန် (Edit Post)</h4>
                <a href="{{ route('admin.news.index') }}" class="btn btn-light btn-sm">နောက်သို့</a>
                    
            </div>
            
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        အောက်ပါအချက်အလက်များကို မှန်ကန်စွာ ပြန်လည်ဖြည့်စွက်ပေးပါ။
                    </div>
                @endif

                <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">ခေါင်းစဉ် (Title)</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $news->title) }}">
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Category ရွေးချယ်ပါ</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- ရွေးချယ်ပါ --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $news->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">အကြောင်းအရာ (Body)</label>
                        <textarea name="body" class="form-control @error('body') is-invalid @enderror" rows="6">{{ old('body', $news->body) }}</textarea>
                        @error('body') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">ပင်မ ဓာတ်ပုံ (Feature Image)</label>
                        
                        @if($news->feature_image)
                            <div class="mb-2">
                                <span class="text-muted d-block" style="font-size: 13px;">လက်ရှိ ပုံ -</span>
                                <img src="{{ asset('storage/' . $news->feature_image) }}" alt="Feature Image" class="img-thumbnail" width="150">
                            </div>
                        @endif

                        <input type="file" name="feature_image" class="form-control @error('feature_image') is-invalid @enderror">
                        <small class="text-muted">ပုံအသစ် မပြောင်းလိုပါက ဒီအတိုင်း ထားခဲ့နိုင်ပါသည်။</small>
                        @error('feature_image') <div class="text-danger mt-1"><small>{{ $message }}</small></div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">ဓာတ်ပုံများစွာ (Image Gallery)</label>

                        @if($news->image_gallery)
                            <div class="mb-2">
                                <span class="text-muted d-block" style="font-size: 13px;">လက်ရှိ Gallery ပုံများ -</span>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($news->image_gallery as $image)
                                        <img src="{{ asset('storage/' . $image) }}" alt="Gallery Image" class="img-thumbnail" width="100" height="100" style="object-fit: cover;">
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <input type="file" name="image_gallery[]" multiple class="form-control @error('image_gallery.*') is-invalid @enderror">
                        <small class="text-muted">ပုံအသစ်များ ထပ်တင်ပါက ယခင်ပုံအဟောင်းများ ပျက်သွားပါမည်။ (မပြောင်းလိုပါက မရွေးချယ်ဘဲ ထားခဲ့ပါ)</small>
                        @error('image_gallery.*') <div class="text-danger mt-1"><small>{{ $message }}</small></div> @enderror
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary px-4">ပြောင်းလဲမှုများကို သိမ်းမည် (Update)</button>
                    
                    <a href="{{ route('admin.news.index') }}" class="btn btn-light btn-sm text-end">နောက်သို့ </a>
                    
                </form>
            </div>
        </div>
    </div>
@endsection
@extends('admin-layout.app')
@section('content')
<div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3 p-4">
            <h4 class="card-title text-danger"> News / Article အသစ်တင်ရန် </h4>
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">နောက်သို့</a>
        </div> 

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>အောင်မြင်ပါသည်!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                မှားယွင်းမှုများ ရှိနေပါသည်။ ကျေးဇူးပြု၍ ပြန်လည်စစ်ဆေးပါ။
            </div>
        @endif 

        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>ခေါင်းစဉ် (Title)</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>Category ရွေးချယ်ပါ</label>
                <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                    <option value="">-- ရွေးချယ်ပါ --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>အကြောင်းအရာ (Body)</label>
                <textarea name="body" class="form-control @error('body') is-invalid @enderror" rows="5">{{ old('body') }}</textarea>
                @error('body') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>ပင်မ ဓာတ်ပုံ (Feature Image)</label>
                <input type="file" name="feature_image" class="form-control @error('feature_image') is-invalid @enderror">
                @error('feature_image') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label>ဓာတ်ပုံများစွာ (Image Gallery)</label>
                <input type="file" name="image_gallery[]" multiple class="form-control @error('image_gallery.*') is-invalid @enderror">
                @error('image_gallery.*') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Publish Post</button>
        </form>
    </div>

@endsection
@extends('admin-layout.app')

@section('content')
<div class="container">
        <div class="row">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">စွယ်စုံကျမ်း အချက်အလက် အသစ်ထည့်ရန်</h4>
            </div>
            <div class="col-md-12">
                <form action="{{ route('admin.swaeson.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">အမည် <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="body" class="form-label fw-bold">ကိုးကား</label>
                    <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="3">{{ old('body') }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label fw-bold">ဓာတ်ပုံတင်ရန်</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="pdf" class="form-label fw-bold">PDF ဖိုင်တင်ရန်</label>
                    <input type="file" class="form-control @error('pdf') is-invalid @enderror" id="pdf" name="pdf" accept="application/pdf">
                    @error('pdf')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="created_date" class="form-label fw-bold">ရက်စွဲ <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('created_date') is-invalid @enderror" id="created_date" name="created_date" value="{{ old('created_date', date('Y-m-d')) }}">
                    @error('created_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">သိမ်းဆည်းမည် </button>
                <a href="{{ route('admin.swaeson.index') }}" class="btn btn-secondary">နောက်သို့</a>
            </form>
            </div>
        </div>
</div>
@endsection
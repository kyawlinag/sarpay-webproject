@extends('admin-layout.app')

@section('content')
<div class="container" >
        <div class="row">
            <div class="col-sm-12">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">သုတပဒေသာ အချက်အလက် အသစ်ထည့်ရန်</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.thuta_padaythar.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">အမည် <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label fw-bold">ဈေးနှုန်း</label>
                                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}">
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="reference" class="form-label fw-bold">ကိုးကား</label>
                                <textarea class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" rows="3">{{ old('reference') }}</textarea>
                                @error('reference')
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

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success flex-grow-1">သိမ်းဆည်းမည်</button>
                                <a href="{{ route('admin.thuta_padaythar.index') }}" class="btn btn-secondary">နောက်သို့</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
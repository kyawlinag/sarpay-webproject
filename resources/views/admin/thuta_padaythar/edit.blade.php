@extends('admin-layout.app')

@section('content')
<div class="container" >
    <div class="row">
        <div class="col-sm-12">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">အချက်အလက် ပြင်ဆင်ရန်</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.thuta_padaythar.update', $thutaPadaythar->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">အမည် <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $thutaPadaythar->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-bold">ဈေးနှုန်း</label>
                            <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $thutaPadaythar->price) }}">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reference" class="form-label fw-bold">ကိုးကား</label>
                            <textarea class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" rows="3">{{ old('reference', $thutaPadaythar->reference) }}</textarea>
                            @error('reference')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold d-block">ဓာတ်ပုံ</label>
                            @if($thutaPadaythar->image)
                                <div class="mb-2">
                                    <img src="{{ asset($thutaPadaythar->image) }}" width="120" class="rounded border">
                                </div>
                            @endif
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            <small class="text-muted">ပုံအသစ်မတင်လိုပါက ချန်ထားနိုင်သည်</small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold d-block">PDF ဖိုင်</label>
                            @if($thutaPadaythar->pdf)
                                <div class="mb-2">
                                    <a href="{{ asset($thutaPadaythar->pdf) }}" target="_blank" class="btn btn-sm btn-outline-danger">လက်ရှိ PDF ဖိုင်အားကြည့်ရန်</a>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('pdf') is-invalid @enderror" id="pdf" name="pdf" accept="application/pdf">
                            <small class="text-muted">ဖိုင်အသစ်မတင်လိုပါက ချန်ထားနိုင်သည်</small>
                            @error('pdf')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="created_date" class="form-label fw-bold">ရက်စွဲ <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('created_date') is-invalid @enderror" id="created_date" name="created_date" value="{{ old('created_date', $thutaPadaythar->created_date) }}">
                            @error('created_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning flex-grow-1">ပြင်ဆင်ချက်သိမ်းမည်</button>
                            <a href="{{ route('admin.thuta_padaythar.index') }}" class="btn btn-secondary">နောက်သို့</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
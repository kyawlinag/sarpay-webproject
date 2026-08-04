@extends('admin-layout.app')

@section('content')

<div class="container my-5">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0">ဂျာနယ်အချက်အလက် ပြင်ဆင်ရန်</h5>
                <a href="{{ route('admin.shwethway-journals.index') }}" class="btn btn-sm btn-dark">နောက်သို့ပြန်သွားရန်</a>
            </div>
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.shwethway-journals.update', $shwethwayJournal->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ဂျာနယ်အမည်</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $shwethwayJournal->name) }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">ဈေးနှုန်း (MMK)</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $shwethwayJournal->price) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">အညွှန်း </label>
                            <textarea name="reference" class="form-control @error('reference') is-invalid @enderror" rows="5">{{ old('reference', $shwethwayJournal->reference) }}</textarea>
                                @error('reference') <small class="text-danger">{{ $message }}</small> @enderror
                            
                            
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">ထုတ်ဝေသည့် ရက်စွဲ</label>
                            <input type="date" name="created_date" class="form-control" value="{{ old('created_date', $shwethwayJournal->created_date) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">မျက်နှာဖုံး ဓာတ်ပုံ (အသစ်တင်ရန်)</label>
                            <input type="file" name="image" class="form-control mb-2" accept="image/*">
                            @if($shwethwayJournal->image)
                                <div class="mt-2">
                                    <p class="text-muted mb-1 small">လက်ရှိဓာတ်ပုံ -</p>
                                    <img src="{{ asset('storage/' . $shwethwayJournal->image) }}" class="img-thumbnail" style="width: 100px;">
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">ဂျာနယ်ဖတ်ရန် PDF (အသစ်တင်ရန်)</label>
                            <input type="file" name="pdf" class="form-control mb-2" accept="application/pdf">
                            @if($shwethwayJournal->pdf)
                                <div class="mt-2">
                                    <span class="badge bg-danger">PDF File Uploaded</span>
                                    <a href="{{ asset('storage/' . $shwethwayJournal->pdf) }}" class="small d-block mt-1" target="_blank">လက်ရှိ PDF ကို ကြည့်ရှုရန်</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-warning px-4">ပြင်ဆင်မှုများကို သိမ်းဆည်းမည်</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection 
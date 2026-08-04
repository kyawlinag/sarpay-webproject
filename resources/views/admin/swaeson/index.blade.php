@extends('admin-layout.app')
@section('content')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <h4 class="m-0 text-dark fw-bold">
                            <i class="fas fa-newspaper me-2"></i> စွယ်စုံ (Swaeson) Posts
                        </h4>
                        <a href="{{ route('admin.swaeson.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-1"></i> ပို့စ်အသစ်တင်ရန်
                        </a>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-danger text-secondary">
                                    <tr>
                                        <th class="ps-4" style="width: 80px;">#</th>
                                        <th style="width: 120px;">ဓါတ်ပုံ</th>
                                        <th>ခေါင်းစဉ် (Title)</th>
                                        <th>အကြောင်းအရာ (Body)</th>
                                        <th>PDF File</th>
                                        <th>ဖန်တီးသည့်ရက်</th>
                                        <th class="text-end pe-4" style="width: 200px;">လုပ်ဆောင်ချက်</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($swaesons as $index => $swaeson)
                                        <tr>
                                            <td class="ps-4 fw-bold text-secondary">
                                                {{ $swaesons->firstItem() + $index }}
                                            </td>

                                            <td>
                                                @if($swaeson->image)
                                                    <img src="{{ asset('storage/' . $swaeson->image) }}" 
                                                         alt="Post Image" 
                                                         class="img-thumbnail rounded" 
                                                         style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-2 rounded">No Image</span>
                                                @endif
                                            </td>

                                            <td>
                                                <span class="fw-semibold text-dark">{{ Str::limit($swaeson->title, 40) }}</span>
                                            </td>

                                            <td class="text-muted">
                                                {{ Str::limit(strip_tags($swaeson->body), 60) }}
                                            </td>

                                            <td>
                                                @if($swaeson->pdf)
                                                    <a href="{{ asset('storage/' . $swaeson->pdf) }}" 
                                                       target="_blank" 
                                                       class="btn btn-outline-danger btn-sm rounded-pill">
                                                        <i class="fas fa-file-pdf me-1"></i> View PDF
                                                    </a>
                                                @else
                                                    <span class="text-muted small">မရှိပါ</span>
                                                @endif
                                            </td>

                                            <td class="text-secondary small">
                                                {{ $swaeson->created_date ? \Carbon\Carbon::parse($swaeson->created_date)->format('d-M-Y') : 'မသတ်မှတ်ထားပါ' }}
                                            </td>

                                            <td class="text-end pe-4">
                                                <div class="btn-group" role="group">
                                                    
                                                    <a href="{{ route('admin.swaeson.edit', $swaeson->id) }}" class="btn btn-light btn-sm text-warning" title="ပြင်ဆင်ရန်">
                                                        <i class="fas fa-edit"> </i>ပြင်ဆင်ရန်
                                                    </a>
                                                    <form action="{{ route('admin.swaeson.destroy', $swaeson->id) }}" method="POST" class="d-inline" onsubmit="return confirm('သေချာပေါက် ဖျက်မှာ လား လုပ်ဆောင်ချက်ကို ပြန်ပြင်လို့မရနိုင်ပါ!')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-light btn-sm text-danger" title="ဖျက်ပစ်ရန်">
                                                            <i class="fas fa-trash"></i> ဖျတ်ရန် 
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="fas fa-folder-open display-4 d-block mb-3 text-secondary"></i>
                                                ဒေတာ မရှိသေးပါ။ ပို့စ်အသစ် စတင်ဖန်တီးပေးပါ။
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($swaesons->hasPages())
                        <div class="card-footer bg-white py-3 d-flex justify-content-center">
                            {{ $swaesons->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
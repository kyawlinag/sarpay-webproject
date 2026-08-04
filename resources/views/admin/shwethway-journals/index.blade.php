@extends('admin-layout.app')

@section('content')
<div class="container my-5">
        <div class="card shadow">
            <div class="card-header bg-light text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark fw-bold">ရွှေသွေးဂျာနယ်များ စာရင်း</h5>
                <a href="{{ route('admin.shwethway-journals.create') }}" class="btn btn-sm btn-success">+ ဂျာနယ်အသစ်ထည့်ရန်</a>
            </div>
            <div class="card-body">

                {{-- Success Flash Message --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-danger">
                            <tr>
                                <th style="width: 80px;">မျက်နှာဖုံး</th>
                                <th>ဂျာနယ်အမည်</th>
                                <th>ဈေးနှုန်း</th>
                                <th>ရက်စွဲ</th>
                                <th>Reference</th>
                                <th>ဖိုင်ဖတ်ရန်</th>
                                <th style="width: 150px;">လုပ်ဆောင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($journals as $journal)
                            <tr>
                                <td>
                                    @if($journal->image)
                                        <img src="{{ asset('storage/' . $journal->image) }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td><strong>{{ Str::limit($journal->name, 50 )}}</strong></td>
                                <td>{{ number_format($journal->price) }} MMK</td>
                                <td>{{ \Carbon\Carbon::parse($journal->created_date)->format('d-M-Y') }}</td>
                                <td>
                                    {{ Str::limit($journal->reference,50) }}
                                    
                                </td>
                                <td>
                                    @if($journal->pdf)
                                        <a href="{{ asset('storage/' . $journal->pdf) }}" target="_blank" class="btn btn-sm btn-outline-danger">PDF ဖတ်မည်</a>
                                    @else
                                        <span class="text-muted">No PDF</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.shwethway-journals.edit', $journal->id) }}" class="btn btn-sm btn-warning">ပြင်ဆင်ရန်</a>
                                        <form action="{{ url('admin.shwethway-journals.destroy', $journal->id) }}" method="POST" onsubmit="return confirm('သေချာပါသလား?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">ဖျက်ရန်</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">ဂျာနယ် စာရင်းမရှိသေးပါ။</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $journals->links() }}
                </div>

            </div>
        </div>
    </div>
@endsection
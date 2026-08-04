@extends('admin-layout.app')
@section('content')

<div class="container">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mt-3">
            <div class="card-hearder">
                <div class="d-flex justify-content-between align-items-center mb-4 p-3">
                    <h2 class="text-primary fw-bold">သုတပဒေသာ စာရင်းများ</h2>
                    <a href="{{ route('admin.thuta_padaythar.create') }}" class="btn btn-success">+ အသစ်ထည့်ရန်</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th>ID</th>
                            <th>ပုံ</th>
                            <th>အမည်</th>
                            <th>ဈေးနှုန်း</th>
                            <th>ကိုးကား</th>
                            <th>PDF</th>
                            <th>ဖန်တီးသည့်ရက်စွဲ</th>
                            <th>လုပ်ဆောင်ချက်</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($thuta as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>
                                    @if($row->image)
                                        <img src="{{ asset($row->image) }}" width="60" class="rounded border">
                                    @else
                                        <span class="text-muted">ပုံမရှိပါ</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ Str::limit($row->name,50) }}</td>
                                <td>{{ $row->price ? number_format($row->price) . ' MMK' : '-' }}</td>
                                <td>{{ Str::limit($row->reference, 30) }}</td>
                                <td>
                                    @if($row->pdf)
                                        <a href="{{ asset($row->pdf) }}" target="_blank" class="btn btn-sm btn-outline-danger">View PDF</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $row->created_date }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.thuta_padaythar.edit', $row->id) }}" class="btn btn-sm btn-warning">ပြင်ဆင်ရန်</a>
                                        <form action="{{ route('admin.thuta_padaythar.destroy', $row->id) }}" method="POST" onsubmit="return confirm('သေချာပါသလား?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">ဖျက်ရန်</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">မှတ်တမ်းများ မရှိသေးပါ။</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">
            {{ $thuta->links() }}
        </div>
    </div>

@endsection
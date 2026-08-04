@extends('admin-layout.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3 p-4">
            <h4 class="card-title text-danger">Category အသစ်ထည့်မည်</h4>
            <a href="{{ url('admin/category') }}" class="btn btn-secondary">နောက်သို့</a>
        </div> 

        <div class="container">

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert" >
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>အောင်မြင်ပါသည်!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ url('admin/category') }}" method="POST">
            @csrf <div class="mb-3">
                <label>Category အမည်:</label>
                <input type="text" name="name" class="form-control" placeholder="အမည်ရိုက်ထည့်ပါ" value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label>အကြောင်းအရာ:</label>
                <textarea class="form-control" style="height:150px" name="description" placeholder="အကြောင်းအရာရိုက်ထည့်ပါ">
                    {{ old('description') }}
                </textarea>
            </div>

            <button type="submit" class="btn btn-success">သိမ်းဆည်းမည်</button>
            <a href="{{ url('/admin/category') }}" class="btn btn-secondary">နောက်သို့</a>
        </form>
    </div>
@endsection
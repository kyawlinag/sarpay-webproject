@extends('admin-layout.app')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3 p-4">
            <h4 class="card-title text-danger">Edit Category</h4>
            <a href="{{ url('admin/category') }}" class="btn btn-secondary">Back</a>
        </div> 

        <div class="container">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('admin/category/'.$category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Category အမည်:</label>
                <input type="text" name="name" class="form-control" value="{{ $category->name }}" placeholder="အမည်ရိုက်ထည့်ပါ">
            </div>

            <div class="mb-3">
                <label>အကြောင်းအရာ:</label>
                <textarea class="form-control" style="height:150px" name="description" placeholder="အကြောင်းအရာရိုက်ထည့်ပါ">{{ $category->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-success"> ပြင်ဆင်မည် </button>
            <a href="{{ url('/admin/category') }}" class="btn btn-secondary">နောက်သို့</a>
        </form>
    </div>
@endsection
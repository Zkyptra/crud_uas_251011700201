@extends('admin.template')

@section('title', 'Tambah Buku')
@section('judul', 'Tambah Buku')

@section('content')
    <div class="admin-kartu">
        <div class="card-body p-4">
            <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @include('admin.buku._form', ['data' => null])
            </form>
        </div>
    </div>
@endsection

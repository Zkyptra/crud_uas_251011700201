@extends('admin.template')

@section('title', 'Edit Buku')
@section('judul', 'Edit Buku')

@section('content')
    <div class="admin-kartu">
        <div class="card-body p-4">
            <form action="{{ route('admin.buku.update', $data->id_buku) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('admin.buku._form')
            </form>
        </div>
    </div>
@endsection

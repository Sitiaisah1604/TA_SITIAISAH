@extends('layouts.app')
@section('title', $title ?? 'Form')
@section('content')
<div class="page-top">
  <h1 class="page-title">{{ $item ? 'Edit' : 'Tambah' }} {{ $title }}</h1>
  <div class="breadcrumb">
    <a href="{{ route('portofolio') }}"><i class="fa-solid fa-house"></i></a>
    <span>/</span><span>{{ $title }}</span>
  </div>
</div>
<div style="max-width:560px;">
  <div class="card">
    <div class="card-head"><h3>{{ $item ? 'Edit' : 'Tambah' }} {{ $title }}</h3></div>
    <div class="card-body">
      <form action="{{ $item ? route($route.'.update', $item->id) : route($route.'.store') }}" method="POST">
        @csrf
        @if($item) @method('PUT') @endif
        @foreach(($fields ?? [['nama','Nama','text']]) as $f)
        <div class="form-group">
          <label class="form-label">{{ $f[1] }}</label>
          <input type="{{ $f[2]??'text' }}" name="{{ $f[0] }}"
                 class="form-control"
                 value="{{ old($f[0], $item?->{$f[0]}) }}"
                 required>
        </div>
        @endforeach
        <div style="display:flex;gap:10px;margin-top:8px;">
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
          <a href="javascript:history.back()" class="btn btn-ghost">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@extends('layouts.app')

@section('title')
Hapus Category | Catshop Admin
@endsection

@section('content')
<h3>Hapus Categories</h3>
<div class="form-login">
  <h4>Ingin Menghapus Data ?</h4>
  <button type="button" class="btn btn-simpan" name="hapus" style="width: 40%; margin: 20px auto;"
    onclick="window.location.href='{{ url('/category/destroy/' . $category->id_categories) }}'">
    Yes
  </button>
  <button type="button" class="btn btn-simpan" name="tidak" style="width: 40%; margin: 20px auto;"
    onclick="window.location.href='{{ url('/category') }}'">
    No
  </button>
</div>
@endsection
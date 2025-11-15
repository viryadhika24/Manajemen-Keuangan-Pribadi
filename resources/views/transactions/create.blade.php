@extends('layouts.app')

@section('title','Tambah Transaksi')

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Tambah Transaksi</h5>

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label class="form-label">Jenis</label>
            <select class="form-select" name="type" required>
              <option value="income">Pemasukan</option>
              <option value="expense">Pengeluaran</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Jumlah (Rp)</label>
            <input type="number" name="amount" class="form-control" step="0.01" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="category" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
          </div>

          <button class="btn btn-primary">Simpan</button>
          <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

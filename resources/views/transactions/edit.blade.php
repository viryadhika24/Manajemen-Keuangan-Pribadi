@extends('layouts.app')

@section('title','Edit Transaksi')

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3">Edit Transaksi</h5>

        <form action="{{ route('transactions.update', $transaction) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label">Jenis</label>
            <select class="form-select" name="type" required>
              <option value="income" {{ $transaction->type == 'income' ? 'selected' : '' }}>Pemasukan</option>
              <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Jumlah (Rp)</label>
            <input type="number" name="amount" class="form-control" step="0.01" value="{{ $transaction->amount }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="category" class="form-control" value="{{ $transaction->category }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ $transaction->date }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="description" class="form-control" rows="3">{{ $transaction->description }}</textarea>
          </div>

          <button class="btn btn-primary">Update</button>
          <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

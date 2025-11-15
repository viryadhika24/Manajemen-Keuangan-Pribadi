@extends('layouts.app')

@section('title','Daftar Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Transaksi</h4>
    <a href="{{ route('transactions.create') }}" class="btn btn-success">+ Tambah</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>Tanggal</th>
          <th>Jenis</th>
          <th>Kategori</th>
          <th class="text-end">Jumlah</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transactions as $t)
        <tr>
          <td>{{ \Carbon\Carbon::parse($t->date)->format('d M Y') }}</td>
          <td>
            <span class="badge bg-{{ $t->type == 'income' ? 'success' : 'danger' }}">
              {{ ucfirst($t->type) }}
            </span>
          </td>
          <td>{{ $t->category }}</td>
          <td class="text-end">Rp {{ number_format($t->amount,0,',','.') }}</td>
          <td>{{ $t->description }}</td>
          <td>
            <a href="{{ route('transactions.edit', $t) }}" class="btn btn-sm btn-outline-primary">Edit</a>

            <form action="{{ route('transactions.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center py-4">Belum ada transaksi</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer">
    {{ $transactions->links() }}
  </div>
</div>
@endsection

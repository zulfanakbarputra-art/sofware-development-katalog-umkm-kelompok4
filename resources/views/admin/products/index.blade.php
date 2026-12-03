@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0">Kelola Produk</h1>
        <a class="btn btn-dark" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Ukuran dan Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            @if ($product->photo)
                                <img src="{{ $product->photoUrl() }}" alt="{{ $product->name }}" width="56" height="56">
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->sizes->count() }} Ukuran</td>
                        <td class="{{ $product->isAvailable() ? '' : 'text-muted' }}">{{ $product->statusLabel() }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-outline-dark btn-sm" href="{{ route('admin.products.edit', $product) }}">Ubah</a>
                            <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
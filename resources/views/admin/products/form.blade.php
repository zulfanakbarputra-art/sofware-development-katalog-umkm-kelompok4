@extends('layouts.admin')

@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
    <h1 class="h4 mb-4">{{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h1>

    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
              <div class="admin-card p-4">
                <div class="mb-3">
                    <label class="form-label" for="name">Nama Produk</label>
                    <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea id="description" class="form-control @error('description') is-invalid @enderror" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-label">Status</div>
                    <div class="form-check form-check-inline">
                        <input id="status-tersedia" class="form-check-input" type="radio" name="status" value="tersedia" @checked(old('status', $product->status) === 'tersedia')>
                        <label class="form-check-label" for="status-tersedia">Tersedia</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input id="status-habis" class="form-check-input" type="radio" name="status" value="habis" @checked(old('status', $product->status) === 'habis')>
                        <label class="form-check-label" for="status-habis">Habis</label>
                    </div>
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="admin-card p-4">
                <label class="form-label" for="photo">Foto Produk</label>
                <div class="photo-box ratio ratio-16x9 mb-2">
                    <div class="d-flex align-items-center justify-content-center text-muted">Belum ada foto</div>
                    <img id="photo-preview" class="object-fit-cover" src="{{ $product->photoUrl() }}" alt="Pratinjau foto" @if (! $product->photoUrl()) hidden @endif>
                </div>
                <input id="photo" class="form-control @error('photo') is-invalid @enderror" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
        </div>

        <h2 class="h5 mt-4 mb-3">Ukuran dan Harga</h2>

        @error('sizes')
            <div class="text-danger mb-2">{{ $message }}</div>
        @enderror

        <div class="admin-card table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Ukuran</th>
                        <th>Jenis</th>
                        <th>Harga (Rp)</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="size-rows">
                    @foreach (old('sizes', $product->sizeRows()) as $i => $row)
                        <tr>
                            <td>
                                <input class="form-control @error("sizes.$i.size") is-invalid @enderror" type="text" name="sizes[{{ $i }}][size]" value="{{ $row['size'] }}" aria-label="Ukuran" required>
                                @error("sizes.$i.size")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </td>
                            <td>
                                <select class="form-select" name="sizes[{{ $i }}][sale_type]" aria-label="Jenis penjualan">
                                    <option value="eceran" @selected($row['sale_type'] === 'eceran')>Eceran</option>
                                    <option value="kiloan" @selected($row['sale_type'] === 'kiloan')>Kiloan</option>
                                </select>
                            </td>
                            <td>
                                <input class="form-control @error("sizes.$i.price") is-invalid @enderror" type="number" name="sizes[{{ $i }}][price]" value="{{ $row['price'] }}" min="0" step="1" inputmode="numeric" aria-label="Harga" required>
                                @error("sizes.$i.price")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </td>
                            <td>
                                <button class="btn btn-outline-dark btn-sm" type="button" data-remove-size>Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button id="add-size" class="btn btn-outline-dark btn-sm mt-3 mb-4" type="button">+ Tambah Ukuran</button>

        <div class="d-flex gap-2">
            <button class="btn btn-dark px-4" type="submit">Simpan</button>
            <a class="btn btn-outline-dark" href="{{ route('admin.products.index') }}">Batal</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const sizeRows = document.getElementById('size-rows');

        // Tambah ukuran
        document.getElementById('add-size').addEventListener('click', () => {
            const row = sizeRows.firstElementChild.cloneNode(true);
            const index = Date.now();

            row.querySelectorAll('input, select').forEach(field => {
                field.name = field.name.replace(/sizes\[\d+\]/, `sizes[${index}]`);
                field.value = field.tagName === 'SELECT' ? field.options[0].value : '';
                field.classList.remove('is-invalid');
            });
            row.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            sizeRows.appendChild(row);
        });

        // Hapus ukuran
        sizeRows.addEventListener('click', event => {
            if (event.target.matches('[data-remove-size]') && sizeRows.children.length > 1) {
                event.target.closest('tr').remove();
            }
        });

        // Pratinjau foto
        document.getElementById('photo').addEventListener('change', event => {
            const file = event.target.files[0];
            const preview = document.getElementById('photo-preview');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.hidden = false;
            }
        });
    </script>
@endpush
@extends('layouts.admin')

@section('title', 'Info Usaha')

@section('content')
    <h1 class="h4 mb-4">Info Usaha</h1>

    <div class="row">
        <div class="col-lg-8">
            <form class="admin-card p-4" method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label" for="whatsapp_number">Nomor WhatsApp</label>
                    <input id="whatsapp_number" class="form-control @error('whatsapp_number') is-invalid @enderror" type="tel" name="whatsapp_number" autocomplete="tel" value="{{ old('whatsapp_number', $setting->formattedNumber()) }}" required>
                    @error('whatsapp_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="address">Alamat</label>
                    <textarea id="address" class="form-control @error('address') is-invalid @enderror" name="address" rows="3" required>{{ old('address', $setting->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="opening_hours">Jam Buka</label>
                    <input id="opening_hours" class="form-control @error('opening_hours') is-invalid @enderror" type="text" name="opening_hours" value="{{ old('opening_hours', $setting->opening_hours) }}" required>
                    @error('opening_hours')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="map_embed_code">Map Lokasi</label>
                    <textarea id="map_embed_code" class="form-control font-monospace @error('map_embed_code') is-invalid @enderror" name="map_embed_code" rows="4" spellcheck="false" required>{{ old('map_embed_code', $setting->mapEmbedCode()) }}</textarea>
                    @error('map_embed_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Di Google Maps: Bagikan > Sematkan peta > Salin HTML, lalu tempel di sini</div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-dark px-4" type="submit">Simpan</button>
                    <a class="btn btn-outline-dark" href="{{ route('admin.settings.edit') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        Tambah Produk Baru
    </div>

    <div class="card-body">

        <form action="{{ route('products.store') }}"
              method="POST">

            @csrf

            {{-- Nama Produk --}}
            <div class="mb-3">

                <label for="name" class="form-label">
                    Nama Produk
                </label>

                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama produk">

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Deskripsi Produk --}}
            <div class="mb-3">

                <label for="description" class="form-label">
                    Deskripsi Produk
                </label>

                <textarea name="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="3"
                          placeholder="Masukkan deskripsi produk">{{ old('description') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Harga Produk --}}
            <div class="mb-3">

                <label for="price" class="form-label">
                    Harga Produk
                </label>

                <input type="number"
                       name="price"
                       class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price') }}"
                       placeholder="Masukkan harga produk">

                @error('price')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Kategori Produk --}}
            <div class="mb-3">

                <label for="category_id" class="form-label">
                    Kategori Produk
                </label>

                <select name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror">

                    <option value="">
                        -- Pilih Kategori --
                    </option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

                @error('category_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Tombol Simpan --}}
            <button type="submit" class="btn btn-primary">
                Simpan Produk
            </button>

            <a href="{{ route('products.index') }}"
               class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>

</div>

@endsection

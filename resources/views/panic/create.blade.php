@extends('layouts.app')

@section('title', 'Panic Button')

@section('content')

    <h1>Panic Button</h1>

    <p>
        Silakan isi laporan keadaan darurat.
    </p>

    @if ($errors->any())
        <div>
            <strong>Terjadi kesalahan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form
        method="POST"
        action="{{ route('panic.store') }}"
        enctype="multipart/form-data"
    >

        @csrf


        {{-- Jenis Kejadian --}}

        <div>
            <label for="incident_type">
                Jenis Kejadian
            </label>

            <select
                name="incident_type"
                id="incident_type"
                required
            >
                <option value="">
                    -- Pilih Jenis Kejadian --
                </option>

                <option value="Kebakaran">
                    Kebakaran
                </option>

                <option value="Kecelakaan">
                    Kecelakaan
                </option>

                <option value="Tindak Kriminal">
                    Tindak Kriminal
                </option>

                <option value="Bencana Alam">
                    Bencana Alam
                </option>

                <option value="Medis">
                    Keadaan Medis
                </option>

                <option value="Lainnya">
                    Lainnya
                </option>
            </select>
        </div>

        <br>


        {{-- Deskripsi --}}

        <div>
            <label for="description">
                Deskripsi Kejadian
            </label>

            <textarea
                name="description"
                id="description"
                rows="5"
                placeholder="Jelaskan kondisi darurat..."
                required
            >{{ old('description') }}</textarea>
        </div>

        <br>


        {{-- Tingkat Darurat --}}

       <div>
    <label for="emergency_level">
        Tingkat Darurat
    </label>

    <select
        name="emergency_level"
        id="emergency_level"
        required
    >
        <option value="">
            -- Pilih Tingkat Darurat --
        </option>

        <option value="rendah">
            Rendah
        </option>

        <option value="sedang">
            Sedang
        </option>

        <option value="tinggi">
            Tinggi
        </option>

        <option value="kritis">
            Kritis
        </option>
    </select>
</div>

        <br>


        {{-- Lokasi --}}

        <div>
            <label for="location">
                Lokasi
            </label>

            <input
                type="text"
                name="location"
                id="location"
                value="{{ old('location') }}"
                placeholder="Contoh: JEMBER"
            >
        </div>

        <br>


        {{-- Latitude --}}

        <div>
            <label for="latitude">
                Latitude
            </label>

            <input
                type="text"
                name="latitude"
                id="latitude"
                value="{{ old('latitude') }}"
                placeholder="-8.1724"
            >
        </div>

        <br>


        {{-- Longitude --}}

        <div>
            <label for="longitude">
                Longitude
            </label>

            <input
                type="text"
                name="longitude"
                id="longitude"
                value="{{ old('longitude') }}"
                placeholder="113.7009"
            >
        </div>

        <br>


        {{-- Foto --}}

        <div>
            <label for="photo">
                Foto Kejadian (Opsional)
            </label>

            <input
                type="file"
                name="photo"
                id="photo"
                accept="image/*"
            >
        </div>

        <br>


        <button type="submit">
            KIRIM LAPORAN DARURAT
        </button>

    </form>

@endsection
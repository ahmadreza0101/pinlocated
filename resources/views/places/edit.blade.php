@extends('layout')

@section('title', 'Edit Tempat Favorit')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Edit Tempat Favorit</h1>
        <p class="text-muted mb-0">Perbarui data tempat dan lokasi pin.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('places.update', $place) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $place->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Tempat</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $place->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea name="address" id="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $place->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="latitude" class="form-label">Latitude</label>
                        <input type="text" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $place->latitude) }}" required>
                        @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="longitude" class="form-label">Longitude</label>
                        <input type="text" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $place->longitude) }}" required>
                        @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $place->notes) }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="visited_at" class="form-label">Tanggal Kunjungan</label>
                        <input type="date" name="visited_at" id="visited_at" class="form-control @error('visited_at') is-invalid @enderror" value="{{ old('visited_at', optional($place->visited_at)->format('Y-m-d')) }}">
                        @error('visited_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Pilih Lokasi di Peta</label>
                        <div id="place-map" class="map-container"></div>
                        <div class="form-text">Klik pada peta atau geser marker untuk mengisi latitude dan longitude.</div>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="{{ route('places.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('leaflet/leaflet.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const latitudeInput = document.getElementById('latitude');
            const longitudeInput = document.getElementById('longitude');
            const initialLat = parseFloat(latitudeInput.value) || -2.5489;
            const initialLng = parseFloat(longitudeInput.value) || 118.0149;

            const map = L.map('place-map').setView([initialLat, initialLng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

            function updateMarker(latlng) {
                marker.setLatLng(latlng);
                latitudeInput.value = latlng.lat.toFixed(7);
                longitudeInput.value = latlng.lng.toFixed(7);
            }

            map.on('click', function (event) {
                updateMarker(event.latlng);
            });

            marker.on('dragend', function () {
                updateMarker(marker.getLatLng());
            });

            latitudeInput.addEventListener('change', syncMarkerFromInputs);
            longitudeInput.addEventListener('change', syncMarkerFromInputs);

            function syncMarkerFromInputs() {
                const lat = parseFloat(latitudeInput.value);
                const lng = parseFloat(longitudeInput.value);
                if (!isNaN(lat) && !isNaN(lng)) {
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], Math.max(map.getZoom(), 13));
                }
            }
        });
    </script>
@endsection

@extends('layout')

@section('title', 'Daftar Tempat Favorit')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Tempat Favorit</h1>
            <p class="text-muted mb-0">Catatan lokasi yang pernah Anda kunjungi.</p>
        </div>
        <a href="{{ route('places.create') }}" class="btn btn-primary">+ Tambah Tempat</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="category-filter" class="form-label">Filter kategori</label>
                    <select id="category-filter" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8 text-md-end">
                    <span class="text-muted" id="places-count"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div id="places-map" class="index-map"></div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table id="places-table" class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Alamat</th>
                            <th>Tanggal Kunjungan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($places as $place)
                            <tr>
                                <td class="fw-semibold">{{ $place->name }}</td>
                                <td><span class="badge text-bg-secondary">{{ $place->category->name }}</span></td>
                                <td>{{ $place->address }}</td>
                                <td>{{ optional($place->visited_at)->format('d M Y') ?? '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('places.edit', $place) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('places.destroy', $place) }}" method="POST" class="delete-form d-inline" data-id="{{ $place->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="{{ asset('leaflet/leaflet.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const places = @json($placesForMap);
            const markers = {};

            const map = L.map('places-map').setView([-2.5489, 118.0149], 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const bounds = [];
            places.forEach(function (place) {
                const marker = L.marker([place.latitude, place.longitude]).addTo(map);
                marker.bindPopup('<strong>' + place.name + '</strong><br>' + place.category + '<br>' + place.address);
                markers[place.id] = marker;
                bounds.push([place.latitude, place.longitude]);
            });

            if (bounds.length) {
                map.fitBounds(bounds, { padding: [30, 30] });
            }
            map.invalidateSize();

            let table = null;
            try {
                table = $('#places-table').DataTable({
                responsive: true,
                language: {
                    emptyTable: 'Belum ada tempat favorit.',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(difilter dari _MAX_ total data)',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    loadingRecords: 'Memuat...',
                    processing: 'Memproses...',
                    search: 'Cari:',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                },
                columnDefs: [
                    { orderable: false, searchable: false, targets: 4 }
                ]
                });
            } catch (e) {
                console.error('DataTables gagal diinisialisasi:', e);
            }

            if (table) {
                function updateCount() {
                    const count = table.rows({ search: 'applied' }).count();
                    document.getElementById('places-count').textContent =
                        count + ' tempat ditampilkan';
                }
                table.on('draw.dt', updateCount);
                updateCount();

                document.getElementById('category-filter').addEventListener('change', function () {
                    const value = this.value;
                    if (value) {
                        table.column(1).search('^' + $.fn.dataTable.util.escapeRegex(value) + '$', true, false).draw();
                    } else {
                        table.column(1).search('').draw();
                    }
                });
            }

            document.querySelectorAll('.delete-form').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    if (!confirm('Hapus tempat ini?')) return;

                    const id = form.dataset.id;
                    const formData = new FormData(form);
                    const button = form.querySelector('button');
                    button.disabled = true;

                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal menghapus data.');
                        return response.json().catch(() => ({}));
                    })
                    .then(() => {
                        if (markers[id]) {
                            map.removeLayer(markers[id]);
                            delete markers[id];
                        }
                        if (table) {
                            table.row(form.closest('tr')).remove().draw();
                        } else {
                            form.closest('tr').remove();
                        }
                        toastr.success('Tempat favorit berhasil dihapus.');
                    })
                    .catch(() => toastr.error('Gagal menghapus data.'))
                    .finally(() => { button.disabled = false; });
                });
            });
        });
    </script>
@endsection

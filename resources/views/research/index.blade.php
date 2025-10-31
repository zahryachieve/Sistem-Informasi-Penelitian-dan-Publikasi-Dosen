@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4"><i class="bi bi-folder"></i> Data Penelitian Saya</h3>

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addResearchModal">
        <i class="bi bi-plus-circle"></i> Tambah Penelitian
    </button>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr class="text-center">
                <th>No</th>
                <th>Judul</th>
                <th>Abstrak</th>
                <th>Anggota</th>
                <th>Tahun</th>
                <th>Berkas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($researches as $key => $r)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $r->judul }}</td>
                    <td>{{ Str::limit($r->abstrak, 80) }}</td>
                    <td>{{ $r->anggota }}</td>
                    <td>{{ $r->tahun }}</td>
                    <td>
                        @foreach ($r->files as $file)
                            <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="badge bg-info text-white">
                                {{ strtoupper($file->type) }}
                            </a>
                        @endforeach
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $r->id }}">Edit</button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="{{ $r->id }}">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data penelitian</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Penelitian -->
<div class="modal fade" id="addResearchModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Penelitian</h5>
                <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formResearch" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Abstrak</label>
                        <textarea name="abstrak" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Anggota</label>
                        <input type="text" name="anggota" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Tahun</label>
                        <input type="number" name="tahun" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Upload File (opsional)</label>
                        <input type="file" name="files[lampiran]" multiple class="form-control">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" id="saveBtn" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('saveBtn').addEventListener('click', () => {
    const form = document.getElementById('formResearch');
    const formData = new FormData(form);

    fetch('{{ route('research.store') }}', {
        method: 'POST',
        body: formData,
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Penelitian berhasil disimpan!');
            location.reload();
        }
    })
});
</script>
@endsection

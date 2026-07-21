@extends('admin.layouts.app')

@section('title', 'Kelola Membership')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Kelola Paket Membership</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMembershipModal">
            <i class='bx bx-plus'></i> Tambah Paket
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Membership Packages Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th>Durasi (Hari)</th>
                            <th>Fitur</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($memberships as $membership)
                        <tr>
                            <td>{{ $membership->name }}</td>
                            <td>Rp {{ number_format($membership->price, 0, ',', '.') }}</td>
                            <td>{{ $membership->duration }}</td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    @foreach($membership->features as $feature)
                                        <li><i class='bx bx-check text-success'></i> {{ $feature }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editMembershipModal{{ $membership->id }}">
                                    <i class='bx bx-edit'></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteMembershipModal{{ $membership->id }}">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editMembershipModal{{ $membership->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.content.membership.update', $membership->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Paket Membership</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Paket</label>
                                                <input type="text" class="form-control" name="name" 
                                                       value="{{ $membership->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Harga</label>
                                                <input type="number" class="form-control" name="price" 
                                                       value="{{ $membership->price }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Durasi (Hari)</label>
                                                <input type="number" class="form-control" name="duration" 
                                                       value="{{ $membership->duration }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Fitur</label>
                                                <div id="features-container-{{ $membership->id }}">
                                                    @foreach($membership->features as $index => $feature)
                                                        <div class="input-group mb-2">
                                                            <input type="text" class="form-control" 
                                                                   name="features[]" value="{{ $feature }}" required>
                                                            <button type="button" class="btn btn-outline-danger" 
                                                                    onclick="removeFeature(this)">
                                                                <i class='bx bx-minus'></i>
                                                            </button>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-outline-primary btn-sm" 
                                                        onclick="addFeature('features-container-{{ $membership->id }}')">
                                                    <i class='bx bx-plus'></i> Tambah Fitur
                                                </button>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteMembershipModal{{ $membership->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.content.membership.delete', $membership->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Paket Membership</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin menghapus paket membership ini?</p>
                                            <p class="mb-0"><strong>Nama Paket:</strong> {{ $membership->name }}</p>
                                            <p class="mb-0"><strong>Harga:</strong> Rp {{ number_format($membership->price, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada paket membership</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Membership Modal -->
<div class="modal fade" id="addMembershipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.content.membership.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Paket Membership</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Paket</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control" name="price" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Durasi (Hari)</label>
                        <input type="number" class="form-control" name="duration" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fitur</label>
                        <div id="features-container-new">
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="features[]" required>
                                <button type="button" class="btn btn-outline-danger" onclick="removeFeature(this)">
                                    <i class='bx bx-minus'></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" 
                                onclick="addFeature('features-container-new')">
                            <i class='bx bx-plus'></i> Tambah Fitur
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Paket</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function addFeature(containerId) {
    const container = document.getElementById(containerId);
    const newFeature = document.createElement('div');
    newFeature.className = 'input-group mb-2';
    newFeature.innerHTML = `
        <input type="text" class="form-control" name="features[]" required>
        <button type="button" class="btn btn-outline-danger" onclick="removeFeature(this)">
            <i class='bx bx-minus'></i>
        </button>
    `;
    container.appendChild(newFeature);
}

function removeFeature(button) {
    const featureDiv = button.parentElement;
    const container = featureDiv.parentElement;
    if (container.children.length > 1) {
        featureDiv.remove();
    }
}
</script>
@endpush 
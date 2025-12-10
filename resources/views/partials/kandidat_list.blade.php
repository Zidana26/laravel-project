<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Daftar Kandidat Terdaftar</h3>
    </div>
    <div class="card-body">
        <div class="row">
            @forelse($kandidat as $calon)
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" src="{{ asset('storage/foto_kandidat/' . $calon->foto) }}" alt="Foto Kandidat">
                            </div>
                            <h3 class="profile-username text-center">{{ $calon->nama_ketua }}</h3>
                            <p class="text-muted text-center">Nomor Urut {{ $calon->nomor_urut }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-12 text-center">Belum ada kandidat yang terdaftar.</p>
            @endforelse
        </div>
    </div>
</div>
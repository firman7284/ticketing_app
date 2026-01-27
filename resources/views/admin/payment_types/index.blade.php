<x-layouts.admin title="Manajemen Tipe Pembayaran">

@if (session('success'))
    <div class="toast toast-bottom toast-center">
        <div class="alert alert-success">
            <span>{{ session('success') }}</span>
        </div>
    </div>

    <script>
    setTimeout(() => {
        document.querySelector('.toast')?.remove()
    }, 3000)
    </script>
@endif

<div class="container mx-auto p-10">
    <div class="flex">
        <h1 class="text-3xl font-semibold mb-4">Manajemen Tipe Pembayaran</h1>
        <button class="btn btn-primary ml-auto" onclick="add_modal.showModal()">Tambah Tipe</button>
    </div>

    <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th class="w-3/4">Nama Tipe</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($paymentTypes as $index => $pt)
                <tr>
                    <th>{{ $index + 1 }}</th>
                    <td>{{ $pt->name }}</td>
                    <td>
                        <button
                            class="btn btn-sm btn-primary mr-2"
                            onclick="openEditModal(this)"
                            data-id="{{ $pt->id }}"
                            data-name="{{ $pt->name }}"
                        >
                            Edit
                        </button>

                        <button
                            class="btn btn-sm bg-red-500 text-white"
                            onclick="openDeleteModal(this)"
                            data-id="{{ $pt->id }}"
                        >
                            Hapus
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada tipe pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ADD MODAL --}}
<dialog id="add_modal" class="modal">
    <form method="POST" action="{{ route('admin.payment_types.store') }}" class="modal-box">
        @csrf
        <h3 class="text-lg font-bold mb-4">Tambah Tipe Pembayaran</h3>

        <div class="form-control w-full mb-4">
            <label class="label mb-2">
                <span class="label-text">Nama Tipe</span>
            </label>
            <input
                type="text"
                placeholder="Masukkan nama tipe"
                class="input input-bordered w-full"
                name="name"
                required
            />
        </div>

        <div class="modal-action">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <button class="btn" onclick="add_modal.close()" type="reset">Batal</button>
        </div>
    </form>
</dialog>

{{-- EDIT MODAL --}}
<dialog id="edit_modal" class="modal">
    <form method="POST" class="modal-box">
        @csrf
        @method('PUT')

        <input type="hidden" id="edit_id">

        <h3 class="text-lg font-bold mb-4">Edit Tipe Pembayaran</h3>

        <div class="form-control w-full mb-4">
            <label class="label mb-2">
                <span class="label-text">Nama Tipe</span>
            </label>
            <input
                type="text"
                class="input input-bordered w-full"
                id="edit_name"
                name="name"
                required
            />
        </div>

        <div class="modal-action">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <button class="btn" onclick="edit_modal.close()" type="reset">Batal</button>
        </div>
    </form>
</dialog>

{{-- DELETE MODAL --}}
<dialog id="delete_modal" class="modal">
    <form method="POST" class="modal-box">
        @csrf
        @method('DELETE')

        <h3 class="text-lg font-bold mb-4">Hapus Tipe Pembayaran</h3>
        <p>Apakah Anda yakin ingin menghapus tipe pembayaran ini?</p>

        <div class="modal-action">
            <button class="btn btn-primary" type="submit">Hapus</button>
            <button class="btn" onclick="delete_modal.close()" type="reset">Batal</button>
        </div>
    </form>
</dialog>

<script>
function openEditModal(button) {
    const id = button.dataset.id
    const name = button.dataset.name
    const form = document.querySelector('#edit_modal form')

    document.getElementById('edit_name').value = name
    form.action = `/admin/payment_types/${id}`

    edit_modal.showModal()
}

function openDeleteModal(button) {
    const id = button.dataset.id
    const form = document.querySelector('#delete_modal form')

    form.action = `/admin/payment_types/${id}`
    delete_modal.showModal()
}
</script>

</x-layouts.admin>

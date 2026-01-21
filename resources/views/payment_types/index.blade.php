@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Manajemen Tipe Pembayaran</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- FORM TAMBAH --}}
    <form action="{{ route('payment-types.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Nama Tipe Pembayaran" required>
        <button type="submit">Tambah</button>
    </form>

    <hr>

    {{-- LIST DATA --}}
    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        @foreach($paymentTypes as $pt)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $pt->name }}</td>
            <td>
                {{-- EDIT --}}
                <form action="{{ route('payment-types.update', $pt->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $pt->name }}">
                    <button type="submit">Update</button>
                </form>

                {{-- DELETE --}}
                <form action="{{ route('payment-types.destroy', $pt->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus data?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</div>
@endsection

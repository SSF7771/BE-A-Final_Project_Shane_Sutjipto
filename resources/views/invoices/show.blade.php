@extends('layouts.main')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">Cetak Faktur</h2>

        @if(session('cart'))
            <div class="row">
                <div class="col-md-8">
                    <table class="table border">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('cart') as $id => $details)
                                <tr>
                                    <td>
                                        <strong>{{ $details['name'] }} x{{ $details['quantity'] }}</strong>
                                    </td>
                                    <td>{{ $details['category'] }}</td>
                                    <td>Rp. {{ number_format($details['price']) }}</td>
                                    <td>Rp. {{ number_format($details['price'] * $details['quantity']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end font-bold"><strong>Total Harga:</strong></td>
                                <td><strong>Rp. {{ number_format($total) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <h5 class="mb-3">Informasi Pengiriman</h5>
                        <form action="{{ route('invoice.checkout') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label>Alamat Pengiriman</label>
                                <textarea name="shipping_address" class="form-control" minlength="10" maxlength="100"
                                    required></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control" pattern="\d{5}"
                                    title="Harus 5 digit angka" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Simpan Data Faktur</button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info">Belum ada barang di faktur.</div>
        @endif
    </div>
@endsection
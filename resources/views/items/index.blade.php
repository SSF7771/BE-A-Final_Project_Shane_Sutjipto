@extends('layouts.main')

@section('content')
    <div class="container">
        <h1>Katalog Barang</h1>
        <div class="row">
            @foreach($items as $item)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top">
                        <div class="card-body">
                            <h5>{{ $item->name }}</h5>
                            <p>Kategori: {{ $item->category->name }}</p>
                            <p>Harga: Rp. {{ number_format($item->price, 0, ',', '.') }}</p>
                            <p>Kuantias: {{ number_format($item->quantity, 0, ',', '.') }}</p>

                            @if($item->quantity > 0)
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm fw-bold">
                                        Add to Invoice
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-danger py-2 text-center" role="alert">
                                    <small>Barang sudah habis, silakan tunggu hingga barang di-restock ulang</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
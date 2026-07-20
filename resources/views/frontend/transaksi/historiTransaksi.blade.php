@extends('frontend.layouts.default')
@section('title', __( 'Histori Transaksi' ))
@section('content')

<!-- breadcrumb-section start -->
<nav class="breadcrumb-section theme1 bg-lighten2 pt-110 pb-110">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2 class="title pb-4 text-dark text-capitalize">Histori Transaksi</h2>
                </div>
            </div>
            <div class="col-12">
                <ol class="breadcrumb bg-transparent m-0 p-0 align-items-center justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Histori Transaksi</li>
                </ol>
            </div>
        </div>
    </div>
</nav>
<!-- breadcrumb-section end -->

<!-- product tab start -->
<div class="product-tab theme1 bg-white pt-60 pb-80">
    <div class="container-fluid">
        <div class="product-tab-nav">
            <div class="row align-items-center">
                <div class="col-12">
                    <nav class="product-tab-menu single-product">
                        <ul class="nav nav-pills justify-content-center" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-menunggu-pembayaran" data-bs-toggle="pill" href="#content-menunggu" role="tab" aria-selected="true">Menunggu Pembayaran</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-proses" data-bs-toggle="pill" href="#content-proses" role="tab" aria-selected="false">On Proses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-dikirim" data-bs-toggle="pill" href="#content-dikirim" role="tab" aria-selected="false">Dikirim</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-selesai" data-bs-toggle="pill" href="#content-selesai" role="tab" aria-selected="false">Selesai</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-batal" data-bs-toggle="pill" href="#content-batal" role="tab" aria-selected="false">Dibatalkan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-retur" data-bs-toggle="pill" href="#content-retur" role="tab" aria-selected="false">Retur</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="tab-content" id="pills-tabContent">
                    
                    @php
                        $tabs = [
                            ['id' => 'content-menunggu', 'status' => [0]],
                            ['id' => 'content-proses', 'status' => [1, 2, 8]],
                            ['id' => 'content-dikirim', 'status' => [3]],
                            ['id' => 'content-selesai', 'status' => [4]],
                            ['id' => 'content-batal', 'status' => [5]],
                            ['id' => 'content-retur', 'status' => [6, 7]]
                        ];
                    @endphp

                    @foreach($tabs as $index => $tab)
                    <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="{{ $tab['id'] }}" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th class="text-center">No Transaksi</th>
                                        <th class="text-center">Produk</th>
                                        <th class="text-center">Deskripsi</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Metode Pembayaran</th>
                                        <th class="text-center">Tgl Pemesanan</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $no = 1; @endphp
                                    @foreach($data as $key => $value)
                                        @if(in_array($value->status, $tab['status']))
                                        <tr>
                                            <td class="text-center">{{ $no++ }}</td>
                                            <td class="text-center">{{ $value->kode_transaksi }}</td>
                                            <td class="text-center">
                                                @foreach($value->detailTransaksi as $val)
                                                <a href="{{ URL::to('produk-detail/'.$val->produk_id) }}">
                                                    <img width="80" alt="" src="{{ asset('upload/produk/'.$val->gambar) }}" class="mb-2">
                                                </a><br>
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($value->detailTransaksi as $val1)
                                                <span>{{ $val1->nama_produk }}</span><br>
                                                <small class="text-muted">Botol: {{ $val1->tipe_botol.' '.$val1->ukuran }} ml</small><br><br>
                                                @endforeach
                                            </td>
                                            <td class="text-center">
                                                @foreach($value->detailTransaksi as $val2)
                                                <span>Rp {{ number_format($val2->harga) }}</span><br><br>
                                                @endforeach
                                            </td>
                                            <td class="text-center">
                                                @foreach($value->detailTransaksi as $val3)
                                                <span>{{ number_format($val3->qty) }}</span><br><br>
                                                @endforeach
                                            </td>
                                            <td class="text-center">
                                                <strong>Rp {{ number_format($value->total_pembayaran) }}</strong>
                                            </td>
                                            <td class="text-center">
                                                @if($value->metode_pembayaran == 1)
                                                    Transfer<br>
                                                    <small class="text-danger">(Batas: 1 Hari)</small>
                                                @elseif ($value->metode_pembayaran == 2)
                                                    Qris
                                                @else
                                                    COD
                                                @endif
                                            </td>
                                            <td class="text-center">{{ tgl_indo($value->tgl_transaksi) }}</td>
                                            <td class="text-center">
                                                @if($value->status == 0) <span class="badge badge-warning text-dark" style="position: relative; display: inline-block;">Menunggu Pembayaran</span>
                                                @elseif($value->status == 1) <span class="badge badge-info text-white" style="position: relative; display: inline-block;">Menunggu Konfirmasi</span>
                                                @elseif($value->status == 2) <span class="badge badge-primary text-white" style="position: relative; display: inline-block;">Packing</span>
                                                @elseif($value->status == 3) <span class="badge badge-primary text-white" style="position: relative; display: inline-block;">Dikirim</span>
                                                @elseif($value->status == 4) <span class="badge badge-success text-white" style="position: relative; display: inline-block;">Selesai</span>
                                                @elseif($value->status == 5) <span class="badge badge-danger text-white" style="position: relative; display: inline-block;">Dibatalkan</span>
                                                @elseif($value->status == 6) <span class="badge badge-warning text-dark" style="position: relative; display: inline-block;">Pengajuan Retur</span>
                                                @elseif($value->status == 7) <span class="badge badge-success text-white" style="position: relative; display: inline-block;">Retur Disetujui</span>
                                                @elseif($value->status == 8) <span class="badge badge-danger text-white" style="position: relative; display: inline-block;">Retur Ditolak</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($value->status == 0)
                                                    @if ($value->metode_pembayaran == 1)
                                                        <a href="{{ URL::to('bayar/'.$value->id) }}" class="btn btn-sm btn-primary mb-1">Bayar</a>
                                                    @elseif ($value->metode_pembayaran == 2)
                                                        <a href="{{ URL::to('bayar-qr/'.$value->id) }}" class="btn btn-sm btn-primary mb-1">Bayar</a>
                                                    @endif
                                                @elseif($value->status == 3)
                                                    <a href="{{ URL::to('terima-pesanan/'.$value->id) }}" class="btn btn-sm btn-success mb-1">Diterima</a>
                                                @elseif($value->status == 4)
                                                    @if ($value->status_ulasan == 0)
                                                        <a href="{{ URL::to('ulas-produk/'.$value->id) }}" class="btn btn-sm btn-info mb-1">Ulas Produk</a>
                                                    @endif
                                                    <a href="{{ URL::to('retur-pesanan/'.$value->id) }}" class="btn btn-sm btn-warning mb-1">Retur</a>
                                                @endif

                                                @if ($value->status <= 3)
                                                    <a href="{{ URL::to('batalkan-pesanan/'.$value->id) }}" class="btn btn-sm btn-danger mb-1">Batalkan</a>
                                                @endif
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                    @if($no == 1)
                                        <tr>
                                            <td colspan="11" class="text-center py-4 text-muted">Belum ada transaksi di sini.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>
<!-- product tab end -->

@endsection
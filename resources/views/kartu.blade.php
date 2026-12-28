<div class="card h-100 overflow-hidden">
 @if($b->foto)<img src="{{ asset('storage/'.$b->foto) }}" alt="{{ $b->nama_barang }}" style="height:160px;object-fit:cover">
 @else<div class="d-flex align-items-center justify-content-center bg-success-subtle" style="height:160px"><i class="bi bi-box-seam fs-1 text-success"></i></div>@endif
 <div class="card-body"><span class="badge text-bg-success mb-2">{{ $b->status }}</span><h2 class="h6 fw-bold">{{ $b->nama_barang }}</h2>
  <div class="small text-secondary"><i class="bi bi-geo-alt"></i> {{ $lokasi }}<br><i class="bi bi-calendar"></i> {{ $b->tanggal_ditemukan }}</div>
  @if(!empty($klaim) && $b->status === 'tersedia' && $b->user_id !== auth()->id())
  <details class="mt-2"><summary class="btn btn-sm btn-success">Detail dan klaim</summary><p class="small my-2">{{ $b->warna }} {{ $b->merek }}. {{ $b->kondisi }}</p>
  <form method="post" action="{{ route('klaim.store') }}">@csrf<input type="hidden" name="barang_temuan_id" value="{{ $b->id }}"><textarea name="bukti_kepemilikan" class="form-control mb-2" placeholder="Bukti kepemilikan" required minlength="10"></textarea><button class="btn btn-sm btn-success">Kirim klaim</button></form></details>
  @endif
 </div>
</div>

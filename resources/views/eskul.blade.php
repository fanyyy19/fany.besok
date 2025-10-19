<x-navbar />

<!--section eskul-->
<div class="container py-5">
    <div class="fw-semibold fs-2 text-center mb-3">
            <b class="text-warning">Ekstrakurikuler</b>
        </div>

    <div class="row gx-4 gy-4 justify-content-center">
        {{-- Looping setiap item eskul --}}
        @foreach ($data as $item)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
            <div class="card shadow-sm w-100 text-center d-flex flex-column">
                <div class="card-body d-flex flex-column align-items-center">
                    <img src="{{ $item->foto }}" alt="{{ $item->nama }}" class="rounded-circle mb-3" width="120" height="120" style="object-fit:cover;">
                    <h5 class="card-title mb-0">{{ $item->nama }}</h5>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
<!--tutup section eskul-->

<br><br>
<x-footer />

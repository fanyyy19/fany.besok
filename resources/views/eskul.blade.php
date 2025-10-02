<x-navbar />

   <div class="container">
    <div class="row my-5">
        <div class="col-md-12">
        </div>
    </div>

    <!-- SECTION ESKUL -->
    <div class="row">
        <div class="cols-12">
            <div class="card">
                <div class="card-header bg-primary text-center">ESKTRAKURIKULER SMKN 4 TASIKMALAYA</div>
            </div>
            <div class="row my-5">
                @foreach ($data as $item)
                <div class="col-4 my-3">
                <div class="card">
                    <div class="card-header"><img width="50%" height="50%" src="{{$item->foto}}"></div>
                        <div class="card-body text-center">{{$item->nama}}</div>
                    </div>
                </div>

                @endforeach
            </div>
            
         </div>
    </div>
        <!-- TUTUP SECTION ESKUL-->

<x-footer />
   
    </div>
   </body>
</html>
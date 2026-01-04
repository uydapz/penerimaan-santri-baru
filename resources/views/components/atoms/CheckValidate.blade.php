@if ($errors->any())
    <div class="alert alert-danger">
        <div class="row">
            @foreach ($errors->all() as $index => $error)
                <div class="col-md-4"> {{-- 3 berarti 4 kolom dalam 12 grid Bootstrap --}}
                    <li>{{ $error }}</li>
                </div>
            @endforeach
        </div>
    </div>
@endif

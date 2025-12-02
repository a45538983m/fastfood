@extends('layouts')

@section('content')
    <h1 class="mb-4">Меню</h1>

    <div class="row g-3">
        @forelse($products as $p)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm">
                    @if($p->image)
                        <img class="card-img-top" src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $p->name }}</h5>
                        <p class="text-muted small flex-grow-1">{{ $p->description }}</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fw-bold">{{ number_format($p->price,2,'.',' ') }} сом</span>
                            <form method="POST" action="{{ route('cart.add',$p) }}" class="d-flex gap-2">
                                @csrf
                                <input type="number" name="qty" class="form-control form-control-sm" value="1" min="1" style="width: 80px">
                                <button class="btn btn-sm btn-success">В корзину</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
        <p>Позиции меню отсутствуют.</p>
        @endforelse
    </div>
@endsection

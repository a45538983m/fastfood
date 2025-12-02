@extends('layouts')

@section('content')
    <h1 class="mb-4">Оформление заказа</h1>

    <div class="row">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('checkout.store') }}" class="card-p-3">
                @csrf
                <div class="mb-3">
                    <label for="" class="form-label">Ваше имя</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Адрес доставки (необязательно)</label>
                    <input type="text" name="address" class="form-control">
                </div>
                <button class="btn btn-success">Подтвердить заказ</button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card p-3 shadow-sm">
                <h5 class="mb-3">Состав заказа</h5>
                <ul class="list-group mb-3">
                    @foreach($cart as $i)
                        <li class="list-group-item d-flex justify-content-between">
                            <div>{{ $i['name'] }} x {{ $i['qty'] }}</div>
                            <div>{{ number_format($i['price']*$i['qty'],2,'.',' ') }}сом</div>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Иого:</span>
                    <span>{{ number_format($total,2,'.',' ') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection

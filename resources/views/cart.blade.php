@extends('layouts')

@section('content')
    <h1 class="mb-4">Корзина</h1>

    @if(empty($cart))
        <div class="alert alert-info">
            Корзина пуста. Перейдите в
            <a href="{{ route('menu') }}" class="fw-semibold text-decoration-none">
                меню
            </a>.
        </div>
    @else
        {{-- ===== ВАРИАНТ ДЛЯ ПК / ПЛАНШЕТОВ (ТАБЛИЦА) ===== --}}
        <div class="d-none d-md-block">
            <div class="table-responsive mb-3">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th class="text-center" style="width: 140px">Количество</th>
                            <th class="text-end">Цена</th>
                            <th class="text-end">Сумма</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($cart as $id => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td class="text-center">
                                <form method="POST"
                                      action="{{ route('cart.update', $id) }}"
                                      class="d-flex gap-2 justify-content-center">
                                    @csrf
                                    <input
                                        type="number"
                                        name="qty"
                                        value="{{ $item['qty'] }}"
                                        min="1"
                                        class="form-control form-control-sm"
                                        style="width: 80px"
                                    >
                                    <button class="btn btn-sm btn-outline-secondary">
                                        Ок
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                {{ number_format($item['price'], 2, '.', ' ') }} сом
                            </td>
                            <td class="text-end">
                                {{ number_format($item['price'] * $item['qty'], 2, '.', ' ') }} сом
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('cart.remove', $id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">
                                        Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Итого:</th>
                        <th class="text-end">
                            {{ number_format($total, 2, '.', ' ') }} сом
                        </th>
                        <th></th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- ===== ВАРИАНТ ДЛЯ МОБИЛЬНЫХ (КАРТОЧКИ) ===== --}}
        <div class="d-block d-md-none mb-3">
            <div class="vstack gap-2">
                @foreach($cart as $id => $item)
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0" style="font-size: 1rem;">
                                    {{ $item['name'] }}
                                </h5>
                                <form method="POST" action="{{ route('cart.remove', $id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">
                                        ✕
                                    </button>
                                </form>
                            </div>

                            <div class="mb-2 small text-muted">
                                Цена: <strong>{{ number_format($item['price'], 2, '.', ' ') }} сом</strong>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <form method="POST"
                                      action="{{ route('cart.update', $id) }}"
                                      class="d-flex align-items-center gap-2">
                                    @csrf
                                    <label class="small mb-0">Кол-во:</label>
                                    <input
                                        type="number"
                                        name="qty"
                                        value="{{ $item['qty'] }}"
                                        min="1"
                                        class="form-control form-control-sm"
                                        style="width: 70px"
                                    >
                                    <button class="btn btn-sm btn-outline-secondary">
                                        Ок
                                    </button>
                                </form>

                                <div class="text-end">
                                    <div class="small text-muted">Сумма:</div>
                                    <div class="fw-bold">
                                        {{ number_format($item['price'] * $item['qty'], 2, '.', ' ') }} сом
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="card mt-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Итого:</span>
                        <span class="fw-bold">
                            {{ number_format($total, 2, '.', ' ') }} сом
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== НИЖНИЕ КНОПКИ (ОБЩИЕ ДЛЯ ВСЕХ ЭКРАНОВ) ===== --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                <button class="btn btn-outline-secondary w-100 w-sm-auto">
                    Очистить корзину
                </button>
            </form>

            <a href="{{ route('checkout.create') }}" class="btn btn-primary w-100 w-sm-auto">
                Оформить заказ
            </a>
        </div>
    @endif
@endsection

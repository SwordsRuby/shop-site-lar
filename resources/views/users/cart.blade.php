@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8 flex gap-8">

        <div class="flex-1">
            <h1 class="text-3xl font-bold mb-6">Корзина</h1>

            <div class="card" style="border-radius: var(--radius-lg);">
                @foreach ($carts as $cart)
                    <div class="cart-item">
                        <img src="{{ $cart->product->image }}" alt="{{ $cart->product->title }}" class="cart-item-img">
                        <div class="cart-item-info">
                            <h3 class="cart-item-title">{{ $cart->product->title }}</h3>
                            <div class="cart-item-price">{{ $cart->product->price }} ₽</div>
                        </div>

                        <div class="qty-control">
                            <form action="{{ route('basket.store', $cart) }}" method="post">
                                @csrf
                                <button class="qty-btn">-</button>
                                <input type="hidden" name="count" value="-1">
                                <input type="hidden" name="product_id" value="{{ $cart->product_id }}">
                            </form>
                            <input type="number" class="qty-input" value="{{ $cart->count }}" readonly>
                            <form action="{{ route('basket.store') }}" method="post">
                                @csrf
                                <button class="qty-btn">+</button>
                                <input type="hidden" name="count" value="1">
                                <input type="hidden" name="product_id" value="{{ $cart->product_id }}">
                            </form>
                        </div>

                        <div class="cart-item-total">
                            {{ $cart->product->price * $cart->count }} ₽
                        </div>

                        <form action="{{ route('basket.destroy', $cart) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-icon ml-4" style="margin-left: 1rem; color: var(--danger-color);">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18" />
                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                    <line x1="10" x2="10" y1="11" y2="17" />
                                    <line x1="14" x2="14" y1="11" y2="17" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @endforeach

            </div>
        </div>

        <!-- Итог -->
        <aside class="w-80 flex-shrink-0" style="width: 320px;">
            <div class="cart-summary">
                <h3 class="text-xl font-bold mb-4">Ваш заказ</h3>

                <div class="summary-row">
                    <span>Товары, {{ $carts->total_sum }} шт.</span>
                    <span>{{ $carts->total_sum }} ₽</span>
                </div>
                <div class="summary-row">
                    <span>Доставка</span>
                    <span>Бесплатно</span>
                </div>

                <div class="summary-total">
                    <span>Итого</span>
                    <span>{{ $carts->total_sum }} ₽</span>
                </div>


                <form action="{{ route('orders.store') }}" method="post">
                    @csrf
                    <button class="btn btn-primary w-full mt-6" style="width: 100%; font-size: 1.125rem; padding: 0.75rem;">
                        Оформить заказ
                    </button>
                </form>

            </div>
        </aside>

    </main>
@endsection

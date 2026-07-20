@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8">

        <div class="mb-6">
            <a href="/" class="text-muted hover:text-primary flex items-center gap-2">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Назад к заказами
            </a>
        </div>

        <div class="flex items-center gap-4 mb-8">
            <h1 class="text-3xl font-bold">Заказ №{{ $order->id }}</h1>
            <span class="badge badge-success text-sm">{{ $order->status }}</span>
        </div>

        <div class="grid grid-cols-3 gap-8">
            <!-- Список товаров в заказе -->
            <div class="grid-cols-2" style="grid-column: span 2 / span 2;">
                <div class="card mb-6">
                    <div class="p-6 border-b border-color text-lg font-semibold"
                        style="border-bottom: 1px solid var(--border-color);">Товары в заказе</div>

                    @foreach ($order->products as $item)
                        <div class="cart-item">
                            <img src="https://placehold.co/100x100/e2e8f0/64748b?text=Product" alt="Товар"
                                class="cart-item-img" style="width: 60px; height: 60px;">
                            <div class="cart-item-info">
                                <h3 class="font-semibold">{{ $item->title }}</h3>
                                <div class="text-sm text-muted">{{ $item->quantity }} шт. × {{ $item->price }} ₽</div>
                            </div>
                            <div class="cart-item-total text-right font-bold w-auto">
                                {{ $item->total_price }} ₽
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Информация о заказе -->
            <div>
                <div class="card p-6 mb-6">
                    <h3 class="font-bold text-lg mb-4">Информация о заказе</h3>

                    <div class="flex flex-col gap-3">
                        <div class="flex justify-between">
                            <span class="text-muted">Дата заказа:</span>
                            <span class="font-medium">{{ $order->created_at }}</span>
                        </div>
                    </div>


                    <div class="mt-6 pt-6" style="border-top: 1px solid var(--border-color);">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Итоговая сумма:</span>
                            <span>{{ $order->total_sum }} ₽</span>
                        </div>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg mb-4">Нужна помощь?</h3>
                    <p class="text-sm text-muted mb-4">Если у вас есть вопросы по заказу, свяжитесь с нашей поддержкой.</p>
                    <button class="btn btn-outline w-full" style="width: 100%;">Связаться с поддержкой</button>
                </div>
            </div>
        </div>

    </main>
@endsection

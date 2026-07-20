@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8">

        <div class="mb-6">
            <a href="/" class="text-muted hover:text-primary flex items-center gap-2">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Назад в каталог
            </a>
        </div>

        <div class="grid grid-cols-2 gap-8">
            <!-- Изображение -->
            <div>
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->title }}" class="w-full"
                    style="border-radius: var(--radius-lg);">
            </div>

            <!-- Информация о товаре -->
            <div class="flex flex-col">
                <div class="text-sm text-muted mb-2">Категория: {{ $product->category->title }}</div>
                <h1 class="text-3xl font-bold mb-4">{{ $product->title }}</h1>

                <div class="text-3xl font-bold text-primary mb-6">{{ $product->price }} ₽</div>

                <div class="mb-8">
                    <h3 class="font-semibold mb-2">Описание товара</h3>
                    <p class="text-muted" style="line-height: 1.6;">
                        {{ $product->description }}
                    </p>
                    <ul class="mt-4 text-muted" style="list-style-type: disc; padding-left: 1.5rem;">
                        <li>Время автономной работы до 30 часов</li>
                        <li>Быстрая зарядка (10 мин = 3 часа работы)</li>
                        <li>Защита от пота и воды IPX4</li>
                        <li>Сенсорное управление</li>
                    </ul>
                </div>

                <div class="flex gap-4 mt-auto">
                    <div class="qty-control" style="width: auto;">
                        <form action="{{ route('basket.store') }}" method="post">
                            @csrf
                            <button class="qty-btn">-</button>
                            <input type="hidden" name="count" value="-1">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                        </form>
                        <input type="number" class="qty-input" value="1" readonly>
                        <form action="{{ route('basket.store') }}" method="post">
                            @csrf
                            <button class="qty-btn">+</button>
                            <input type="hidden" name="count" value="1">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                        </form>
                    </div>

                    <form action="{{ route('basket.store') }}" method="post">
                        @csrf
                        <button class="btn btn-primary flex-1" style="font-size: 1.125rem;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"
                                style="margin-right: 0.5rem;">
                                <circle cx="8" cy="21" r="1" />
                                <circle cx="19" cy="21" r="1" />
                                <path
                                    d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                            </svg>
                            Добавить в корзину
                        </button>
                        <input type="hidden" name="count" value="1">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                    </form>

                </div>
            </div>
        </div>

    </main>
@endsection

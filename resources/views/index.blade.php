@extends('app')

@section('content')
    <!-- Основной контент -->
    <main class="main-content container flex gap-8">
        <style>
            label:has(input[type='radio']:checked) {
                color: #4F46E5;
            }
        </style>

        <!-- Боковая панель с категориями -->
        <aside class="w-64 flex-shrink-0" style="width: 250px;">
            <div class="filters-panel">
                <h3 class="filter-title">Категории</h3>
                <div class="filter-list">

                    <label for="category_0">
                        <input style="display: none;" onclick="this.form.submit()" @checked(request('category_title') == '')
                            form="filter-form" class="filter-link" type="radio" value="" name="category_title"
                            id="category_0">
                        Все категории <span>({{ $products->all_count }})</span>
                    </label>
                    @foreach ($categories as $category)
                        <label for="{{ $category->title }}">
                            <input style="display: none;" @checked(request('category_title') == $category->title) onclick="this.form.submit()"
                                form="filter-form" class="filter-link" type="radio" value="{{ $category->title }}"
                                name="category_title" id="{{ $category->title }}">
                            {{ $category->title }} <span>({{ $category->products_count }})</span>
                        </label>
                    @endforeach
                </div>

                <h3 class="filter-title mt-6">Цена</h3>
                <div class="filter-list">
                    <div class="flex gap-2 items-center">
                        <input form="filter-form" value="{{ request('min_price') }}" type="number" class="form-control"
                            name="min_price" placeholder="От">
                        <span>-</span>
                        <input form="filter-form" value="{{ request('max_price') }}" type="number" class="form-control"
                            name="max_price" placeholder="До">
                    </div>
                    <button form="filter-form" type="submit" class="btn btn-outline w-full mt-2"
                        style="width: 100%;">Применить</button>
                </div>
            </div>
        </aside>

        <!-- Каталог товаров -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl">Каталог товаров</h1>
            </div>


            <!-- Сетка товаров -->
            <div class="grid grid-cols-3 gap-6">
                @forelse ($products as $product)
                    <div class="card product-card">
                        <div class="product-image-wrapper">
                            <!-- Заглушка изображения -->
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->title }}"
                                class="product-image">
                        </div>
                        <div class="product-info">
                            <div class="text-sm text-muted mb-1">{{ $product->category->title }}</div>
                            <h3 class="product-title">{{ $product->title }}</h3>
                            <div class="product-price">{{ $product->price }} ₽</div>

                            <div class="product-actions mt-auto">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-outline py-2">Подробнее</a>
                                <form action="{{ route('basket.store') }}" method="post">
                                    @csrf
                                    @method('POST')
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button class="btn btn-primary py-2">В корзину</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <h2>Нет товаров</h2>
                @endforelse
            </div>

            <!-- Пагинация -->
            {{ $products->links() }}

        </div>
    </main>
@endsection

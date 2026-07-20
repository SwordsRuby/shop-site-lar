@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Товары</h1>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                + Добавить товар
            </a>
        </div>

        <div class="table-container card">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th style="width: 70px;">Фото</th>
                        <th>Название товара</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th style="width: 200px; text-align: right;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="text-muted">{{ $product->id }}</td>
                            <td>
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->title }}"
                                    style="width: 40px; height: 40px; border-radius: var(--radius-sm); object-fit: cover;">
                            </td>
                            <td class="font-medium">{{ $product->title }}</td>
                            <td>{{ $product->category->title }}</td>
                            <td class="font-semibold" style="color: var(--primary-color);">{{ $product->price }} ₽</td>
                            <td>
                                <div class="table-actions justify-end" style="justify-content: flex-end;">
                                    <a href="{{ route('products.show', $product) }}" target="_blank" class="btn btn-icon"
                                        title="Просмотр">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <g fill="none" fill-rule="evenodd">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </g>
                                        </svg>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}"
                                        class="btn btn-outline py-1 px-3 text-sm">Изменить</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger-outline py-1 px-3 text-sm">Удалить</button>

                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $products->links() }}

    </main>
@endsection

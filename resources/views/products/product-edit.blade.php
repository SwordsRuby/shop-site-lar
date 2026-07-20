@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8 flex justify-center">

        <div class="form-panel w-full" style="max-width: 800px;">
            <div class="mb-6">
                <a href="products.html" class="text-muted hover:text-primary flex items-center gap-2 text-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Назад к списку
                </a>
            </div>

            <h1 class="text-2xl font-bold mb-6">Редактировать товар</h1>

            <form method="POST">
                @csrf
                @method('POST')
                <div class="grid grid-cols-2 gap-6">
                    <div style="grid-column: span 2 / span 2;">
                        <div class="form-group">
                            <label class="form-label" for="title">Название товара</label>
                            <input value="{{ old('title', $product->title) }}" type="text" id="title" name="title"
                                class="form-control" placeholder="Например: Смартфон X Pro">
                            @error('title')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div class="form-group">
                            <label class="form-label" for="category">Категория</label>
                            <select id="category" name="category_id" class="form-control">
                                <option value="" disabled selected>Выберите категорию</option>
                                @foreach ($categories as $category)
                                    <option @selected(old('category_id', $product->category_id) == $category->id) value="{{ $category->id }}">{{ $category->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div class="form-group">
                            <label class="form-label" for="price">Цена (₽)</label>
                            <input value="{{ old('price', $product->price) }}" type="number" id="price" name="price"
                                class="form-control" placeholder="0.00">
                            @error('price')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div style="grid-column: span 2 / span 2;">
                        <div class="form-group">
                            <label class="form-label" for="images">Фото товара</label>
                            <input type="file" multiple id="images" name="images[]" class="form-control"
                                accept="image/*">
                            @error('images')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>


                    <div style="grid-column: span 2 / span 2;">
                        <div class="form-group">
                            <label class="form-label" for="description">Описание</label>
                            <textarea id="description" name="description" class="form-control" placeholder="Подробное описание товара...">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex gap-4 mt-8">
                    <a href="/" class="btn btn-outline" style="flex: 1;">Отмена</a>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Сохранить товар</button>
                </div>
            </form>
        </div>

    </main>
@endsection

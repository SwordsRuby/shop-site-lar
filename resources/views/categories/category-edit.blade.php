@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8 flex justify-center">

        <div class="form-panel w-full" style="max-width: 600px;">
            <div class="mb-6">
                <a href="categories.html" class="text-muted hover:text-primary flex items-center gap-2 text-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Назад к списку
                </a>
            </div>

            <h1 class="text-2xl font-bold mb-6">Редактировать категорию</h1>

            <form action="{{ route('categories.edit', $category) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="form-label" for="title">Название категории</label>
                    <input value="{{ old('title', $category->title) }}" type="text" id="title" name="title"
                        class="form-control" placeholder="Например: Смартфоны">
                    @error('title')
                        {{ $message }}
                    @enderror
                </div>

                <div class="flex gap-4 mt-8">
                    <a href="categories.html" class="btn btn-outline" style="flex: 1;">Отмена</a>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Обновить категорию</button>
                </div>
            </form>
        </div>

    </main>
@endsection

@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Категории</h1>
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                + Добавить категорию
            </a>
        </div>

        <div class="table-container card">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th>Название категории</th>
                        <th style="width: 200px; text-align: right;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="text-muted">{{ $category->id }}</td>
                            <td class="font-medium">{{ $category->title }}</td>
                            <td>
                                <div class="table-actions justify-end" style="justify-content: flex-end;">
                                    <a href="{{ route('categories.edit', $category) }}"
                                        class="btn btn-outline py-1 px-3 text-sm">Изменить</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="post">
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

        {{ $categories->links() }}

    </main>
@endsection

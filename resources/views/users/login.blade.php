@extends('app')

@section('content')
    <!-- Основной контент -->
    <main class="main-content container flex justify-center items-center">
        <div class="form-panel w-full" style="max-width: 400px;">
            <div class="text-center mb-8">
                <h1 class="text-3xl mb-2">С возвращением</h1>
                <p class="text-muted">Введите данные для входа</p>
            </div>

            <form method="post">
                @csrf
                @method('POST')
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input value="{{ old('email') }}" name="email" type="email" id="email" class="form-control"
                        placeholder="example@mail.ru">
                    @error('email')
                        {{ $message }}
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input value="{{ old('password') }}" name="password" type="password" id="password" class="form-control"
                        placeholder="••••••••">
                    @error('password')
                        {{ $message }}
                    @enderror
                </div>


                <button type="submit" class="btn btn-primary w-full py-3" style="width: 100%;">Войти</button>

                <div class="text-center mt-6">
                    <p class="text-muted">Нет аккаунта? <a href="{{ route('registerShow') }}"
                            class="text-primary-color font-semibold"
                            style="color: var(--primary-color);">Зарегистрироваться</a></p>
                </div>
            </form>
        </div>
    </main>
@endsection

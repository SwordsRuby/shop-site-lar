@extends('app')

@section('content')
    <!-- Основной контент -->
    <main class="main-content container flex justify-center items-center">
        <div class="form-panel w-full" style="max-width: 450px;">
            <div class="text-center mb-8">
                <h1 class="text-3xl mb-2">Создать аккаунт</h1>
                <p class="text-muted">Заполните данные для регистрации</p>
            </div>

            <form action="#" method="post">
                @csrf
                @method('POST')
                <div class="form-group">
                    <label for="name" class="form-label">ФИО</label>
                    <input type="text" id="name" class="form-control" name="name" value="{{ old('name') }}"
                        placeholder="Иван Иванов">
                    @error('name')
                        {{ $message }}
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" name="email" value="{{ old('email') }}" id="email" class="form-control"
                        placeholder="example@mail.ru">
                    @error('email')
                        {{ $message }}
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input name="password" type="password" id="password" class="form-control" placeholder="••••••••">
                    @error('password')
                        {{ $message }}
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                        placeholder="••••••••">
                </div>

                <button type="submit" class="btn btn-primary w-full py-3" style="width: 100%;">Зарегистрироваться</button>

                <div class="text-center mt-6">
                    <p class="text-muted">Уже есть аккаунт? <a href="{{ route('loginShow') }}"
                            class="text-primary-color font-semibold" style="color: var(--primary-color);">Войти</a></p>
                </div>
            </form>
        </div>
    </main>
@endsection

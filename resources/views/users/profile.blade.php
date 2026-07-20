@extends('app')

@section('content')
    <main class="main-content container mt-8 mb-8">

        <h1 class="text-3xl font-bold mb-8">Личный кабинет</h1>

        <div class="flex gap-8">
            <!-- Боковое меню профиля -->
            <aside class="w-64 flex-shrink-0" style="width: 250px;">
                <div class="card p-6">
                    <div class="text-center mb-6">
                        <div class="profile-avatar">
                            И
                        </div>
                        <h3 class="font-bold text-lg">{{ auth()->user()->name }}</h3>
                        <p class="text-muted text-sm">{{ auth()->user()->email }}</p>
                    </div>

                    <nav class="profile-nav">
                        <a href="#" class="profile-nav-link active">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                                <path d="M3 6h18" />
                                <path d="M16 10a4 4 0 0 1-8 0" />
                            </svg>
                            Мои заказы
                        </a>
                        <a href="{{ route('logout') }}" class="profile-nav-link text-danger">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" x2="9" y1="12" y2="12" />
                            </svg>
                            Выйти
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Основная часть профиля: История заказов -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-6">История заказов</h2>

                <div class="flex flex-col gap-4">
                    @forelse ($orders as $order)
                        <div class="card p-6 flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="font-bold text-lg">Заказ {{ $order->id }}</span>
                                    <span class="badge badge-success">{{ $order->status }}</span>
                                </div>
                                <div class="text-muted text-sm flex gap-6">
                                    <div class="flex items-center gap-1">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                            <line x1="16" x2="16" y1="2" y2="6" />
                                            <line x1="8" x2="8" y1="2" y2="6" />
                                            <line x1="3" x2="21" y1="10" y2="10" />
                                        </svg>
                                        {{ $order->created_at }}
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="m7.5 4.27 9 5.15" />
                                            <path
                                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                            <path d="m3.3 7 8.7 5 8.7-5" />
                                            <path d="M12 22V12" />
                                        </svg>
                                        3 товара
                                    </div>
                                    <span class="font-semibold" style="color: var(--text-main);">{{ $order->total_sum }}
                                        ₽</span>
                                </div>
                            </div>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline">Подробнее</a>
                        </div>
                    @empty
                        Нет заказов
                    @endforelse
                </div>
            </div>
        </div>
    </main>
@endsection

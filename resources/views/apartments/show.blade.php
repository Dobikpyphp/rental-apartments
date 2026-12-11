@extends('layouts.app')

@section('title', $apartment->title)

@section('content')
<x-breadcrumbs :items="[
    ['label' => 'Главная', 'url' => route('apartments.index')],
    ['label' => 'Каталог', 'url' => route('apartments.index')],
    ['label' => $apartment->title, 'url' => ''],
]" />
<!-- Кнопка назад -->
<!-- <div class="mb-6">
    <a href="{{ route('apartments.index') }}" class="text-sm text-blue-600 hover:text-blue-800 flex items-center gap-1 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Назад в каталог
    </a>
</div> -->

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- ЛЕВАЯ КОЛОНКА: Контент (2/3 ширины) -->
    <div class="lg:col-span-2 space-y-8">

        <!-- Галерея фотографий -->
        <div class="grid grid-cols-4 grid-rows-2 gap-2 h-[400px] rounded-2xl overflow-hidden shadow-sm">
            {{-- Главное фото --}}
            <div class="col-span-2 row-span-2 relative">
                @if($apartment->images->first())
                <a href="{{ Storage::url($apartment->images->first()->path) }}"
                    class="glightbox block w-full h-full"
                    data-gallery="apartment">
                    <img src="{{ Storage::url($apartment->images->first()->path) }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500 cursor-pointer">
                </a>
                @else
                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">Нет фото</div>
                @endif
            </div>

            {{-- Дополнительные фото --}}
            @foreach($apartment->images->slice(1) as $image)
            <div class="relative overflow-hidden">
                <a href="{{ Storage::url($image->path) }}"
                    class="glightbox block w-full h-full"
                    data-gallery="apartment">
                    <img src="{{ Storage::url($image->path) }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500 cursor-pointer">
                </a>
            </div>
            @endforeach
        </div>

        <!-- Инфо-блок -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-6">
                <div class="flex items-center gap-2">
                    <h1 class="text-3xl font-extrabold text-gray-900">{{ $apartment->title }}</h1>
                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-lg text-sm font-bold">
                        ⭐ {{ $apartment->averageRating() ?? 'Нет оценок' }}
                    </span>
                </div>
                <span class="bg-blue-50 text-blue-600 text-sm font-semibold px-3 py-1 rounded-full">
                    {{ $apartment->rooms }} комн.
                </span>
            </div>

            {{-- Кнопки "Поделиться" --}}
            <div class="flex items-center gap-2 mt-6">
                <span class="text-sm text-gray-500">Поделиться:</span>

                {{-- ВКонтакте --}}
                <a href="https://vk.com/share.php?url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($apartment->title) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center w-8 h-8 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition"
                    title="Поделиться ВКонтакте">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13.162 18.994c.609 0 .858-.406.851-.915-.031-1.917.714-2.949 2.059-1.604 1.488 1.488 1.796 2.519 3.608 2.519h3.2c.808 0 1.126-.26 1.126-.668 0-.863-1.421-2.386-2.625-3.504-1.686-1.565-1.765-1.602-.313-3.486 1.801-2.339 4.157-5.336 2.073-5.336h-3.981c-.772 0-.828.435-1.103 1.083-.995 2.347-2.886 5.387-3.604 4.922-.751-.485-.407-2.406-.35-5.261.015-.754.011-1.271-1.141-1.539-.629-.145-1.241-.205-1.809-.205-2.273 0-3.841.953-2.95 1.994 1.253 1.467 2.068 3.98 2.117 5.524.004.613-.035.93-.374.93-.654 0-2.303-2.626-3.354-4.69-.524-1.011-.835-1.179-1.651-1.179h-2.48c-.826 0-1.01.403-1.01.855 0 .898 1.985 4.774 4.747 8.503 2.349 3.171 5.077 4.035 7.524 4.035z" />
                    </svg>
                </a>

                {{-- Telegram --}}
                <a href="https://t.me/share/url?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($apartment->title) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center w-8 h-8 bg-sky-500 text-white rounded-full hover:bg-sky-600 transition"
                    title="Поделиться в Telegram">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                    </svg>
                </a>

                {{-- WhatsApp --}}
                <a href="https://wa.me/?text={{ urlencode($apartment->title . ' - ' . request()->fullUrl()) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center w-8 h-8 bg-green-500 text-white rounded-full hover:bg-green-600 transition"
                    title="Поделиться в WhatsApp">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                    </svg>
                </a>

                {{-- Одноклассники --}}
                <a href="https://connect.ok.ru/offer?url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($apartment->title) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center w-8 h-8 bg-orange-500 text-white rounded-full hover:bg-orange-600 transition"
                    title="Поделиться в Одноклассниках">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.505 17.44c1.258-.212 2.495-.754 3.592-1.62.498-.394.59-1.116.196-1.614-.394-.498-1.116-.59-1.614-.196-1.49 1.176-3.352 1.61-5.18 1.22-.634-.14-1.258.26-1.4.894-.14.634.26 1.258.894 1.4.8.177 1.61.16 2.39-.016l-.878.878c-.47.47-.47 1.23 0 1.7.47.47 1.23.47 1.7 0l1.8-1.8c.47-.47.47-1.23 0-1.7l-.1.854zM12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 5.5c1.933 0 3.5 1.567 3.5 3.5s-1.567 3.5-3.5 3.5S8.5 10.933 8.5 9s1.567-3.5 3.5-3.5zm0 7.5c2.5 0 4.8 1.2 6.2 3.1.3.4.2.9-.2 1.2-.4.3-.9.2-1.2-.2-1.1-1.5-2.9-2.4-4.8-2.4s-3.7.9-4.8 2.4c-.3.4-.8.5-1.2.2-.4-.3-.5-.8-.2-1.2C7.2 14.2 9.5 13 12 13z" />
                    </svg>
                </a>
            </div>

            <div class="flex items-center text-gray-500 mb-6 mt-4 pb-6 border-b border-gray-100">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 12.414M13.414 12.414L12 11m1.414 0L10.586 11M12 11V1l11 11H12z"></path>
                </svg>
                <span class="text-lg">{{ $apartment->address }}</span>
            </div>

            <!-- Удобства (Теги) -->
            <div class="mb-8">
                <h3 class="text-lg font-bold mb-3 text-gray-800">Что есть в квартире:</h3>
                <div class="flex flex-wrap gap-2">
                    @if($apartment->has_wifi) <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-lg text-sm border border-gray-200">📶 Wi-Fi</span> @endif
                    @if($apartment->has_tv) <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-lg text-sm border border-gray-200">📺 Телевизор</span> @endif
                    @if($apartment->has_microwave) <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-lg text-sm border border-//gray-200">🍲 Микроволновка</span> @endif
                </div>
            </div>

            <div class="prose prose-slate max-w-none">
                <h3 class="text-lg font-bold mb-3 text-gray-800">Описание</h3>
                <p class="text-gray-600 leading-relaxed">
                    {{ $apartment->description }}
                </p>
            </div>
        </div>
        <!-- СЕКЦИЯ ОТЗЫВОВ -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mt-8">
            <h3 class="text-2xl font-bold mb-6 text-gray-900">Отзывы гостей</h3>

            <!-- Список отзывов -->
            @foreach($apartment->reviews as $review)
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 relative group">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-gray-800">{{ $review->user->name }}</span>
                    <div class="flex items-center gap-2">
                        <span class="text-yellow-500 font-bold">⭐ {{ $review->rating }}</span>

                        <!-- КНОПКА УДАЛЕНИЯ (только для админа) -->
                        @if(Auth::user() && Auth::user()->isAdmin())
                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 text-xs opacity-0 group-hover:opacity-100 transition" onclick="return confirm('Удалить этот отзыв?')">
                                Удалить
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                <p class="text-gray-600 text-sm">{{ $review->comment }}</p>
            </div>
            @endforeach
            <!-- Форма добавления отзыва -->
            <div class="pt-6 border-t border-gray-100">
                <h4 class="font-bold mb-4 text-gray-800">Оставить отзыв</h4>
                <form action="{{ route('reviews.store', $apartment->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ваша оценка:</label>
                        <div class="flex items-center gap-2" id="star-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button"
                                data-value="{{ $i }}"
                                class="star-btn text-3xl text-gray-300 hover:text-yellow-400 transition-colors focus:outline-none"
                                onclick="setRating({{ $i }})">
                                ★
                                </button>
                                @endfor
                        </div>
                        <!-- Скрытое поле, которое реально отправится в контроллер -->
                        <input type="hidden" name="rating" id="rating-value" required>
                    </div>

                    <div>
                        <textarea name="comment" rows="3" class="w-full border rounded-xl p-3 text-sm focus:ring-indigo-500" placeholder="Расскажите о вашем пребывании..."></textarea>
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-indigo-700 transition">
                        Отправить отзыв
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ПРАВАЯ КОЛОНКА: Форма бронирования (STICKY) -->
    <div class="lg:col-span-1">
        <div class="sticky top-8 bg-white p-6 rounded-2xl shadow-lg border border-gray-200">
            <div class="text-center mb-6">
                <span class="text-gray-500 text-sm">Цена за сутки</span>
                <div class="text-3xl font-black text-green-600">{{ number_format($apartment->price_per_night, 0, '.', ' ') }} ₽</div>
            </div>

            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="apartment_id" value="{{ $apartment->id }}">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Дата заезда</label>
                    <input type="text" id="check_in" name="check_in" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2 border" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Дата выезда</label>
                    <input type="text" id="check_out" name="check_out" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 p-2 border" required>
                </div>

                <div id="price-display" data-price="{{ $apartment->price_per_night }}" data-blocked="{{ json_encode($blockedDates) }}" class="p-4 bg-blue-50 rounded-xl text-center hidden">
                    <span class="text-sm text-blue-600 block">Итого к оплате:</span>
                    <span id="total-amount" class="text-2xl font-bold text-blue-800">0</span> <span class="text-blue-800 font-bold">₽</span>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-md hover:shadow-lg active:scale-95">
                    Забронировать сейчас
                </button>
            </form>

            <p class="text-center text-xs text-gray-400 mt-4">
                Мгновенное подтверждение заявки
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Получаем данные из PHP (переводим массив PHP в массив JS)
        const blockedDates = JSON.parse(document.getElementById('price-display').dataset.blocked);
        const pricePerNight = document.getElementById('price-display').dataset.price;


        // 2. Настройка календаря заезда
        const checkInPicker = flatpickr("#check_in", {
            minDate: "today",
            dateFormat: "Y-m-d",
            // Блокируем даты
            // Здесь мы создаем массив всех дат из интервалов
            disable: blockedDates.flatMap(range => {
                let start = new Date(range.start);
                let end = new Date(range.end);
                let dates = [];
                for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
                    dates.push(new Date(d));
                }
                return dates;
            }),
            onChange: function() {
                calculatePrice();
            }
        });

        // 3. Настройка календаря выезда
        const checkOutPicker = flatpickr("#check_out", {
            minDate: "today",
            dateFormat: "Y-m-d",
            disable: blockedDates.flatMap(range => {
                let start = new Date(range.start);
                let end = new Date(range.end);
                let dates = [];
                for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
                    dates.push(new Date(d));
                }
                return dates;
            }),
            onChange: function() {
                calculatePrice();
            }
        });

        // 4. Функция расчета цены
        function calculatePrice() {
            const start = checkInPicker.selectedDates[0];
            const end = checkOutPicker.selectedDates[0];

            if (start && end) {
                if (end <= start) {
                    alert("Дата выезда должна быть позже даты заезда!");
                    checkOutPicker.clear();
                    document.getElementById('price-display').classList.add('hidden');
                    return;
                }

                // Считаем разницу в миллисекундах, переводим в дни
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                const total = diffDays * pricePerNight;

                document.getElementById('total-amount').innerText = total.toLocaleString();
                document.getElementById('price-display').classList.remove('hidden');
            }
        }
    });

    function setRating(value) {
        // 1. Записываем значение в скрытое поле
        document.getElementById('rating-value').value = value;

        // 2. Подсвечиваем звезды
        const stars = document.querySelectorAll('.star-btn');
        stars.forEach((star, index) => {
            if (index < value) {
                star.classList.remove('text-gray-300');
                star.classList.add('text-yellow-400');
            } else {
                star.classList.remove('text-yellow-400');
                star.classList.add('text-gray-300');
            }
        });
    }
</script>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lightbox = GLightbox({
            selector: '.glightbox', //инициализирует все ссылки с этим классом.
            touchNavigation: true, //свайпы на мобильных.
            loop: true, //зацикливание галереи.
            autoplayVideos: false,
        });
    });
</script>
@endpush
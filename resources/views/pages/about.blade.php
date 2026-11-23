@extends('layouts.app')

@section('title', 'О нас')

@section('content')
<div class="max-w-4xl mx-auto py-12">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-6">О нас</h1>

    <div class="prose prose-lg text-gray-600">
        <p>Мы — команда, которая помогает найти комфортное жилье для коротких поездок.</p>
        <p>Наши квартиры находятся в лучших районах города и оборудованы всем необходимым.</p>
    </div>

    <!-- Контейнер для карты -->
    {{-- Карта с адресами квартир --}}
    <section class="py-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Наши квартиры на карте</h2>
        <div id="map" data-apartments="{{ json_encode($apartments->map(fn($a) => [
         'address' => $a->address,
         'lat' => $a->latitude ?? 60.7200,
         'lng' => $a->longitude ?? 114.9190,
         'title' => $a->title,
         'price' => $a->price_per_night,
     ])) }}" style="width: 100%; height: 500px; border-radius: 16px;"></div>
    </section>

    @push('scripts')
    <script>
        // Данные из Laravel: массив объектов с координатами

        const apartments = JSON.parse(document.getElementById('map').dataset.apartments);

        ymaps.ready(init);

        function init() {
            var myMap = new ymaps.Map("map", {
                center: [60.72, 114.91],
                zoom: 10,
                controls: ['zoomControl', 'fullscreenControl']
            });

            // Добавляем метки для каждой квартиры
            apartments.forEach(function(apt) {
                const placemark = new ymaps.Placemark(
                    [apt.lat, apt.lng], {
                        balloonContent: `
                        <div style="font-family: Arial, sans-serif; padding: 8px;">
                            <strong style="font-size: 14px;">${apt.title}</strong><br>
                            <span style="color: #666; font-size: 12px;">${apt.address}</span><br>
                            <span style="color: #4f46e5; font-weight: bold; font-size: 14px;">
                                ${apt.price.toLocaleString()} ₽ / сутки
                            </span>
                        </div>
                    `,
                        hintContent: apt.title
                    }, {
                        preset: 'islands#redIcon'
                    }
                );

                myMap.geoObjects.add(placemark);
            });

            // Автоматически подстраиваем карту под все метки
            if (myMap.geoObjects.getBounds()) {
                myMap.setBounds(myMap.geoObjects.getBounds(), {
                    checkZoomRange: true,
                    zoomMargin: 50
                });
            }
        }
    </script>
    @endpush
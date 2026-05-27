<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
    
    @vite('resources\css\app.css')
</head>
<body>
    <div class="container">
        <h1>Парсер ООО "Монитор"</h1>

        <!-- Панель сортировки -->
        <div class="controls">
            <label for="sort-select">Сортировка:</label>
            <select id="sort-select">
                <option value="default">По умолчанию (дата загрузки)</option>
                <option value="price_asc">Цена (по возрастанию)</option>
                <option value="price_desc">Цена (по убыванию)</option>
                <option value="area_asc">Площадь (по возрастанию)</option>
                <option value="area_desc">Площадь (по убыванию)</option>
                <option value="ppm_asc">Цена за м² (по возрастанию)</option>
                <option value="ppm_desc">Цена за м² (по убыванию)</option>
            </select>
        </div>

        <!-- Контейнер для карточек -->
        <div id="cards-container" class="cards-grid">
            <!-- Карточки будут отрендерены JavaScript -->
        </div>
    </div>

    <script>
        // Пример данных, имитирующих ответ от сервера (из БД)
        // В реальном приложении эти данные загружаются через API
        const properties = [
            {
                id: 1,
                title: "Помещение 120 м² под офис",
                deal_type: "Аренда",
                property_type: "Офис",
                price: 120000,
                area: 120,
                price_per_m2: 1000,
                address: "Омск, ул. Гагарина, 14",
                district: "Центральный",
                source_name: "Avito",
                published_at: "2026-04-05",
                status: "active"
            },
            {
                id: 2,
                title: "Складской комплекс 500 м², отапливаемый",
                deal_type: "Аренда",
                property_type: "Склад",
                price: 250000,
                area: 500,
                price_per_m2: 500,
                address: "Омск, ул. 22 Декабря, 100",
                district: "Ленинский",
                source_name: "ЦИАН",
                published_at: "2026-03-22",
                status: "active"
            },
            {
                id: 3,
                title: "Торговое помещение в центре, первая линия",
                deal_type: "Продажа",
                property_type: "Торговое помещение",
                price: 8500000,
                area: 200,
                price_per_m2: 42500,
                address: "Омск, пр. Маркса, 15",
                district: "Центральный",
                source_name: "Avito",
                published_at: "2026-04-10",
                status: "active"
            },
            {
                id: 4,
                title: "Земельный участок 15 соток под застройку",
                deal_type: "Продажа",
                property_type: "Земельный участок",
                price: 3000000,
                area: 1500,
                price_per_m2: 2000,
                address: "Омск, ул. Волгоградская, 5",
                district: "Кировский",
                source_name: "Яндекс.Недвижимость",
                published_at: "2026-04-01",
                status: "active"
            },
            {
                id: 5,
                title: "Производственный цех 1000 м² с кран-балкой",
                deal_type: "Аренда",
                property_type: "Производственное помещение",
                price: 350000,
                area: 1000,
                price_per_m2: 350,
                address: "Омск, ул. Нефтезаводская, 30",
                district: "Октябрьский",
                source_name: "Avito",
                published_at: "2026-03-15",
                status: "active"
            },
            {
                id: 6,
                title: "Офис открытой планировки 80 м²",
                deal_type: "Аренда",
                property_type: "Офис",
                price: 96000,
                area: 80,
                price_per_m2: 1200,
                address: "Омск, ул. Лермонтова, 10",
                district: "Центральный",
                source_name: "ЦИАН",
                published_at: "2026-04-08",
                status: "active"
            },
            {
                id: 6,
                title: "Офис открытой планировки 80 м²",
                deal_type: "Аренда",
                property_type: "Офис",
                price: 96000,
                area: 80,
                price_per_m2: 1200,
                address: "Омск, ул. Лермонтова, 10",
                district: "Центральный",
                source_name: "ЦИАН",
                published_at: "2026-04-08",
                status: "active"
            }
        ];

        // Функция создания HTML одной карточки
        function createCard(property) {
            const dealClass = property.deal_type === 'Аренда' ? 'rent' : 'sale';
            const priceFormatted = new Intl.NumberFormat('ru-RU').format(property.price) + ' ₽';
            const areaFormatted = property.area ? property.area + ' м²' : '—';
            const ppmFormatted = property.price_per_m2 ? new Intl.NumberFormat('ru-RU').format(property.price_per_m2) + ' ₽/м²' : '—';
            const districtStr = property.district || '—';
            const source = property.source_name || '—';
            const date = property.published_at ? new Date(property.published_at).toLocaleDateString('ru-RU') : '—';

            return `
                <div class="card">
                    <div class="card-header">
                        <span class="deal-type ${dealClass}">${property.deal_type}</span>
                        <span class="property-type">${property.property_type}</span>
                    </div>
                    <div class="card-title">${escapeHTML(property.title)}</div>
                    <div class="details">
                        <div class="detail-item">
                            <span class="detail-label">Цена</span>
                            <span class="detail-value price-highlight">${priceFormatted}</span>
                            ${property.price_per_m2 ? `<span class="price-m2">${ppmFormatted}</span>` : ''}
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Площадь</span>
                            <span class="detail-value">${areaFormatted}</span>
                        </div>
                    </div>
                    <div class="address">
                        <i>📍</i> ${escapeHTML(property.address || 'Адрес не указан')}
                        <span style="margin-left: auto; font-weight: 500;">${districtStr}</span>
                    </div>
                    <div class="footer">
                        <span class="source">${source}</span>
                        <span>Опубликовано: ${date}</span>
                    </div>
                </div>
            `;
        }

        // Простейшая защита от XSS
        function escapeHTML(str) {
            return String(str).replace(/[&<>"']/g, function(match) {
                const escapeMap = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                };
                return escapeMap[match];
            });
        }

        // Рендеринг всех карточек
        function renderCards(data) {
            const container = document.getElementById('cards-container');
            if (!data || data.length === 0) {
                container.innerHTML = '<div class="empty-state">Нет объектов, соответствующих выбранным условиям.</div>';
                return;
            }
            container.innerHTML = data.map(createCard).join('');
        }

        // Сортировка данных
        function sortProperties(data, sortBy) {
            const sorted = [...data];
            switch (sortBy) {
                case 'price_asc':
                    return sorted.sort((a, b) => a.price - b.price);
                case 'price_desc':
                    return sorted.sort((a, b) => b.price - a.price);
                case 'area_asc':
                    return sorted.sort((a, b) => (a.area || 0) - (b.area || 0));
                case 'area_desc':
                    return sorted.sort((a, b) => (b.area || 0) - (a.area || 0));
                case 'ppm_asc':
                    return sorted.sort((a, b) => (a.price_per_m2 || 0) - (b.price_per_m2 || 0));
                case 'ppm_desc':
                    return sorted.sort((a, b) => (b.price_per_m2 || 0) - (a.price_per_m2 || 0));
                case 'default':
                default:
                    // по умолчанию сортируем по дате публикации (сначала новые)
                    return sorted.sort((a, b) => new Date(b.published_at || 0) - new Date(a.published_at || 0));
            }
        }

        // Обработчик изменения сортировки
        document.getElementById('sort-select').addEventListener('change', function(e) {
            const sortedData = sortProperties(properties, e.target.value);
            renderCards(sortedData);
        });

        // Первоначальный рендер
        document.addEventListener('DOMContentLoaded', function() {
            renderCards(properties);
        });
    </script>
</body>
</html>
<?php get_header(); // Подключаем шапку вашего сайта ?>

<div class="error-container">

    <div class="eye-chart">
        <div class="chart-line size-1">4</div>
        <div class="chart-line size-2">0 4</div>
        <div class="chart-line size-3">СТРАНИЦА</div>
        <div class="chart-line size-4">НЕ НАЙДЕНА</div>
        
        <div class="color-line">
            <div class="red"></div>
            <div class="green"></div>
        </div>

        <div class="chart-line size-5">НО С ВАШИМ ЗРЕНИЕМ</div>
        <div class="chart-line size-6">ВСЕ В ПОРЯДКЕ</div>
        <div class="chart-line size-7">ПРОСТО ЭТОЙ ССЫЛКИ БОЛЬШЕ НЕ СУЩЕСТВУЕТ</div>
    </div>

    <div class="cta-block" style="font-family: Arial, sans-serif; font-weight: 400; margin-top: 2rem;">
        <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">Может, вернемся на главную или попробуем поиск?</p>
        <div class="cta-links">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-block; text-decoration: none; font-size: 1rem; font-weight: 600; padding: 0.8rem 1.5rem; border-radius: 8px; background-color: #007bff; color: #ffffff; margin: 0.5rem; transition: background-color 0.3s ease, transform 0.2s ease;">На главную</a>
            <?php // get_search_form(); // Можно раскомментировать, чтобы добавить форму поиска ?>
        </div>
    </div>

</div>

<?php get_footer(); // Подключаем подвал вашего сайта ?>
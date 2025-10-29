<?php get_header(); ?>

<main-container>
    <section class="hero">
        <div class="hero-text">
            <h2>We treat your eyes with care</h2>
            <a class="cta-button">see the collection</a>
            <svg width="100" height="20" viewBox="0 0 100 20" 
                xmlns="http://www.w3.org/2000/svg" 
                style="stroke: black; stroke-width: 2; fill: none; stroke-linecap: round;">
                <path d="M0,10 L98,10 M90,2 L98,10 L90,18" />
            </svg>
        </div>
        <div class="hero-image">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/hero_img.png" alt="Hero Image">
        </div>
    </section>

    <section class="category-preview"> 
        <div class="category-item">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/woman.png" alt="Shop Women">
            <div class="text-block">shop women</div>
        </div>
        <div class="category-item">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/man.png" alt="Shop Men">
            <div class="text-block">shop men</div>
        </div>
    </section>

    <div class="section-header">
        <h2>New in stock</h2>
        <a>See the collection</a>
    </div>

    <ul class="new-product-list">
        <?php 
        // Стандартный цикл WordPress для вывода постов на главной странице
        if ( have_posts() ) : 
            while ( have_posts() ) : the_post(); 
        ?>

                <li class="product-card">
                    
                    <?php if(has_post_thumbnail()) : // Проверяем, есть ли миниатюра ?>
                        <a href="<?php the_permalink(); // Ссылка на страницу поста/товара ?>">
                            <?php 
                                // Выводим миниатюру. 'full' можно заменить на 'medium', 'large' или собственный размер
                                the_post_thumbnail('full', array( 
                                    // Добавляем JS для смены изображения при наведении, если нужно
                                    // 'onmouseover' => "this.src='" . esc_url(get_the_post_thumbnail_url(null, 'medium')) . "'", // Пример: меняем на средний размер при наведении
                                    // 'onmouseout'  => "this.src='" . esc_url(get_the_post_thumbnail_url(null, 'full')) . "'"
                                )); 
                            ?>
                        </a>
                    <?php else: // Если миниатюры нет, можно вывести заглушку ?>
                        <a href="<?php the_permalink(); ?>">
                           <img src="<?php echo get_template_directory_uri(); ?>/imgs/placeholder.png" alt="<?php the_title_attribute(); // Используем заголовок как alt текст ?>">
                        </a>
                    <?php endif; ?>

                    <div class="product-info">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); // Выводим заголовок поста ?></a></h3>
                        
                        <?php the_excerpt(); // Выводим краткое описание (цитату) поста ?>

                        </div>
                </li>

        <?php 
            endwhile; 
        else : 
            // Сообщение, если постов нет
        ?>
            <p><?php esc_html_e( 'Sorry, no posts matched your criteria.', 'ваше-имя-темы' ); ?></p>
        <?php endif; ?>
    </ul>
    <section class="showcase">
        <div class="showcase-image">
             <img src="<?php echo get_template_directory_uri(); ?>/imgs/Mitchel.png" alt="Mitchel Glasses">
        </div>
        <div class="product-info">
            <p>TIJN</p>
            <h2>Mitchel</h2>
            <p>All-time classic round shape</p>
            <a>ship this model</a>
        </div>
    </section>

    <div class="section-header">
        <h2>Bestsellers</h2>
        <a>See the collection</a>
    </div>

    <ul class="new-product-list">
        <li class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/glasses/Saskia.png"
            onmouseover="this.src='<?php echo get_template_directory_uri(); ?>/imgs/glasses/Saskia_front.png'" 
            onmouseout="this.src='<?php echo get_template_directory_uri(); ?>/imgs/glasses/Saskia.png'" alt="Saskia">
            <div class="product-info">
                <h3>Saskia</h3>
                <p>$115</p>
            </div>
        </li>
        <li class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/glasses/Cynthia.png"
            onmouseover="this.src='<?php echo get_template_directory_uri(); ?>/imgs/glasses/Cynthia_front.png'" 
            onmouseout="this.src='<?php echo get_template_directory_uri(); ?>/imgs/glasses/Cynthia.png'" alt="Cynthia">
            <div class="product-info">
                <h3>Cynthia</h3>
                <p>2 colours</p>
                <p>$95</p>
            </div>
        </li>
        <li class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/glasses/Eimear.png"
            onmouseover="this.src='<?php echo get_template_directory_uri(); ?>/imgs/glasses/Eimear_front.png'" 
            onmouseout="this.src='<?php echo get_template_directory_uri(); ?>/imgs/glasses/Eimear.png'" alt="Eimear">
            <div class="product-info">
                <h3>Eimear</h3>
                <p>2 colours</p>
                <p>$105</p>
            </div>
        </li>
    </ul>

    <section class="category-preview"> 
        <div class="category-item">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/woman_sight.png" alt="Glasses for sight - women">
            <div class="text-block">for sight</div>
        </div>
        <div class="category-item">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/man_sight.png" alt="Glasses for sight - men">
            </div>
    </section>
    
    <div class="section-header">
        <h2>Our brands</h2>
        <a>see more</a>
    </div>
    
    <img class="brands-img" src="<?php echo get_template_directory_uri(); ?>/imgs/brands.png" alt="Brands logos">

    <section class="about-us">
        <div class="text-block">
            <h2>Who are we?</h2>
            <p>Apologies if you were looking for an ordinary optical store.
                We've hand-picked the unique brands from all over the world 
                to give you the special look for your everyday life.<br><br>
                Our glasses will have you looking great and feeling 
                better. We work with independent brands who use the
                highest-grade of materials, demonstrating detail
                and craftsmanship in every single pair. A wide 
                range of styles reflect the diversity of our clients
                and are made to suit different face shapes.</p>
        </div>
        <div class="img-block">
            <img src="<?php echo get_template_directory_uri(); ?>/imgs/us.png" alt="About us image">
        </div>
    </section>
</main-container>
    
<?php get_footer(); ?>
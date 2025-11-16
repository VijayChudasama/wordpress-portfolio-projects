<?php

/**
 * Front Page Template
 * Display Latest 3 Portfolio Projects
 */

get_header();
?>

<style>
.portfolio-section {
    max-width: 1200px;
    margin: 50px auto;
    text-align: center;
}

.portfolio-title {
    font-size: 36px;
    margin-bottom: 10px;
    font-weight: 700;
    color: #222;
}

.portfolio-subtitle {
    font-size: 20px;
    margin-bottom: 40px;
    color: #666;
}

.portfolio-wrapper {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.portfolio-card {
    width: 30%;
    min-width: 300px;
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    text-align: left;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: 0.3s ease;
}

.portfolio-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.portfolio-card img {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 15px;
}

.portfolio-card h3 {
    font-size: 22px;
    margin-bottom: 10px;
    color: #222;
}

.portfolio-card p {
    font-size: 16px;
    color: #555;
    line-height: 1.6;
}

.portfolio-card a {
    color: #222;
    text-decoration: none;
}

.portfolio-card a:hover {
    text-decoration: underline;
}
</style>

<div class="portfolio-section">

    <h1 class="portfolio-title">Welcome to My Site</h1>
    <p class="portfolio-subtitle">Latest Portfolio Projects</p>

    <?php
    // Custom Query to Fetch Latest 3 Portfolio Posts
    $portfolio_query = new WP_Query(array(
        'post_type'      => 'portfolio',
        'posts_per_page' => 3,
        'order'          => 'DESC'
    ));

    if ($portfolio_query->have_posts()) :
        echo '<div class="portfolio-wrapper">';

        while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
    ?>

    <div class="portfolio-card">

        <a href="<?php the_permalink(); ?>">
            <?php
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('medium');
                    } else {
                        echo "<img src='https://via.placeholder.com/300'>";
                    }
                    ?>
        </a>

        <h3>
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h3>

        <p><?php echo wp_trim_words(get_the_content(), 20); ?></p>

    </div>

    <?php endwhile;

        echo '</div>';

        wp_reset_postdata();

    else :
        echo "<p>No portfolio projects found.</p>";
    endif;
    ?>

</div>

<?php get_footer(); ?>
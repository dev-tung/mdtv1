<?php get_header(); ?>
<main id="main-content" class="section">
    <div class="container content-layout">
        <?php if (have_posts()) : ?>
            <div class="card-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="card">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium_large'); ?>
                        <?php endif; ?>
                        <h2 style="font-size:22px;margin-top:16px"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <?php the_excerpt(); ?>
                        <a class="card-link" href="<?php the_permalink(); ?>">Đọc bài viết</a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <h1>Tin tức</h1>
            <p>Chưa có bài viết được công bố.</p>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>

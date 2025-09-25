<?php get_header(); ?>

<div class="container my-5">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <?php
        // Get custom field values
        $designation = get_post_meta(get_the_ID(), '_team_designation', true);
        $location = get_post_meta(get_the_ID(), '_team_location', true);
        ?>

        <div class="row">
            <div class="col-md-4">
                <?php if (has_post_thumbnail()) : ?>
                    <img src="<?php the_post_thumbnail_url('large'); ?>" class="img-fluid" alt="<?php the_title(); ?>">
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <h1><?php the_title(); ?></h1>

                <?php if (!empty($designation)) : ?>
                    <p><strong>Designation:</strong> <?php echo esc_html($designation); ?></p>
                <?php endif; ?>

                <?php if (!empty($location)) : ?>
                    <p><strong>Location:</strong> <?php echo esc_html($location); ?></p>
                <?php endif; ?>

                <div class="content">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>

    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>


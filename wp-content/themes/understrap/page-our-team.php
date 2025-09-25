<?php
/* Template Name: Our Team */
get_header(); 
?>

<div class="container my-5">
    <h1 class="text-center mb-5">Our Team</h1>
    <div class="row">

        <?php
        $team_query = new WP_Query([
            'post_type' => 'teams',
            'posts_per_page' => -1
        ]);

        if ($team_query->have_posts()) :
            while ($team_query->have_posts()) : $team_query->the_post();
                $designation = get_post_meta(get_the_ID(), '_team_designation', true);
                $location = get_post_meta(get_the_ID(), '_team_location', true);
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php the_post_thumbnail_url('medium'); ?>" class="card-img-top" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php the_title(); ?></h5>
                        <?php if ($designation): ?>
                            <p><strong>Designation:</strong> <?php echo esc_html($designation); ?></p>
                        <?php endif; ?>
                        <?php if ($location): ?>
                            <p><strong>Location:</strong> <?php echo esc_html($location); ?></p>
                        <?php endif; ?>
                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">View Profile</a>
                    </div>
                </div>
            </div>
        <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p>No team members found.</p>';
        endif;
        ?>

    </div>
</div>

<?php get_footer();

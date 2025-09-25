<?php
/* Template Name: Team Page */

get_header(); ?>

<div class="container">
    <h1 class="my-5">Our Team</h1>
    <div class="row">
        <?php
        $args = array(
            'post_type'      => 'teams',
            'posts_per_page' => -1,
        );
        $team_query = new WP_Query($args);
        if ($team_query->have_posts()) :
            while ($team_query->have_posts()) : $team_query->the_post();
                $designation = get_post_meta(get_the_ID(), '_team_designation', true);
                $location    = get_post_meta(get_the_ID(), '_team_location', true);
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if (has_post_thumbnail()) : ?>
                            <img class="card-img-top" src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h4 class="card-title"><?php the_title(); ?></h4>
                            <p class="card-text"><strong>Designation:</strong> <?php echo esc_html($designation); ?></p>
                            <p class="card-text"><strong>Location:</strong> <?php echo esc_html($location); ?></p>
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

<?php get_footer(); ?>







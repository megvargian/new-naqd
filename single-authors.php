<?php
get_header();
$author_page_id = get_the_ID();
$query = new WP_Query(
    array(
        'post_type'      => 'post',
        'posts_per_page' =>  -1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        // The ACF "author" field is multi-value, so recent posts store a serialized
        // array of IDs while older ones store a single ID. Match both formats.
        'meta_query' => array(
            'relation' => 'OR',
            array(
                'key'     => 'author',
                'value'   => $author_page_id,
                'compare' => '=',
            ),
            array(
                'key'     => 'author',
                'value'   => '"' . $author_page_id . '"',
                'compare' => 'LIKE',
            ),
        )
    )
);
?>
<section class="homepage">
    <div class="container">
        <div class="row text-center pt-4">
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
    <div class="container py-5">
        <div class="row">
            <?php
                if ( $query->have_posts() ) {
                    while ( $query->have_posts() ) {
                    $query->the_post();
                    $article_id = get_the_ID();
                    $article_title = get_the_title($article_id);
                    $image_url = get_the_post_thumbnail_url($article_id);
            ?>
                <div class="col-lg-3 col-12 mb-2 px-1">
                    <a href="<?php echo get_permalink($article_id);?>" class="fade-in">
                        <img class="w-100 d-block single-article " src="<?php echo $image_url; ?>" alt="<?php echo $article_title; ?>">
                    </a>
                </div>
            <?php }
                wp_reset_postdata();
            }?>
        </div>
    </div>
</section>
<script>
    jQuery(document).ready(function($) {
    })
</script>
<?php
get_footer();
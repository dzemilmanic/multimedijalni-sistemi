<aside class="sidebar">
<?php if (!dynamic_sidebar('sidebar')) {
    get_search_form();
    echo '<h2>Poslednje objave</h2><ul>';
    wp_get_archives(array('type' => 'postbypost', 'limit' => 5));
    echo '</ul>';
} ?>
</aside>

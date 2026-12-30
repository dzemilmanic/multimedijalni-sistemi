<?php
/**
 * Kraj svake stranice: podnožje i skripte.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<footer class="podnozje">
    <div class="okvir">
        <p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

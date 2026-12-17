<?php
/**
 * Title: Blog – Query Loop
 * Slug: saas-startup-ai/blog
 * Categories: saas-startup-ai
 */
?>
<!-- wp:group {"align":"full","className":"section dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section dark"><!-- wp:paragraph {"className":"eyebrow tc"} -->
<p class="eyebrow tc">Blog</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"section-title tc"} -->
<h2 class="wp-block-heading section-title tc">Popular Blog Posts</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":10,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"blog-list"} -->
<div class="wp-block-query blog-list"><!-- wp:post-template -->
<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:group {"className":"post-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group post-meta"><!-- wp:post-date /-->

<!-- wp:post-author-name {"isLink":false,"className":"dot"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Još nema objava. Dodajte prvu u Posts → Add New.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

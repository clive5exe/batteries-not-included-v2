<?php
/**
 * v2 front page — bold editorial long-scroll. Same content as v1
 * (home page = hero, posts = sections, the-concept = a section + menu link).
 */
get_header();

$sections = array();
$home_page = get_page_by_path( 'home' );
if ( $home_page instanceof WP_Post ) {
    $sections[] = $home_page;
}
$posts = get_posts( array(
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'ASC',
) );
foreach ( $posts as $p ) {
    $sections[] = $p;
}
$concept_page = get_page_by_path( 'the-concept' );
?>

<div id="bniv2">

  <!-- FLOATING ZINE ICONS ----------------------------------- -->
  <a class="bniv2-corner bniv2-corner--tl" href="#top" aria-label="Top">
    <svg viewBox="0 0 40 56" fill="currentColor" aria-hidden="true"><path d="M23 3 7 33h12l-3 20 18-32H22z"/></svg>
  </a>

  <button class="bniv2-corner bniv2-corner--tr bniv2-burger" type="button" aria-label="Menu" aria-expanded="false">
    <svg viewBox="0 0 72 58" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M7 25C7 9 65 9 65 25Z"/>
      <path d="M7 32q29 7 58 0"/>
      <line x1="9" y1="39" x2="63" y2="39"/>
      <path d="M7 45C7 56 65 56 65 45"/>
      <circle cx="27" cy="16" r="1.6" fill="currentColor" stroke="none"/>
      <circle cx="37" cy="14" r="1.6" fill="currentColor" stroke="none"/>
      <circle cx="47" cy="16" r="1.6" fill="currentColor" stroke="none"/>
    </svg>
  </button>

  <a class="bniv2-corner bniv2-corner--bl" href="#top" aria-label="Charge">
    <svg viewBox="0 0 76 44" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round" aria-hidden="true">
      <rect x="3" y="7" width="58" height="30" rx="4"/>
      <rect x="64" y="15" width="8" height="14" rx="2" fill="currentColor" stroke="none"/>
      <path d="M36 12 26 25h8l-5 7 14-13h-9z" fill="currentColor" stroke="none"/>
    </svg>
  </a>

  <!-- BURGER MENU OVERLAY ------------------------------------ -->
  <nav class="bniv2-menu" aria-hidden="true">
    <ul class="bniv2-menu-list">
      <?php foreach ( $sections as $i => $s ) :
          $label = str_pad( $i, 2, '0', STR_PAD_LEFT ); ?>
        <li><a href="#sec-<?php echo esc_attr( $label ); ?>"><span class="num"><?php echo esc_html( $label ); ?></span><?php echo esc_html( get_the_title( $s ) ); ?></a></li>
      <?php endforeach; ?>
      <?php if ( $concept_page instanceof WP_Post ) : ?>
        <li><a href="#concept"><span class="num">*</span><?php echo esc_html( get_the_title( $concept_page ) ); ?></a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <!-- CONTENT ------------------------------------------------- -->
  <main id="top" class="bniv2-main">

    <?php foreach ( $sections as $i => $s ) :
        $label   = str_pad( $i, 2, '0', STR_PAD_LEFT );
        $is_hero = ( 0 === $i );
        $title   = get_the_title( $s );
    ?>
      <section id="sec-<?php echo esc_attr( $label ); ?>" class="bniv2-sec <?php echo $is_hero ? 'bniv2-sec--hero' : ''; ?>">
        <?php if ( $is_hero ) : ?>
          <div class="bniv2-hero-inner">
            <h1 class="bniv2-hero-title"><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?><span class="ast">*</span></h1>
            <div class="bniv2-hero-lede"><?php echo apply_filters( 'the_content', $s->post_content ); ?></div>
          </div>
        <?php else : ?>
          <div class="bniv2-sec-head">
            <span class="bniv2-num"><?php echo esc_html( $label ); ?></span>
            <h2 class="bniv2-sec-title"><?php echo esc_html( $title ); ?></h2>
          </div>
          <div class="bniv2-sec-body"><?php echo apply_filters( 'the_content', $s->post_content ); ?></div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>

    <?php if ( $concept_page instanceof WP_Post ) : ?>
      <section id="concept" class="bniv2-sec bniv2-sec--concept">
        <div class="bniv2-sec-head">
          <span class="bniv2-num">*</span>
          <h2 class="bniv2-sec-title"><?php echo esc_html( get_the_title( $concept_page ) ); ?></h2>
        </div>
        <div class="bniv2-sec-body"><?php echo apply_filters( 'the_content', $concept_page->post_content ); ?></div>
      </section>
    <?php endif; ?>

    <footer class="bniv2-footer">
      <span><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?></span>
      <span>&copy; <?php echo esc_html( date( 'Y' ) ); ?></span>
    </footer>

  </main>
</div>

<?php
get_footer();

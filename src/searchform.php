<?php

global $aemi_search_form_id;

if ( ! isset( $aemi_search_form_id ) ) {
	$aemi_search_form_id = 0;
} else {
	$aemi_search_form_id += 1;
}

$aemi_search_input_id = 'search-input-' . (int) $aemi_search_form_id;

?><form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div id="search-container">
		<label class="screen-reader-text" for="<?php echo esc_attr( $aemi_search_input_id ); ?>"><?php echo esc_html__( 'Search for &hellip;', 'aemi' ); ?></label>
		<input type="search" id="<?php echo esc_attr( $aemi_search_input_id ); ?>" class="search-input" placeholder="<?php echo esc_attr__( 'Search for &hellip;', 'aemi' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" title="<?php echo esc_attr__( 'Search for &hellip;', 'aemi' ); ?>" required/>
		<button type="submit" class="search-submit no-style" aria-label="<?php echo esc_attr__( 'Submit search', 'aemi' ); ?>">
			<span class="screen-reader-text"><?php echo esc_html__( 'Submit search', 'aemi' ); ?></span>
			<span class="search-icon" aria-hidden="true"></span>
		</button>
	</div>
</form><?php

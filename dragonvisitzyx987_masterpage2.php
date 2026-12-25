        </div>

        <div class="container">

        </div>
		
		<?php 
		if (function_exists('wp_is_block_theme') && wp_is_block_theme()) {
			block_template_part('footer');
			wp_footer();
		} else {
			get_footer();
		} 
		?>
    </body>
</html>

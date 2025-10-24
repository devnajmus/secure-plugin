<?php
global $wp;
// $data = [
// 	'name' => 'John Doe',
// 	'email' => 'johndoe@email.com',
// 	'age' => 35,
// 	'message' => 'This is my message <script>alert(1);</script>',
// 	'url' => 'javascript:javascript:alert(1)',
// 	'class' => 'full-width" Half',
// ]
?>
<!-- <div id='secure-plugin-submitted-data' class="<?php echo esc_attr($data['class']); ?>">
	<p><?php esc_html_e('Name:', 'secure-plugin'); ?> <?php echo esc_html($data['name']); ?></p>
	<p>Email: <?php echo esc_html($data['email']); ?></p>
	<p>Age: <?php echo esc_html($data['age']); ?></p>
	<p>Message: <?php echo esc_html($data['message']); ?></p>
	<a href="<?php echo esc_url($data['url']); ?>">Sayedul Sayem</a>
	<p>Message: <?php echo $data['message']; ?></p>
</div> -->
<form id="secure-plugin-form" method="post">
	<input type="text" name="name" placeholder="Your Name">
	<input type="email" name="email" placeholder="Your Email">
	<input type="number" name="age" placeholder="Your Age">
	<textarea name="message" placeholder="Write your message" rows="5" cols="30"></textarea>
	<!-- <input type="hidden" name="redirect_url" value="<?php echo home_url($wp->request); ?>"> -->
	<?php //wp_nonce_field( 'secure_form_nonce' ); ?>
	<input type="submit" name="secure_form_submit" value="Submit">
</form>
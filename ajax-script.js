jQuery( document ).ready( function ( $ ) {
	console.log( 'loaded' );
	$('#secure-plugin-form').on('submit', function(e) {
		e.preventDefault();
		const form = $(this);
		const formData = form.serialize();
		const data = {
			action: 'secure_plugin_ajax',
			nonce: securePlugin.nonce,
			form_data: formData
		}
		$.ajax({
			type: "post",
			url: securePlugin.ajax_url,
			data: data,
			dataType: "json",
			success: function (response) {
				console.log(response);
			},
			error: function (xhr, status, error) {
				console.log(xhr.responseText);
			}
		});
	});
} );
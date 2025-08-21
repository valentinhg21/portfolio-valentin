<?php require_once('layout/footer.php'); ?>
<?php wp_footer(); ?>

<?php if ( $api_whatsapp = get_field( 'api_whatsapp', 'options' ) ) : ?>
	<a  class="whatsapp-fixed" href="<?php echo esc_url($api_whatsapp);?>" title="Enviame un mensaje por whatsapp" aria-label="Enviame un mensaje por whatsapp" target="_blank">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
<?php endif; ?>
</body>
</html>
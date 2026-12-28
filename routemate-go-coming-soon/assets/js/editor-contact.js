/* Contact u editoru: prikaz forme i headera/footera. */
(function (wp) {
	var el = wp.element.createElement;

	wp.hooks.addFilter('editor.BlockEdit', 'routemate-go/preview', wp.compose.createHigherOrderComponent(function (BlockEdit) {
		return function (props) {
			var html = '';
			if (props.name === 'core/shortcode' && /contact-form-7[^\]]*RouteMate GO Contact/.test(props.attributes.text || '')) {
				html = window.rmgEditor.form;
			} else if (props.name === 'core/shortcode' && /\[rmg_app_phone\]/.test(props.attributes.text || '')) {
				html = window.rmgEditor.phone;
			} else if (props.name === 'core/html' && /^\s*<div class="rm-(header|hd|footer)/.test(String(props.attributes.content || ''))) {
				html = String(props.attributes.content);
			}
			if (!html) {
				return el(BlockEdit, props);
			}
			return el(Preview, { html: html });
		};
	}, 'withRmgPreview'));

	function Preview(p) {
		return el('div', wp.blockEditor.useBlockProps({ className: 'rm-editor-preview' }),
			el('div', { dangerouslySetInnerHTML: { __html: p.html } }));
	}
})(window.wp);

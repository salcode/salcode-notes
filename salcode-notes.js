( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var META_KEY = 'sidebar_textarea';
	var Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || wp.editPost.PluginDocumentSettingPanel;

	function SidebarTextarea() {
		var meta = wp.data.useSelect( function ( select ) {
			return select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
		}, [] );
		var editPost = wp.data.useDispatch( 'core/editor' ).editPost;

		return el(
			Panel,
			{ name: 'pst-sidebar-textarea', title: __( 'Notes' ), className: 'pst-sidebar-textarea' },
			el( wp.components.TextareaControl, {
				label: __( 'Notes' ),
				value: meta[ META_KEY ] || '',
				rows: 5,
				onChange: function ( value ) {
					var update = {};
					update[ META_KEY ] = value;
					editPost( { meta: update } );
				}
			} )
		);
	}

	wp.plugins.registerPlugin( 'pst-sidebar-textarea', { render: SidebarTextarea } );
} )( window.wp );

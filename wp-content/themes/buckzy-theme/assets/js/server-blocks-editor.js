/**
 * Editor side of the theme's server-rendered blocks (rendered by PHP; the
 * editor shows the same output as a preview):
 * - buckzy/team-members (inc/team.php): people are managed under Team Members.
 * - buckzy/newsletter-form (inc/newsletter.php): sign-ups are listed under Subscribers.
 * - buckzy/contact-form (inc/contact.php): messages are listed under Contact Messages.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var ServerSideRender = wp.serverSideRender;
	var useBlockProps = wp.blockEditor.useBlockProps;

	function register( name, settings, note ) {
		wp.blocks.registerBlockType( name, {
			apiVersion: 3,
			title: settings.title,
			description: settings.description,
			icon: settings.icon,
			category: 'widgets',
			supports: { html: false },
			attributes: settings.attributes || {},
			edit: function ( props ) {
				return el(
					'div',
					useBlockProps(),
					settings.controls ? settings.controls( props ) : null,
					el( ServerSideRender, { block: name, attributes: props.attributes } ),
					el( 'p', { style: { margin: '8px 0 0', fontSize: '12px', opacity: 0.7 } }, note )
				);
			},
			save: function () {
				return null;
			},
		} );
	}

	register(
		'buckzy/team-members',
		{
			title: __( 'Buckzy team members', 'buckzy' ),
			description: __( 'Leadership team cards. Add, edit, reorder or delete people under Team Members in the dashboard.', 'buckzy' ),
			icon: 'groups',
		},
		__( 'Team members are managed under Team Members in the dashboard.', 'buckzy' )
	);

	register(
		'buckzy/newsletter-form',
		{
			title: __( 'Buckzy newsletter form', 'buckzy' ),
			description: __( 'Email field and Subscribe button. Sign-ups are listed under Subscribers in the dashboard.', 'buckzy' ),
			icon: 'email-alt',
		},
		__( 'Sign-ups are listed under Subscribers in the dashboard.', 'buckzy' )
	);

	register(
		'buckzy/contact-form',
		{
			title: __( 'Buckzy contact form', 'buckzy' ),
			description: __( 'Contact Us / Contact Sales form card. Messages are saved under Contact Messages and emailed to the addresses in Settings > Contact form.', 'buckzy' ),
			icon: 'email',
			attributes: { variant: { type: 'string', default: 'contact' } },
			controls: function ( props ) {
				return el(
					wp.blockEditor.InspectorControls,
					null,
					el(
						wp.components.PanelBody,
						{ title: __( 'Form', 'buckzy' ) },
						el( wp.components.SelectControl, {
							label: __( 'Form type', 'buckzy' ),
							value: props.attributes.variant,
							options: [
								{ label: __( 'Contact Us', 'buckzy' ), value: 'contact' },
								{ label: __( 'Contact Sales', 'buckzy' ), value: 'sales' },
							],
							onChange: function ( value ) {
								props.setAttributes( { variant: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				);
			},
		},
		__( 'Messages are listed under Contact Messages; recipients and dropdown options are in Settings > Contact form.', 'buckzy' )
	);

	register(
		'buckzy/developers-popup',
		{
			title: __( 'Buckzy developer information popup', 'buckzy' ),
			description: __( 'Developer Information popup form. Opens from any link to #developer-information. Submissions are saved under Developer Requests.', 'buckzy' ),
			icon: 'editor-code',
			attributes: {
				heading: { type: 'string', default: 'Developer' },
				headingAccent: { type: 'string', default: 'Information' },
				submitLabel: { type: 'string', default: 'Submit Details' },
			},
			controls: function ( props ) {
				function text( label, key ) {
					return el( wp.components.TextControl, {
						label: label,
						value: props.attributes[ key ],
						onChange: function ( value ) {
							var change = {};
							change[ key ] = value;
							props.setAttributes( change );
						},
						__nextHasNoMarginBottom: true,
					} );
				}
				return el(
					wp.blockEditor.InspectorControls,
					null,
					el(
						wp.components.PanelBody,
						{ title: __( 'Popup text', 'buckzy' ) },
						text( __( 'Heading', 'buckzy' ), 'heading' ),
						text( __( 'Heading (lighter blue part)', 'buckzy' ), 'headingAccent' ),
						text( __( 'Button label', 'buckzy' ), 'submitLabel' )
					)
				);
			},
		},
		__( 'Open it with a link to #developer-information. Submissions are listed under Developer Requests.', 'buckzy' )
	);
} )( window.wp );

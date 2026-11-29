( function ( atomic, React ) {
	'use strict';

	const { editorControls, editorEditingPanel, editorProps, schema, ui } = atomic;
	const { createControl, useBoundProp } = editorControls;
	const { createPropUtils, stringPropTypeUtil } = editorProps;
	const { createElement: el, useId, useState } = React;
	const text = stringPropTypeUtil.schema.nullish();
	const row = createPropUtils( 'llq-specification-row', schema.z.strictObject( {
		group: text,
		parameter: text,
		value: text,
	} ) );
	const rows = createPropUtils( 'llq-specification-row-array', schema.z.array( row.schema ) );

	const RowsControl = createControl( ( { fields, rowLabel, addLabel, upLabel, downLabel, removeLabel, initial } ) => {
		const { value, setValue, disabled } = useBoundProp( rows );
		const [ openIndex, setOpenIndex ] = useState( -1 );
		const editorId = useId();
		const items = value ?? [];

		function changeField( index, key, textValue ) {
			const updated = items.map( ( item, itemIndex ) => itemIndex === index
				? row.create( { ...item.value, [ key ]: stringPropTypeUtil.create( textValue ) } )
				: item
			);
			setValue( updated );
		}

		function addRow() {
			setValue( [ ...items, initial ] );
			setOpenIndex( items.length );
		}

		function moveRow( index, direction ) {
			const destination = index + direction;
			const updated = items.slice();
			[ updated[ index ], updated[ destination ] ] = [ updated[ destination ], updated[ index ] ];
			setValue( updated );
			setOpenIndex( destination );
		}

		function removeRow( index ) {
			setValue( items.filter( ( item, itemIndex ) => itemIndex !== index ) );
			setOpenIndex( -1 );
		}

		return el( ui.Stack, { spacing: 1 },
			...items.map( ( item, index ) => {
				const label = stringPropTypeUtil.extract( item.value.parameter ) || rowLabel;
				const id = editorId + '-row-' + index;
				const open = index === openIndex;
				const keyProps = { size: 'small', type: 'button' };
				return el( ui.Stack, { key: index, spacing: 0.75 },
					el( ui.Button, {
						...keyProps,
						variant: 'outlined',
						'aria-expanded': open,
						'aria-controls': id,
						sx: { justifyContent: 'flex-start', textAlign: 'start', overflowWrap: 'anywhere' },
						onClick: () => setOpenIndex( open ? -1 : index ),
					}, ( index + 1 ) + '. ' + label ),
					open && el( ui.Stack, { id, spacing: 1 },
						...Object.entries( fields ).map( ( [ key, fieldLabel ] ) =>
							el( ui.TextField, {
								key,
								fullWidth: true,
								size: 'tiny',
								label: fieldLabel,
								value: stringPropTypeUtil.extract( item.value[ key ] ) ?? '',
								disabled,
								onChange: ( event ) => changeField( index, key, event.target.value ),
							} )
						),
						el( ui.Stack, { direction: 'row', spacing: 0.5 },
							el( ui.Button, { ...keyProps, disabled: disabled || index === 0, onClick: () => moveRow( index, -1 ) }, upLabel ),
							el( ui.Button, { ...keyProps, disabled: disabled || index === items.length - 1, onClick: () => moveRow( index, 1 ) }, downLabel ),
							el( ui.Button, { ...keyProps, disabled, onClick: () => removeRow( index ) }, removeLabel )
						)
					)
				);
			} ),
			el( ui.Button, { type: 'button', size: 'small', variant: 'outlined', disabled, onClick: addRow }, addLabel )
		);
	} );

	editorEditingPanel.controlsRegistry.register( 'llq-specification-rows', RowsControl, 'full', rows );
}( window.elementorV2, window.React ) );

<?php

namespace Elementor\Modules\AtomicWidgets\Elements\Atomic_Specifications;

use Elementor\Modules\AtomicWidgets\PropTypes\Base\Object_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Primitives\String_Prop_Type;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specification_Row_Prop_Type extends Object_Prop_Type {
	public static function get_key(): string {
		return 'llq-specification-row';
	}

	protected function define_shape(): array {
		return [
			'group' => String_Prop_Type::make(),
			'parameter' => String_Prop_Type::make(),
			'value' => String_Prop_Type::make(),
		];
	}

	public function sanitize_value( $value ) {
		return parent::sanitize_value( array_intersect_key( $value, $this->get_shape() ) );
	}

	public static function row( string $parameter, string $value, string $group = '' ): array {
		return static::generate( [
			'group' => String_Prop_Type::generate( $group ),
			'parameter' => String_Prop_Type::generate( $parameter ),
			'value' => String_Prop_Type::generate( $value ),
		] );
	}
}

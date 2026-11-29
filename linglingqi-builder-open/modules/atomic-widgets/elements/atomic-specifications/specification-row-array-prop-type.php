<?php

namespace Elementor\Modules\AtomicWidgets\Elements\Atomic_Specifications;

use Elementor\Modules\AtomicWidgets\PropTypes\Base\Array_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Contracts\Prop_Type;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specification_Row_Array_Prop_Type extends Array_Prop_Type {
	public static function get_key(): string {
		return 'llq-specification-row-array';
	}

	protected function define_item_type(): Prop_Type {
		return Specification_Row_Prop_Type::make();
	}

	public function should_persist( $value ): bool {
		// An explicitly empty list must remain empty after saving.
		return is_array( $value['value'] ?? null );
	}
}

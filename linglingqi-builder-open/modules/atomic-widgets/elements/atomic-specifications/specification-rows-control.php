<?php

namespace Elementor\Modules\AtomicWidgets\Elements\Atomic_Specifications;

use Elementor\Modules\AtomicWidgets\Controls\Base\Atomic_Control_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Specification_Rows_Control extends Atomic_Control_Base {
	public function get_type(): string {
		return 'llq-specification-rows';
	}

	public function get_props(): array {
		return [
			'fields' => [
				'group' => __( '分组标题（在本行前开始新组，可留空）', 'elementor' ),
				'parameter' => __( '参数名称', 'elementor' ),
				'value' => __( '规格值', 'elementor' ),
			],
			'rowLabel' => __( '参数行', 'elementor' ),
			'addLabel' => __( '添加参数行', 'elementor' ),
			'upLabel' => __( '上移', 'elementor' ),
			'downLabel' => __( '下移', 'elementor' ),
			'removeLabel' => __( '删除', 'elementor' ),
			'initial' => Specification_Row_Prop_Type::row( __( '新参数', 'elementor' ), '' ),
		];
	}
}

<?php

namespace Elementor\Modules\AtomicWidgets\Elements\Atomic_Specifications;

use Elementor\Modules\AtomicWidgets\Controls\Section;
use Elementor\Modules\AtomicWidgets\Controls\Types\Text_Control;
use Elementor\Modules\AtomicWidgets\Elements\Base\Atomic_Widget_Base;
use Elementor\Modules\AtomicWidgets\Elements\Base\Has_Template;
use Elementor\Modules\AtomicWidgets\PropTypes\Attributes_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Classes_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Primitives\String_Prop_Type;
use Elementor\Modules\Components\PropTypes\Overridable_Prop_Type;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Atomic_Specifications extends Atomic_Widget_Base {
	use Has_Template;

	public static $widget_description = 'A two-column table for product specifications and grouped parameters.';

	public static function get_element_type(): string {
		return 'e-specifications';
	}

	public function get_title() {
		return esc_html__( '原子规格表', 'elementor' );
	}

	public function get_keywords() {
		return [ 'atomic', 'specifications', 'specs', 'table', '产品', '规格', '参数', '表格' ];
	}

	public function get_icon() {
		return 'eicon-table';
	}

	protected static function define_props_schema(): array {
		return [
			'classes' => Classes_Prop_Type::make()->default( [] ),
			'caption' => String_Prop_Type::make(),
			'parameter-heading' => String_Prop_Type::make()->default( __( '参数', 'elementor' ) ),
			'value-heading' => String_Prop_Type::make()->default( __( '规格值', 'elementor' ) ),
			'rows' => Specification_Row_Array_Prop_Type::make()->default( [
				Specification_Row_Prop_Type::row( __( '型号', 'elementor' ), 'PX-25A', __( '产品信息', 'elementor' ) ),
				Specification_Row_Prop_Type::row( __( '工作温度', 'elementor' ), '5–65 °C' ),
			] ),
			'attributes' => Attributes_Prop_Type::make()->meta( Overridable_Prop_Type::ignore() ),
		];
	}

	protected function define_atomic_controls(): array {
		return [
			Section::make()
				->set_id( 'settings' )
				->set_label( __( '规格表内容', 'elementor' ) )
				->set_items( [
					Text_Control::bind_to( 'caption' )->set_label( __( '表格标题（可选）', 'elementor' ) ),
					Text_Control::bind_to( 'parameter-heading' )->set_label( __( '参数列标题', 'elementor' ) ),
					Text_Control::bind_to( 'value-heading' )->set_label( __( '规格值列标题', 'elementor' ) ),
					Specification_Rows_Control::bind_to( 'rows' )->set_label( __( '参数行', 'elementor' ) ),
					Text_Control::bind_to( '_cssid' )
						->set_label( __( 'ID', 'elementor' ) )
						->set_meta( $this->get_css_id_control_meta() ),
				] ),
		];
	}

	public static function register_frontend_styles(): void {
		wp_register_style(
			'linglingqi-atomic-specifications',
			ELEMENTOR_ASSETS_URL . 'css/linglingqi-atomic-specifications.css',
			[],
			ELEMENTOR_VERSION
		);
	}

	public function get_style_depends(): array {
		return [ 'linglingqi-atomic-specifications' ];
	}

	public static function enqueue_editor_assets(): void {
		$suffix = Utils::is_script_debug() ? '' : '.min';

		wp_enqueue_script(
			'linglingqi-atomic-specifications',
			ELEMENTOR_ASSETS_URL . "js/linglingqi-atomic-specifications{$suffix}.js",
			[ 'elementor-v2-editor-editing-panel' ],
			ELEMENTOR_VERSION,
			true
		);
	}

	protected function get_templates(): array {
		return [
			'elementor/elements/atomic-specifications' => __DIR__ . '/atomic-specifications.html.twig',
		];
	}
}

<?php
/**
 * Kses
 *
 * @package yStandard_blocks
 * @author  yosiakatsuki
 * @license GPL-2.0+
 */

namespace ystandard_blocks;

defined( 'ABSPATH' ) || die();

/**
 * Class Kses
 *
 * @package ystandard_blocks
 */
class Kses {

	/**
	 * Kses constructor.
	 */
	public function __construct() {
		add_filter( 'safe_style_css', [ $this, 'safe_style_css' ] );
	}

	/**
	 * List of allowed CSS attributes.
	 *
	 * @param string[] $attr Attr.
	 *
	 * @return string[]
	 */
	public function safe_style_css( $attr ) {
		$attr[] = 'opacity';

		return $attr;
	}

	/**
	 * アイコン用SVGで許可するタグと属性
	 *
	 * 同梱アイコン（Feather・Simple Icons）で使われているタグと属性を許可する.
	 *
	 * @return array
	 */
	public static function get_svg_allowed_html() {
		$shape_attributes = [
			'class'             => true,
			'd'                 => true,
			'points'            => true,
			'cx'                => true,
			'cy'                => true,
			'r'                 => true,
			'rx'                => true,
			'ry'                => true,
			'x'                 => true,
			'y'                 => true,
			'x1'                => true,
			'y1'                => true,
			'x2'                => true,
			'y2'                => true,
			'width'             => true,
			'height'            => true,
			'transform'         => true,
			'fill'              => true,
			'fill-rule'         => true,
			'clip-rule'         => true,
			'stroke'            => true,
			'stroke-width'      => true,
			'stroke-linecap'    => true,
			'stroke-linejoin'   => true,
			'stroke-miterlimit' => true,
		];

		return [
			'svg'      => array_merge(
				$shape_attributes,
				[
					'xmlns'       => true,
					'viewbox'     => true,
					'role'        => true,
					'aria-hidden' => true,
					'aria-label'  => true,
					'focusable'   => true,
				]
			),
			'g'        => $shape_attributes,
			'path'     => $shape_attributes,
			'circle'   => $shape_attributes,
			'line'     => $shape_attributes,
			'polyline' => $shape_attributes,
			'polygon'  => $shape_attributes,
			'rect'     => $shape_attributes,
			'ellipse'  => $shape_attributes,
			'title'    => [],
		];
	}
}

new Kses();

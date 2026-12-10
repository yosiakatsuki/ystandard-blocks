<?php
/**
 * 出力のエスケープとサニタイズ
 *
 * @package ystandard_blocks
 */

class Security_Escape_Test extends WP_UnitTestCase {

	/**
	 * 属性から抜け出すための文字列
	 */
	const ATTR_BREAKOUT = '" onmouseover="alert(1)';

	/**
	 * カード：URLが不正なときのテキストリンクで、属性とURLがエスケープされるか
	 */
	public function test_card_text_link_is_escaped() {
		$card   = new \ystandard_blocks\Card_Block();
		$output = $card->render(
			[
				'url'        => 'javascript:alert(1)' . self::ATTR_BREAKOUT,
				'className'  => 'my-card' . self::ATTR_BREAKOUT,
				'linkTarget' => '_blank' . self::ATTR_BREAKOUT,
				'rel'        => 'noopener' . self::ATTR_BREAKOUT,
			]
		);

		$this->assertStringContainsString( 'ystdb-card__text-link', $output );
		$this->assertStringNotContainsString( '" onmouseover="', $output );
		$this->assertStringNotContainsString( 'href="javascript:', $output );
	}

	/**
	 * カード：投稿へのリンクで、target・rel がエスケープされるか
	 */
	public function test_card_link_attributes_are_escaped() {
		$post_id = self::factory()->post->create( [ 'post_title' => 'カードのテスト' ] );
		$card    = new \ystandard_blocks\Card_Block();
		$output  = $card->render(
			[
				'url'        => get_permalink( $post_id ),
				'linkTarget' => '_blank' . self::ATTR_BREAKOUT,
				'rel'        => 'noopener' . self::ATTR_BREAKOUT,
			]
		);

		$this->assertStringContainsString( 'ystdb-card__link', $output );
		$this->assertStringContainsString( 'target="_blank&quot; onmouseover=&quot;alert(1)"', $output );
		$this->assertStringContainsString( 'rel="noopener&quot; onmouseover=&quot;alert(1)"', $output );
		$this->assertStringNotContainsString( '" onmouseover="', $output );
	}

	/**
	 * 条件付きグループ：追加CSSクラスがエスケープされるか
	 */
	public function test_conditional_group_class_name_is_escaped() {
		$block  = new \ystandard_blocks\Conditional_Group_Block_Block();
		$output = $block->render(
			[ 'className' => 'my-group' . self::ATTR_BREAKOUT ],
			'<p>content</p>'
		);

		$this->assertStringContainsString( 'ystdb-conditional-group', $output );
		$this->assertStringContainsString( '<p>content</p>', $output );
		$this->assertStringNotContainsString( '" onmouseover="', $output );
	}

	/**
	 * アイコン用SVGの許可リストで、アイコンは残り、スクリプトは取り除かれるか
	 */
	public function test_svg_allowed_html() {
		$icon   = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="feather"><polyline points="22 12 18 12"></polyline><circle cx="12" cy="12" r="10"></circle></svg>';
		$output = wp_kses( $icon, \ystandard_blocks\Kses::get_svg_allowed_html() );

		$this->assertStringContainsString( '<polyline points="22 12 18 12">', $output );
		$this->assertStringContainsString( '<circle cx="12" cy="12" r="10">', $output );
		$this->assertMatchesRegularExpression( '/viewbox="0 0 24 24"/i', $output );

		$malicious = '<svg onload="alert(1)"><script>alert(1)</script><path d="M0 0" onclick="alert(1)"></path></svg>';
		$output    = wp_kses( $malicious, \ystandard_blocks\Kses::get_svg_allowed_html() );

		$this->assertStringNotContainsString( 'onload', $output );
		$this->assertStringNotContainsString( 'onclick', $output );
		$this->assertStringNotContainsString( '<script', $output );
		$this->assertStringContainsString( '<path d="M0 0">', $output );
	}

	/**
	 * 設定値のサニタイズで、タグが取り除かれ、CSSの値や型は残るか
	 */
	public function test_sanitize_option_value() {
		$value = [
			'buttons' => [
				[
					'enable'    => true,
					'style'     => [
						'background'                   => 'linear-gradient(transparent 75%, rgba(218,98,114, 0.3) 75%)',
						'@markerOpacity'               => 60,
						'color</style><script>x</script>' => 'red',
					],
					'customCss' => ".a > .b {\n\tcolor: red;\n}</style><script>alert(1)</script>",
				],
			],
		];
		$result = \ystandard_blocks\Utility::sanitize_option_value( $value );
		$button = $result['buttons'][0];

		$this->assertTrue( $button['enable'] );
		$this->assertSame( 60, $button['style']['@markerOpacity'] );
		$this->assertSame( 'linear-gradient(transparent 75%, rgba(218,98,114, 0.3) 75%)', $button['style']['background'] );
		$this->assertArrayHasKey( 'color', $button['style'] );
		$this->assertSame( ".a > .b {\n\tcolor: red;\n}", $button['customCss'] );
		$this->assertNull( \ystandard_blocks\Utility::sanitize_option_value( new stdClass() ) );
	}
}

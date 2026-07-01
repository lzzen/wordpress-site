<?php
/**
 * Relay featured card partial.
 *
 * @package Lzzen_Relay
 *
 * @var array<string, mixed> $record Relay record.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$record    = $args['record'] ?? array();
$pass_rate = lzzen_relay_pass_rate( $record );
$trend_dir = $record['trend_dir'] ?? '';
$trend_sym = 'up' === $trend_dir ? '↑' : ( 'down' === $trend_dir ? '↓' : '→' );
?>
<article class="relay-card" data-testid="relay-card" data-relay-slug="<?php echo esc_attr( $record['slug'] ?? '' ); ?>">
	<div class="relay-card__score-block">
		<span class="score-chip score-chip--<?php echo esc_attr( lzzen_relay_grade_tone( $record['grade'] ?? '' ) ); ?>">
			<strong><?php echo esc_html( (string) ( $record['score'] ?? 0 ) ); ?></strong>
		</span>
		<span class="grade-chip grade-chip--<?php echo esc_attr( lzzen_relay_grade_tone( $record['grade'] ?? '' ) ); ?>">
			<?php echo esc_html( $record['grade'] ?? '—' ); ?>
		</span>
	</div>

	<div class="relay-card__main">
		<h3 class="relay-card__title">
			<a href="<?php echo esc_url( $record['detail_url'] ?? '#' ); ?>">
				<?php echo esc_html( $record['title'] ?? '' ); ?>
			</a>
			<?php if ( ! empty( $record['certified'] ) ) : ?>
				<span class="relay-badge relay-badge--cert">认证</span>
			<?php endif; ?>
		</h3>

		<div class="relay-card__protocols">
			<?php foreach ( (array) ( $record['protocols'] ?? array() ) as $protocol ) : ?>
				<span class="protocol-tag protocol-tag--<?php echo esc_attr( strtolower( $protocol ) ); ?>">
					<?php echo esc_html( lzzen_relay_protocol_label( $protocol ) ); ?>
				</span>
			<?php endforeach; ?>
		</div>

		<div class="relay-card__metrics">
			<span class="metric-item">
				<span class="metric-item__label">通过率</span>
				<strong class="metric-item__value"><?php echo esc_html( (string) $pass_rate ); ?>%</strong>
			</span>
			<span class="metric-item">
				<span class="metric-item__label">检测</span>
				<strong class="metric-item__value"><?php echo esc_html( (string) ( $record['total_checks'] ?? 0 ) ); ?></strong>
			</span>
			<span class="metric-item">
				<span class="metric-item__label">趋势</span>
				<strong class="metric-item__value"><?php echo esc_html( $trend_sym . ' ' . abs( (float) ( $record['trend'] ?? 0 ) ) ); ?></strong>
			</span>
			<span class="metric-item">
				<span class="metric-item__label">推荐</span>
				<strong class="metric-item__value"><?php echo esc_html( $record['recommendation'] ?? '—' ); ?></strong>
			</span>
		</div>
	</div>

	<div class="relay-card__actions">
		<a class="relay-link" href="<?php echo esc_url( $record['detail_url'] ?? '#' ); ?>">测评报告</a>
		<?php if ( ! empty( $record['url'] ) ) : ?>
			<a class="relay-link relay-link--primary" href="<?php echo esc_url( $record['url'] ); ?>" target="_blank" rel="noopener noreferrer">访问站点</a>
		<?php endif; ?>
	</div>
</article>

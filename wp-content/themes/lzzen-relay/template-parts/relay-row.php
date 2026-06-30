<?php
/**
 * Relay ranking table row.
 *
 * @package Lzzen_Relay
 *
 * @var array<string, mixed> $record Relay record.
 * @var int                  $rank   Display rank.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$record    = $args['record'] ?? array();
$rank      = (int) ( $args['rank'] ?? 0 );
$pass_rate = lzzen_relay_pass_rate( $record );
$check_sum = (int) ( $record['pass_count'] ?? 0 ) + (int) ( $record['edge_count'] ?? 0 ) + (int) ( $record['fail_count'] ?? 0 );
$trend_dir = $record['trend_dir'] ?? '';
$trend_sym = 'up' === $trend_dir ? '↑' : ( 'down' === $trend_dir ? '↓' : '→' );
$trend_cls = 'up' === $trend_dir ? 'trend--up' : ( 'down' === $trend_dir ? 'trend--down' : 'trend--flat' );
?>
<tr class="relay-row" data-testid="relay-row" data-relay-slug="<?php echo esc_attr( $record['slug'] ?? '' ); ?>">
	<td class="relay-row__rank">
		<span class="rank-badge rank-badge--<?php echo esc_attr( $rank <= 3 ? (string) $rank : 'default' ); ?>">
			<?php echo esc_html( (string) $rank ); ?>
		</span>
	</td>
	<td class="relay-row__site">
		<div class="relay-row__site-main">
			<a class="relay-row__title" href="<?php echo esc_url( $record['detail_url'] ?? '#' ); ?>">
				<?php echo esc_html( $record['title'] ?? '' ); ?>
			</a>
			<?php if ( ! empty( $record['warning'] ) ) : ?>
				<span class="relay-badge relay-badge--warn"><?php echo esc_html( $record['warning'] ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $record['certified'] ) ) : ?>
				<span class="relay-badge relay-badge--cert">认证</span>
			<?php endif; ?>
		</div>
		<p class="relay-row__recommend"><?php echo esc_html( $record['recommendation'] ?? '' ); ?></p>
	</td>
	<td class="relay-row__score">
		<span class="score-chip score-chip--<?php echo esc_attr( lzzen_relay_grade_tone( $record['grade'] ?? '' ) ); ?>">
			<strong><?php echo esc_html( (string) ( $record['score'] ?? 0 ) ); ?></strong>
		</span>
		<span class="grade-chip grade-chip--<?php echo esc_attr( lzzen_relay_grade_tone( $record['grade'] ?? '' ) ); ?>">
			<?php echo esc_html( $record['grade'] ?? '—' ); ?>
		</span>
	</td>
	<td class="relay-row__protocols">
		<?php foreach ( (array) ( $record['protocols'] ?? array() ) as $protocol ) : ?>
			<span class="protocol-tag protocol-tag--<?php echo esc_attr( strtolower( $protocol ) ); ?>">
				<?php echo esc_html( lzzen_relay_protocol_label( $protocol ) ); ?>
			</span>
		<?php endforeach; ?>
	</td>
	<td class="relay-row__passrate">
		<div class="passrate-bar" aria-label="通过率 <?php echo esc_attr( (string) $pass_rate ); ?>%">
			<?php if ( $check_sum > 0 ) : ?>
				<span class="passrate-bar__seg passrate-bar__seg--pass" style="width: <?php echo esc_attr( (string) round( ( (int) ( $record['pass_count'] ?? 0 ) / $check_sum ) * 100, 1 ) ); ?>%"></span>
				<span class="passrate-bar__seg passrate-bar__seg--edge" style="width: <?php echo esc_attr( (string) round( ( (int) ( $record['edge_count'] ?? 0 ) / $check_sum ) * 100, 1 ) ); ?>%"></span>
				<span class="passrate-bar__seg passrate-bar__seg--fail" style="width: <?php echo esc_attr( (string) round( ( (int) ( $record['fail_count'] ?? 0 ) / $check_sum ) * 100, 1 ) ); ?>%"></span>
			<?php endif; ?>
		</div>
		<span class="passrate-label"><?php echo esc_html( (string) $pass_rate ); ?>%</span>
		<span class="relay-row__counts">
			<span class="stat stat--pass"><?php echo esc_html( (string) ( $record['pass_count'] ?? 0 ) ); ?></span>
			<span class="stat stat--edge"><?php echo esc_html( (string) ( $record['edge_count'] ?? 0 ) ); ?></span>
			<span class="stat stat--fail"><?php echo esc_html( (string) ( $record['fail_count'] ?? 0 ) ); ?></span>
		</span>
	</td>
	<td class="relay-row__checks">
		<span class="data-num"><?php echo esc_html( (string) ( $record['total_checks'] ?? 0 ) ); ?></span>
		<span class="data-sub">窗口 <?php echo esc_html( (string) ( $record['window_checks'] ?? 0 ) ); ?></span>
	</td>
	<td class="relay-row__trend">
		<span class="trend-indicator <?php echo esc_attr( $trend_cls ); ?>">
			<?php echo esc_html( $trend_sym ); ?> <?php echo esc_html( (string) abs( (float) ( $record['trend'] ?? 0 ) ) ); ?>
		</span>
	</td>
	<td class="relay-row__time">
		<?php echo esc_html( lzzen_relay_relative_time( $record['last_check'] ?? '' ) ); ?>
	</td>
	<td class="relay-row__actions">
		<a class="relay-link" href="<?php echo esc_url( $record['detail_url'] ?? '#' ); ?>">测评</a>
		<?php if ( ! empty( $record['url'] ) ) : ?>
			<a class="relay-link relay-link--primary" href="<?php echo esc_url( $record['url'] ); ?>" target="_blank" rel="noopener noreferrer">访问</a>
		<?php endif; ?>
	</td>
</tr>

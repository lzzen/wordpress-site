<?php
/**
 * Relay listing page (/relays and front page).
 *
 * @package Lzzen_Relay
 */

get_header();

$records   = lzzen_relay_get_all_records();
$certified = array_values( array_filter( $records, static fn( $item ) => ! empty( $item['certified'] ) ) );
$stats     = lzzen_relay_aggregate_stats( $records );
?>
<div class="site-shell relay-list-page" data-testid="relay-list-page">
	<header class="page-header">
		<div class="page-header__main">
			<h1>AI API 中转站导航</h1>
			<p class="page-lead">独立检测 · 按活跃度排序 · 共 <?php echo esc_html( (string) $stats['total'] ); ?> 家</p>
		</div>
		<div class="page-header__meta">
			<span class="meta-chip">累计检测 <?php echo esc_html( (string) $stats['check_total'] ); ?> 次</span>
			<span class="meta-chip meta-chip--accent">认证收录 <?php echo esc_html( (string) $stats['certified'] ); ?> 家</span>
		</div>
	</header>

	<section class="stats-bar" data-testid="relay-stats-bar">
		<div class="stat-card">
			<span class="stat-card__label">收录站点</span>
			<strong class="stat-card__value"><?php echo esc_html( (string) $stats['total'] ); ?></strong>
			<span class="stat-card__sub">活跃中转站</span>
		</div>
		<div class="stat-card">
			<span class="stat-card__label">平均综合分</span>
			<strong class="stat-card__value"><?php echo esc_html( (string) $stats['avg_score'] ); ?></strong>
			<span class="stat-card__sub">中位分 /100</span>
		</div>
		<div class="stat-card">
			<span class="stat-card__label">整体通过率</span>
			<strong class="stat-card__value"><?php echo esc_html( (string) $stats['pass_rate'] ); ?>%</strong>
			<span class="stat-card__sub">窗口内检测</span>
		</div>
		<div class="stat-card">
			<span class="stat-card__label">认证收录</span>
			<strong class="stat-card__value"><?php echo esc_html( (string) $stats['certified'] ); ?></strong>
			<span class="stat-card__sub">运营方认证</span>
		</div>
	</section>

	<?php if ( ! empty( $certified ) ) : ?>
		<section class="relay-section relay-section--featured" data-testid="relay-featured-section">
			<div class="section-head">
				<h2>认证收录</h2>
				<p class="section-note">运营方认证 · 检测数据真实可查</p>
			</div>
			<div class="relay-featured-grid">
				<?php foreach ( $certified as $record ) : ?>
					<?php get_template_part( 'template-parts/relay-card', null, array( 'record' => $record ) ); ?>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="relay-section" data-testid="relay-all-section">
		<div class="section-head">
			<h2>站点排行榜</h2>
			<p class="section-note">按最近检测时间排序 · 点击站点查看完整测评</p>
		</div>
		<div class="ranking-table-wrap" data-testid="relay-ranking-table">
			<table class="ranking-table">
				<thead>
					<tr>
						<th scope="col">#</th>
						<th scope="col">站点</th>
						<th scope="col">综合分</th>
						<th scope="col">协议</th>
						<th scope="col">通过率</th>
						<th scope="col">检测次数</th>
						<th scope="col">趋势</th>
						<th scope="col">最近检测</th>
						<th scope="col">操作</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $records as $index => $record ) : ?>
						<?php get_template_part( 'template-parts/relay-row', null, array( 'record' => $record, 'rank' => $index + 1 ) ); ?>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>
</div>
<?php
get_footer();

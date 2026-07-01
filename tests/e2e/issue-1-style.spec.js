const { test, expect } = require('@playwright/test');
const {
  requireRelayTheme,
  gotoRelayListing,
  expectLightBackground,
  expectSharpInteractiveCorners
} = require('./helpers/relay-theme');

test.describe('Issue #1 style acceptance', () => {
  test.beforeEach(async ({ page }, testInfo) => {
    if (!(await requireRelayTheme(page))) {
      testInfo.skip(true, 'lzzen-relay theme is not active on the test site');
    }
  });

  test('listing page uses light palette and is not black-themed', async ({ page }) => {
    await gotoRelayListing(page);
    await expectLightBackground(page);

    const headerBg = await page.evaluate(() =>
      getComputedStyle(document.querySelector('.site-header')).backgroundColor
    );
    const rgb = headerBg.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
    expect(rgb).not.toBeNull();
    const luminance = (0.299 * rgb[1] + 0.587 * rgb[2] + 0.114 * rgb[3]) / 255;
    expect(luminance).toBeGreaterThan(0.8);
  });

  test('listing page feels data-rich with stats, table columns and multiple rows', async ({ page }) => {
    await gotoRelayListing(page);

    await expect(page.getByTestId('relay-stats-bar').locator('.stat-card')).toHaveCount(4);
    await expect(page.getByTestId('relay-ranking-table').locator('thead th')).toHaveCount(9);
    await expect(page.getByTestId('relay-row')).toHaveCount(5);

    const statValues = await page.getByTestId('relay-stats-bar').locator('.stat-card__value').allTextContents();
    expect(statValues.filter((value) => /\d/.test(value)).length).toBeGreaterThanOrEqual(3);

    await expect(page.getByRole('columnheader', { name: '综合分' })).toBeVisible();
    await expect(page.getByRole('columnheader', { name: '通过率' })).toBeVisible();
    await expect(page.getByRole('columnheader', { name: '趋势' })).toBeVisible();
  });

  test('rows expose differentiated metrics instead of looking identical', async ({ page }) => {
    await gotoRelayListing(page);

    const scores = await page.getByTestId('relay-row').locator('.score-chip strong').allTextContents();
    const uniqueScores = new Set(scores.map((value) => value.trim()));
    expect(uniqueScores.size).toBeGreaterThanOrEqual(2);

    const protocolCounts = await page.getByTestId('relay-row').evaluateAll((rows) =>
      rows.map((row) => row.querySelectorAll('.protocol-tag').length)
    );
    expect(new Set(protocolCounts).size).toBeGreaterThanOrEqual(2);
  });

  test('page title is balanced and not visually top-heavy', async ({ page }) => {
    await gotoRelayListing(page);

    const sizes = await page.evaluate(() => {
      const body = parseFloat(getComputedStyle(document.body).fontSize);
      const h1 = parseFloat(getComputedStyle(document.querySelector('.page-header h1')).fontSize);
      const stat = parseFloat(getComputedStyle(document.querySelector('.stat-card__value')).fontSize);
      return { body, h1, stat };
    });

    expect(sizes.h1).toBeLessThanOrEqual(24);
    expect(sizes.h1 / sizes.body).toBeLessThanOrEqual(1.5);
    expect(sizes.stat).toBeGreaterThanOrEqual(sizes.h1);
  });

  test('interactive elements use sharp business corners, not large pills', async ({ page }) => {
    await gotoRelayListing(page);
    await expectSharpInteractiveCorners(page, '.relay-link, .site-nav a, .meta-chip');
  });

  test('front page mirrors relay listing layout', async ({ page }) => {
    await page.goto('/');
    await expect(page.getByTestId('relay-list-page')).toBeVisible({ timeout: 15_000 });
    await expect(page.getByTestId('relay-ranking-table')).toBeVisible();
    await expect(page.getByRole('heading', { name: /AI API 中转站导航/i })).toBeVisible();
  });

  test('header navigation and row actions reach detail page', async ({ page }) => {
    await gotoRelayListing(page);

    await page.getByRole('navigation', { name: /Primary/i }).getByRole('link', { name: '全部中转站' }).click();
    await expect(page).toHaveURL(/\/relays\/?$/);
    await expect(page.getByTestId('relay-list-page')).toBeVisible();

    const targetRow = page.locator('[data-testid="relay-row"][data-relay-slug="vip-j3gb-com"]');
    await expect(targetRow).toBeVisible();
    await targetRow.getByRole('link', { name: '测评' }).click();

    await expect(page).toHaveURL(/\/leaderboard\/vip-j3gb-com\/?$/);
    await expect(page.getByTestId('relay-detail-page')).toBeVisible();
  });

  test('detail page is content-rich with metrics, protocols and history', async ({ page }) => {
    const response = await page.goto('/leaderboard/vip-j3gb-com/');
    expect(response).not.toBeNull();
    expect(response.status()).toBeLessThan(400);

    await expect(page.getByTestId('relay-detail-page')).toBeVisible();
    await expect(page.getByTestId('relay-detail-metrics').locator('.stat-card')).toHaveCount(6);
    await expect(page.getByTestId('relay-score-panel')).toBeVisible();
    await expect(page.getByTestId('relay-protocol-section')).toBeVisible();
    await expect(page.getByTestId('relay-weak-points')).toBeVisible();
    await expect(page.getByTestId('relay-history-section').locator('tbody tr')).not.toHaveCount(0);

    await expectLightBackground(page);
    await expectSharpInteractiveCorners(page, '.relay-link, .toggle-button');
  });

  test('detail back link returns to listing', async ({ page }) => {
    await page.goto('/leaderboard/vip-j3gb-com/');
    await expect(page.getByTestId('relay-detail-page')).toBeVisible();

    await page.getByRole('link', { name: /返回排行榜/i }).click();
    await expect(page).toHaveURL(/\/relays\/?$/);
    await expect(page.getByTestId('relay-list-page')).toBeVisible();
  });

  test('check-items toggle expands collapsed audit list', async ({ page }) => {
    await page.goto('/leaderboard/vip-j3gb-com/');
    const toggle = page.getByRole('button', { name: /展开.*关键检测项/i });
    await expect(toggle).toBeVisible();

    await toggle.click();
    await expect(page.locator('#check-items')).not.toHaveClass(/is-collapsed/);
    await expect(page.locator('#check-items code').first()).toBeVisible();
  });

  test('listing remains usable on mobile viewport', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await gotoRelayListing(page);

    await expect(page.getByTestId('relay-stats-bar')).toBeVisible();
    await expect(page.getByTestId('relay-ranking-table')).toBeVisible();
    await expect(page.getByTestId('relay-row').first()).toBeVisible();
    await expect(page.getByRole('heading', { name: /AI API 中转站导航/i })).toBeVisible();
  });
});

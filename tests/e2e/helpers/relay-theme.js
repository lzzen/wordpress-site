const { expect } = require('@playwright/test');

async function isRelayThemeActive(page) {
  await page.goto('/');
  return page.locator('body.lzzen-relay').count();
}

async function requireRelayTheme(page) {
  if ((await isRelayThemeActive(page)) === 0) {
    return false;
  }
  return true;
}

async function gotoRelayListing(page) {
  const response = await page.goto('/relays/');
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  await expect(page.getByTestId('relay-list-page')).toBeVisible({ timeout: 15_000 });
  return response;
}

function parseRgb(color) {
  const match = color.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/);
  if (!match) {
    return null;
  }
  return {
    r: Number(match[1]),
    g: Number(match[2]),
    b: Number(match[3])
  };
}

function relativeLuminance({ r, g, b }) {
  return (0.299 * r + 0.587 * g + 0.114 * b) / 255;
}

async function expectLightBackground(page) {
  const bgColor = await page.evaluate(() => getComputedStyle(document.body).backgroundColor);
  const rgb = parseRgb(bgColor);
  expect(rgb).not.toBeNull();
  expect(relativeLuminance(rgb)).toBeGreaterThan(0.7);
  expect(bgColor).not.toBe('rgb(15, 20, 25)');
  expect(bgColor).not.toBe('rgb(0, 0, 0)');
}

async function expectSharpInteractiveCorners(page, selector) {
  const radii = await page.locator(selector).evaluateAll((elements) =>
    elements.map((el) => parseFloat(getComputedStyle(el).borderRadius) || 0)
  );

  for (const radius of radii) {
    expect(radius).toBeLessThanOrEqual(4);
  }
}

module.exports = {
  isRelayThemeActive,
  requireRelayTheme,
  gotoRelayListing,
  parseRgb,
  relativeLuminance,
  expectLightBackground,
  expectSharpInteractiveCorners
};

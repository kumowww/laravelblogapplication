import { expect, test } from '@playwright/test';

test('homepage links to localized post discovery and creation', async ({ page }) => {
    await page.goto('/ru');

    await expect(page.getByRole('heading', { name: 'Истории, которыми хочется делиться' })).toBeVisible();
    const createPostHref = await page.getByRole('link', { name: 'Создать пост' }).getAttribute('href');
    expect(new URL(createPostHref).pathname).toBe('/ru/login');
    await expect(page.getByRole('heading', { name: 'Публикаций пока нет' })).toBeVisible();

    await page.getByRole('link', { name: 'Последние публикации' }).first().click();
    await expect(page).toHaveURL(/\/ru\/posts$/);
    await expect(page.getByRole('heading', { name: 'Последние публикации' })).toBeVisible();
});

test('a registered author can publish a post that appears in latest posts', async ({ page }) => {
    const email = `author-${Date.now()}@example.test`;
    const title = 'A post published with Playwright';

    await page.goto('/en/register');
    await page.getByLabel('Name').fill('Playwright Author');
    await page.getByLabel('Email').fill(email);
    await page.getByLabel('Password', { exact: true }).fill('password123');
    await page.getByLabel('Confirm password').fill('password123');
    await page.getByRole('button', { name: 'Register' }).click();

    await expect(page).toHaveURL(/\/en$/);
    await page.getByRole('link', { name: 'Create a post' }).click();
    await expect(page).toHaveURL(/\/en\/posts\/create$/);
    await page.getByLabel('Title').fill(title);
    await page.getByLabel('Your story').fill('This post was created in a real browser flow.');
    await page.getByRole('button', { name: 'Publish post' }).click();

    await expect(page.getByRole('heading', { name: title })).toBeVisible();
    await page.getByRole('link', { name: 'Latest posts' }).first().click();
    await expect(page.getByRole('heading', { name: title })).toBeVisible();
});

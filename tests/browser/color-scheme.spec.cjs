const { test, expect } = require('@playwright/test');
const path = require('node:path');
const css = path.join(__dirname, '../../assets/css/admin.css');
const js = path.join(__dirname, '../../assets/js/color-scheme.js');
const url = 'https://probg-admin.test/admin.php';
async function load(page) {
    await page.route(url, route => route.fulfill({ contentType: 'text/html', body:
        '<!doctype html><html><body><aside class="probg-admin-sidebar probg-admin-shell"><div class="probg-scheme-control" hidden><label for="scheme">Color scheme</label><select id="scheme" data-probg-scheme-select><option value="system">System</option><option value="light">Light</option><option value="dark">Dark</option></select></div></aside><div class="probg-admin-container"><div class="panel panel-default">Panel</div><button class="btn btn-primary">Save</button><input class="form-control"><div class="alert alert-success">Success</div></div><div class="probg-admin-modal">Modal</div></body></html>' }));
    await page.goto(url);
    await page.addStyleTag({ path: css });
    await page.addScriptTag({ path: js });
}
test('system, explicit override, persistence and system changes', async ({page}) => {
    await page.emulateMedia({ colorScheme: 'dark' });
    await load(page);
    const root = page.locator('html');
    const select = page.getByLabel('Color scheme');
    await expect(select).toBeVisible();
    await expect(select).toHaveValue('system');
    await expect(root).toHaveAttribute('data-probg-admin-scheme','dark');
    await expect(page.locator('.probg-admin-container')).toHaveCSS('background-color','rgb(16, 25, 35)');
    await expect(page.locator('.alert-success')).toHaveCSS('color','rgb(187, 247, 208)');
    await page.getByRole('button',{name:'Save'}).hover();
    await expect(page.getByRole('button',{name:'Save'})).toHaveCSS('background-color','rgb(25, 66, 127)');
    await select.selectOption('light');
    await expect(root).toHaveAttribute('data-probg-admin-scheme','light');
    await expect(page.locator('.probg-admin-container')).toHaveCSS('background-color','rgb(243, 246, 250)');
    await page.reload();
    await page.addStyleTag({path: css});
    await page.addScriptTag({path: js});
    await expect(select).toHaveValue('light');
    await select.selectOption('system');
    await expect(root).toHaveAttribute('data-probg-admin-scheme','dark');
    await page.emulateMedia({colorScheme:'light'});
    await expect(root).toHaveAttribute('data-probg-admin-scheme','light');
    await select.selectOption('dark');
    await page.emulateMedia({colorScheme:'light'});
    await expect(root).toHaveAttribute('data-probg-admin-scheme','dark');
});
test('blocked storage keeps switch usable', async ({page}) => {
    await page.addInitScript(() => {
        Object.defineProperty(window, 'localStorage', { get() { throw new Error('blocked'); } });
    });
    await page.emulateMedia({ colorScheme: 'light' });
    await load(page);
    await page.getByLabel('Color scheme').selectOption('dark');
    await expect(page.locator('html')).toHaveAttribute('data-probg-admin-scheme','dark');
});

test('site default applies until explicit browser preference', async ({page}) => {
    await page.emulateMedia({ colorScheme: 'light' });
    await page.route('https://probg-admin.test/branding', route => route.fulfill({ contentType: 'text/html', body:
        '<html><body><aside data-probg-default-scheme="dark"><div hidden><label for="scheme">Color scheme</label><select id="scheme" data-probg-scheme-select><option value="system">System</option><option value="light">Light</option><option value="dark">Dark</option></select></div></aside></body></html>' }));
    await page.goto('https://probg-admin.test/branding');
    await page.addScriptTag({path: js});
    await expect(page.locator('html')).toHaveAttribute('data-probg-admin-scheme','dark');
    await page.getByLabel('Color scheme').selectOption('light');
    await page.reload();
    await page.addScriptTag({path: js});
    await expect(page.locator('html')).toHaveAttribute('data-probg-admin-scheme','light');
});

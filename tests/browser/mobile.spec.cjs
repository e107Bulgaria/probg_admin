// Synthetic e107-shaped fixture: verifies actual CSS layout, not a CMS installation.
const { test, expect } = require('@playwright/test');
const path = require('node:path');
const cssPath = path.join(__dirname, '../../assets/css/admin.css');

async function load(page) {
    await page.setContent('<!doctype html><html><head><meta name="viewport" content="width=device-width, initial-scale=1"></head><body>' +
        '<div class="navbar navbar-default navbar-fixed-top probg-admin-navbar probg-admin-mobile-ready"><div class="container"><div class="navbar-header"><a href="#">e107</a><div class="hidenavbig">Account</div></div></div></div>' +
        '<div class="probg-admin-shell"><aside class="probg-admin-sidebar"><details class="probg-admin-sidebar-menu" open><summary>Navigation</summary><nav><ul class="nav nav-admin navbar-nav"><li><a href="#main">Content</a></li></ul></nav></details></aside>' +
        '<div class="admin-container container-fluid probg-admin-container"><div class="row is-table-row"><div class="admin-left-panel col-md-3">Local menu</div><div class="admin-right-panel col-md-9"><div class="admin-main-content" id="main"><div class="block probg-admin-panel"><div class="block-text">' +
        '<form><fieldset id="admin-ui-list-filter"><div class="form-inline"><span id="admin-ui-list-search"><input class="form-control" id="searchquery" aria-label="Search"></span><select class="form-control select filter" aria-label="Filter"><option>All</option></select><button class="btn" type="button">Filter</button></div></fieldset></form>' +
        '<form><fieldset id="table-scroll"><table class="table adminlist" style="min-width:720px"><thead><tr><th>Title</th><th>Actions</th></tr></thead><tbody><tr><td>Example</td><td><button type="button">Edit</button></td></tr></tbody></table></fieldset></form>' +
        '<div class="buttons-bar"><button class="btn btn-primary" type="button">Save</button></div></div></div></div></div></div></div></div>' +
        '<div id="uiModal" class="modal fade probg-admin-modal" style="display:none"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-body"><div id="media-select-container">Media</div></div><div class="modal-footer"><button type="button" class="btn btn-primary">Close</button></div></div></div></div></body></html>');
    await page.addStyleTag({ content: '*{box-sizing:border-box}body{margin:0;padding-top:75px;font-size:14px}.container-fluid,.container{padding:0 15px}.row{margin:0 -15px}.row>[class*=col-]{padding:0 15px}.is-table-row{display:table;width:100%}.is-table-row>[class*=col-]{display:table-cell;vertical-align:top}.admin-left-panel{width:25%}.admin-right-panel{width:75%}.navbar-fixed-top{position:fixed;top:0;left:0;right:0}.navbar-header{width:100vw}.form-control{width:206px;min-height:32px}.btn{padding:6px 12px}.modal{position:fixed;min-width:800px;width:70%;left:15%;right:15%}.modal-dialog{width:600px;margin:30px auto}.modal-content{background:#fff}fieldset{margin:0;padding:0;border:0;min-width:min-content}table{border-collapse:collapse;width:100%}.nav{list-style:none;padding:0}' });
    await page.addStyleTag({ path: cssPath });
}

for (const width of [360, 390, 768]) {
    test('mobile layout at ' + width + 'px', async ({ page }) => {
        await page.setViewportSize({ width, height: 800 });
        await load(page);
        expect(await page.locator('.probg-admin-navbar').evaluate(el => getComputedStyle(el).position)).toBe('static');
        expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(width + 1);
        const region = page.locator('#table-scroll');
        expect(await region.evaluate(el => el.scrollWidth > el.clientWidth)).toBeTruthy();
        expect(await region.evaluate(el => { el.scrollLeft = 100; return el.scrollLeft; })).toBeGreaterThan(0);
        await expect(page.getByRole('table')).toBeVisible();
        const sidebar = page.locator('.probg-admin-sidebar-menu');
        await sidebar.locator('summary').click();
        await expect(sidebar).not.toHaveAttribute('open', '');
        await sidebar.locator('summary').click();
        await expect(sidebar).toHaveAttribute('open', '');
        if (width <= 767) {
            expect(await page.locator('#searchquery').evaluate(el => getComputedStyle(el).fontSize)).toBe('16px');
            expect((await page.getByRole('button', { name: 'Save' }).boundingBox()).height).toBeGreaterThanOrEqual(44);
            await page.locator('#uiModal').evaluate(el => { el.style.display = 'block'; el.classList.add('in'); });
            const dialog = await page.locator('#uiModal .modal-dialog').boundingBox();
            expect(dialog.x).toBeGreaterThanOrEqual(0);
            expect(dialog.x + dialog.width).toBeLessThanOrEqual(width + 1);
        }
    });
}

test('desktop shell retains two columns and fixed native header', async ({ page }) => {
    await page.setViewportSize({ width: 1440, height: 900 });
    await load(page);
    const sidebar = await page.locator('.probg-admin-sidebar').boundingBox();
    const content = await page.locator('.probg-admin-container').boundingBox();
    expect(content.x).toBeGreaterThan(sidebar.x + sidebar.width);
    expect(await page.locator('.probg-admin-navbar').evaluate(el => getComputedStyle(el).position)).toBe('fixed');
});

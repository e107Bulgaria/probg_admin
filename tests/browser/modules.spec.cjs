const { test, expect } = require('@playwright/test');
const path = require('node:path');
const css = path.join(__dirname, '../../assets/css/admin.css');

// Shared legacy CSS observed in Services, Team, Procedures, Courses,
// Appointments and Signals. Fixture is not an installed module.
const legacy = '.input-xxlarge,.form-control.input-xxlarge{width:100%}td.input-group{width:100%}td.input-group input{float:left;max-width:200px}';
for (const width of [390, 1280]) {
    test('legacy form and iframe at ' + width + 'px', async ({page}) => {
        await page.setViewportSize({width,height:800});
        await page.setContent('<!doctype html><html><body><div class="block probg-admin-iframe probg-admin-container"><div class="block-text"><form><fieldset><table class="table adminform"><colgroup><col style="width:25%"><col style="width:75%"></colgroup><tbody><tr><td>Title</td><td class="input-group"><input class="form-control input-xxlarge" name="title" value="Example"></td></tr><tr><td>Media</td><td><span class="input-group"><input class="form-control" name="image"><span class="input-group-btn"><button type="button" class="btn">Choose</button></span></span></td></tr></tbody></table><button type="submit" class="btn btn-primary">Save</button></fieldset></form></div></div></body></html>');
        await page.addStyleTag({content:'*{box-sizing:border-box}body{margin:0}table{width:100%;border-collapse:collapse}td{padding:8px}.input-group{display:table}.form-control{display:block;width:100%;height:34px}.input-group-btn{display:table-cell;white-space:nowrap}fieldset{min-width:0;margin:0;padding:0;border:0}'});
        await page.addStyleTag({path:css});
        // Plugin CSS deliberately loaded after theme CSS.
        await page.addStyleTag({content:legacy});
        const cell = page.locator('td.input-group');
        const field = page.locator('input[name=title]');
        await expect(cell).toHaveCSS('display','table-cell');
        await expect(field).toHaveCSS('float','none');
        const a = await cell.boundingBox(), b = await field.boundingBox();
        expect(b.width).toBeGreaterThan(a.width - 25);
        expect(b.width).toBeLessThanOrEqual(a.width);
        expect(await page.evaluate(()=>document.documentElement.scrollWidth)).toBeLessThanOrEqual(width+1);
        await field.fill('Updated');
        await page.locator('form').evaluate(el => el.addEventListener('submit', event => {event.preventDefault(); el.dataset.saved = new FormData(el).get('title');}));
        await page.getByRole('button',{name:'Save'}).click();
        await expect(page.locator('form')).toHaveAttribute('data-saved','Updated');
        await expect(page.locator('.probg-admin-sidebar')).toHaveCount(0);
        await expect(page.locator('input[name=image]')).toBeVisible();
    });
}
test('compatibility selectors do not change public form', async ({page}) => {
    await page.setContent('<table class="adminform"><tr><td class="input-group"><input class="form-control input-xxlarge"></td></tr></table>');
    await page.addStyleTag({path:css});
    await page.addStyleTag({content:legacy});
    await expect(page.locator('input')).toHaveCSS('float','left');
    await expect(page.locator('input')).toHaveCSS('max-width','200px');
});

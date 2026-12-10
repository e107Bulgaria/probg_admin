const { test, expect } = require('@playwright/test');
const path = require('node:path');
const css = path.join(__dirname, '../../assets/css/admin.css');
test('keyboard bypass reveals link and focuses main content', async ({page}) => {
    await page.setViewportSize({width:320,height:640});
    await page.setContent('<!doctype html><html><head><meta name="viewport" content="width=device-width, initial-scale=1"></head><body><a class="probg-admin-skip" href="#probg-admin-main">Skip to content</a><div class="probg-admin-shell"><aside class="probg-admin-sidebar"><a href="#navigation">Navigation</a></aside><div class="probg-admin-container"><div id="probg-admin-main" role="main" tabindex="-1"><h1>Settings</h1><label for="field">Name</label><input id="field" class="form-control"><button class="btn btn-primary">Save</button></div></div></div></body></html>');
    await page.addStyleTag({content:'*{box-sizing:border-box}body{margin:0}.form-control{display:block;width:100%}'});
    await page.addStyleTag({path:css});
    const skip = page.getByRole('link',{name:'Skip to content'});
    expect((await skip.boundingBox()).y).toBeLessThan(0);
    await skip.focus();
    expect((await skip.boundingBox()).y).toBeGreaterThanOrEqual(0);
    await page.keyboard.press('Enter');
    await expect(page.getByRole('main')).toBeFocused();
    expect(await page.evaluate(()=>document.documentElement.scrollWidth)).toBeLessThanOrEqual(321);
});

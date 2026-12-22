"""Run against a local Brew & Bean demo, never production/customer data."""
import os
import unittest
from urllib.parse import urlparse
from playwright.sync_api import sync_playwright, expect

BASE = os.environ.get("BREW_BEAN_BASE_URL", "").rstrip("/")
EMAIL = os.environ.get("BREW_BEAN_TEST_EMAIL")
PASSWORD = os.environ.get("BREW_BEAN_TEST_PASSWORD")

@unittest.skipUnless(BASE, "Set BREW_BEAN_BASE_URL for a running demo")
class LoginSmokeTests(unittest.TestCase):
    def setUp(self):
        if urlparse(BASE).hostname not in ("localhost", "127.0.0.1", "::1"):
            self.skipTest("This suite is limited to local demos")
        p = sync_playwright().start()
        self.addCleanup(p.stop)
        browser = p.chromium.launch(headless=True)
        self.addCleanup(browser.close)
        self.page = browser.new_page()
    def login_page(self):
        self.page.goto(BASE + "/login.php")
        expect(self.page.get_by_role("heading", name="Sign in to your workspace")).to_be_visible()
    def test_dashboard_requires_authentication(self):
        self.page.goto(BASE + "/dashboard.php")
        expect(self.page).to_have_url(BASE + "/login.php")
    def test_invalid_login(self):
        self.login_page()
        self.page.locator('input[name="email"]').fill("invalid@example.invalid")
        self.page.locator('input[name="password"]').fill("invalid-password")
        self.page.get_by_role("button", name="Sign in").click()
        expect(self.page.get_by_text("The email or password is incorrect.")).to_be_visible()
    @unittest.skipUnless(EMAIL and PASSWORD, "Provide local disposable test admin credentials")
    def test_valid_login_dashboard(self):
        self.login_page()
        self.page.locator('input[name="email"]').fill(EMAIL)
        self.page.locator('input[name="password"]').fill(PASSWORD)
        self.page.get_by_role("button", name="Sign in").click()
        expect(self.page).to_have_url(BASE + "/dashboard.php")
        expect(self.page.get_by_role("heading", name="Recent orders")).to_be_visible()

if __name__ == "__main__":
    unittest.main()

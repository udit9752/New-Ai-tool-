# Cashluom WordPress Theme

Welcome to Cashluom, a clean, modern financial tools theme built from scratch. This theme is designed to be lightweight, mobile-first, and easy to configure.

## Table of Contents

1.  [Installation](#installation)
2.  [Configuration](#configuration)
    *   [Gemini API Key](#1-gemini-api-key)
    *   [Creating Menus](#2-creating-menus)
    *   [Creating Pages](#3-creating-pages)
    *   [Setting a Static Front Page](#4-setting-a-static-front-page)
    *   [Adding Blog Posts](#5-adding-blog-posts)
3.  [Using the Debt Roadmap Tool](#using-the-debt-roadmap-tool)
4.  [Testing the Gemini API Route](#testing-the-gemini-api-route)
5.  [Example Page Content](#example-page-content)
    *   [Privacy Policy](#privacy-policy-example)
    *   [Disclaimer](#disclaimer-example)
6.  [SEO and Accessibility](#seo-and-accessibility)

---

## Installation

1.  Download the theme as a ZIP file (`cashluom.zip`).
2.  Log in to your WordPress admin dashboard.
3.  Navigate to **Appearance > Themes**.
4.  Click the **Add New** button, then **Upload Theme**.
5.  Choose the `cashluom.zip` file and click **Install Now**.
6.  Once installed, click **Activate**.

---

## Configuration

After activating the theme, follow these steps to set up your site.

### 1. Gemini API Key

The Debt Roadmap Tool uses the Google Gemini API to provide AI-powered suggestions. To enable this feature, you must add your API key to your WordPress configuration.

1.  Obtain your API key from [Google AI Studio](https://aistudio.google.com/app/apikey).
2.  Open the `wp-config.php` file in the root directory of your WordPress installation.
3.  Add the following line just before the `/* That's all, stop editing! */` line, replacing `'YOUR_KEY'` with your actual key:

    ```php
    define('GEMINI_API_KEY', 'YOUR_KEY');
    ```

4.  Save the file. Your API key is now securely configured on the server.

### 2. Creating Menus

The theme has two menu locations: **Primary Menu** (header) and **Footer Menu**.

1.  Navigate to **Appearance > Menus**.
2.  Create a new menu (e.g., "Main Navigation").
3.  Add pages like Home, Tool, About, and Contact to this menu.
4.  Under **Menu Settings**, check the **Primary Menu** box to assign it to the header location.
5.  Save the menu.
6.  Create a second menu (e.g., "Legal Links").
7.  Add pages like Privacy and Disclaimer.
8.  Assign this menu to the **Footer Menu** location and save.

### 3. Creating Pages

You should create a few essential pages for your site.

1.  Navigate to **Pages > Add New**.
2.  Create the following pages:
    *   **Home:** This will be your static front page with the blog grid.
    *   **Tool:** This will host the Debt Roadmap Tool.
    *   **About:** A page to describe your site.
    *   **Contact:** A page with contact information.
    *   **Privacy Policy:** See example copy below.
    *   **Disclaimer:** See example copy below.

### 4. Setting a Static Front Page

By default, WordPress shows your latest posts. Configure it to show your new "Home" page instead.

1.  Navigate to **Settings > Reading**.
2.  Under **Your homepage displays**, select **A static page**.
3.  For **Homepage**, select the "Home" page you created.
4.  *(Optional)* For **Posts page**, you can create a new page called "Blog" and select it here.
5.  Save your changes.

### 5. Adding Blog Posts

For your blog posts to display correctly in the grid, make sure to add a **Featured Image** to each one.

---

## Using the Debt Roadmap Tool

1.  Navigate to the "Tool" page you created.
2.  From the **Page Attributes** box on the right, select the **Tool Page** template from the dropdown.
3.  Publish the page. The Debt Roadmap Tool will now be available on that page's URL.

---

## Testing the Gemini API Route

You can test the `/wp-json/tool/v1/gemini` endpoint using a tool like `curl` or Postman. You will need a valid WordPress nonce. You can generate one in your browser's console on your site by running `wp.api.models.Post.prototype.get('nonce')` (if you are logged in) or by using PHP: `wp_create_nonce('wp_rest')`.

**Example `curl` command:**

```bash
curl -X POST https://yourdomain.com/wp-json/tool/v1/gemini \
-H "Content-Type: application/json" \
-H "X-WP-Nonce: YOUR_NONCE_HERE" \
-d '{"prompt": "What is the debt avalanche method?"}'
```

A successful response will be a JSON object containing the model's text:

```json
{
  "text": "The debt avalanche method is a strategy..."
}
```

---

## Example Page Content

### Privacy Policy Example

> **Privacy Policy for Cashluom**
>
> This site uses third-party services to enhance functionality. Specifically, our financial tools may send prompts and data you provide (such as loan amounts, interest rates, etc., without personal identifiers) to the Google Gemini API to generate financial plans and suggestions.
>
> We do not store your personal financial data on our servers. The data sent to Google is processed according to their [Privacy Policy](https://policies.google.com/privacy). By using our tools, you consent to this data processing.

### Disclaimer Example

> **Disclaimer**
>
> The information and tools provided on Cashluom are for educational and informational purposes only and do not constitute financial advice. The calculations and suggestions are generated by automated systems and AI (including Google's Gemini model) and may not be accurate or suitable for your specific financial situation.
>
> We are not financial professionals. Always consult with a qualified financial advisor before making any financial decisions. Your use of the information on this site is at your own risk.

---

## SEO and Accessibility

*   **SEO**: This theme includes support for the `<title>` tag. For meta descriptions and other advanced SEO features, we recommend installing a dedicated plugin like Yoast SEO or Rank Math. Always ensure your content has a clear heading structure (H1, H2, etc.). For canonical URLs, ensure your WordPress Address (URL) and Site Address (URL) are set correctly under **Settings > General**, as WordPress handles canonicals automatically.
*   **Accessibility**: The theme is built with semantic HTML and includes features like `:focus-visible` rings for keyboard navigation and `screen-reader-text` for skip links.

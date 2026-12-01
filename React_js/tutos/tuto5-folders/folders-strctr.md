# React.js --- Quick Study Notes

A concise summary of the React and project-structure concepts covered in
this lesson.

## 1. `public/`

The `public` folder stores static files that the browser can access
directly by URL.

Examples: - Images and logos - `favicon.ico` - `robots.txt` -
`manifest.json` - PDFs and other static files

Example:

``` text
public/
├── logo.png
├── favicon.ico
└── images/
    └── hero.jpg
```

Use a public file like this:

``` jsx
<img src="/logo.png" alt="Logo" />
```

**Remember:** Files in `public` do not have to be permanent; they can be
updated. The key point is that they are served directly by URL.

## 2. `manifest.json`

A JSON file that provides information about a web app, especially when
building a PWA (Progressive Web App).

Common properties: - `name`: App name. - `short_name`: Short app name. -
`start_url`: Page opened when the installed app starts. - `display`: How
the app is displayed. - `background_color`: Background color. -
`theme_color`: Main app theme color. - `icons`: App icons.

**Remember:** It describes the web app; it does not make a site a
complete PWA by itself.

## 3. `robots.txt`

A text file that gives crawling instructions to search-engine bots, such
as Googlebot.

Example:

``` txt
User-agent: *
Disallow: /admin/
Sitemap: https://example.com/sitemap.xml
```

-   `User-agent`: Which crawler the rule applies to.
-   `Disallow`: Requests crawlers not to crawl a path.
-   `Sitemap`: Provides the sitemap URL.

**Important:** `robots.txt` is not security. It does not prevent people
from accessing a URL. Protect private pages with server-side
authentication and authorization.

## 4. `index.html`

In a standard React + Vite project, `index.html` is usually in the
project root.

It is the HTML document the browser loads first. It contains the root
element where React renders the app.

``` html
<div id="root"></div>
<script type="module" src="/src/main.jsx"></script>
```

Typical flow:

``` text
index.html → main.jsx → App.jsx → React components
```

## 5. `src/`

`src` means **source**. It contains the main application code.

Common contents:

``` text
src/
├── assets/
├── components/
├── pages/
├── App.jsx
├── index.css
└── main.jsx
```

-   `assets/`: Assets imported by the source code.
-   `components/`: Reusable UI components.
-   `pages/`: Application pages.
-   `App.jsx`: Main app component.
-   `index.css`: Global styles.
-   `main.jsx`: React entry point; renders the app into the HTML root.

This folder structure is a common convention, not a strict requirement.

## 6. `reportWebVitals.js` and Web Vitals

`reportWebVitals.js` can be used to measure website performance.

Key metrics: - **TTFB (Time to First Byte):** Time until the browser
receives the first byte from the server. - **FCP (First Contentful
Paint):** Time until the first text or image appears. - **LCP (Largest
Contentful Paint):** Time until the largest visible content element
appears. - **INP (Interaction to Next Paint):** Measures how quickly the
page responds visually to user interactions. - **CLS (Cumulative Layout
Shift):** Measures unexpected movement of page elements.

Good Core Web Vitals targets:

  Metric                   Good
  -------- --------------------
  LCP             ≤ 2.5 seconds
  INP        ≤ 200 milliseconds
  CLS                     ≤ 0.1

TTFB and FCP are useful performance metrics, but they are not the three
current Core Web Vitals.

## 7. `React.StrictMode`

`StrictMode` is a development tool that helps detect potential problems
in React components.

Example:

``` jsx
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import App from './App.jsx';

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <App />
  </StrictMode>
);
```

In development, React may intentionally run certain code more than once
to help reveal bugs, such as unsafe side effects.

**Remember:** This extra checking is development-only; it does not mean
the production app runs the same code twice.

## 8. Installing and Removing Packages with npm

Install a package:

``` powershell
npm install bootstrap
```

Import Bootstrap CSS in `src/main.jsx`:

``` jsx
import 'bootstrap/dist/css/bootstrap.min.css';
```

Remove a package:

``` powershell
npm uninstall bootstrap
```

Useful commands:

  Command                        Purpose
  ------------------------------ ------------------------------
  `npm install package-name`     Install a package
  `npm uninstall package-name`   Remove a package
  `npm install`                  Install project dependencies
  `npm list`                     List installed packages

## 9. `node_modules/`

This folder contains the packages and libraries installed for the
project, such as React, React DOM, Vite, and their dependencies.

-   Do not edit its files manually.
-   Usually, do not commit it to Git.
-   Dependencies can be installed again with `npm install`.

## Quick Reference

  Item                   Main purpose
  ---------------------- ------------------------------------------------
  `public/`              Static files served directly by URL
  `manifest.json`        Web app information, especially for PWAs
  `robots.txt`           Search crawler instructions
  `index.html`           Main HTML document loaded by the browser
  `src/`                 Main application source code
  `main.jsx`             Starts React and renders the app
  `App.jsx`              Main React component
  `reportWebVitals.js`   Performance measurement
  `StrictMode`           Helps detect potential problems in development
  `node_modules/`        Installed packages and dependencies
  `package.json`         Project information and dependency list

**Study tip:** Try to explain each item in your own words and identify
where it belongs in a React project.

# cmsPages — OctoberCMS Pages & Menu Plugin

A lightweight OctoberCMS plugin that provides dynamic page management and flexible navigation (header/footer menus). It includes backend UI for pages, page sections, menus, menu links, and footer/global options so content editors can create structured CMS pages without coding.

## Key Features

- Dynamic page management via `PageSetting` (create, edit, sync page meta and visibility)
- Page sections support (`PageSection`) with ordered sections and JSON content
- Header and footer navigation management (`Menu`, `Menulink`) with backend CRUD
- Backend panels for: Menus, Menu Links, Page Settings, Page Sections, Footer Options, Global Options
- Front-end components: `Menu`, `FooterMenu`, `CmsPage` for easy integration in themes
- Database migrations included to create plugin tables

## Components

- `Menu` — header navigation component. It exposes a `Menu` property (set the menu code). The plugin ships with conventions for `main-menu`.
- `FooterMenu` — footer navigation component. Uses the `footer-menu` code.
- `CmsPage` — loads the `PageSetting` for the current page URL and exposes page sections and content to your page template.

Example usage in a CMS page or layout (Twig):

```twig
{% component 'Menu' Menu='main-menu' %}
{% component 'FooterMenu' Menu='footer-menu' %}
{% component 'CmsPage' %}
```

Note: the `Menu` and `FooterMenu` components look up active menus by the codes `main-menu` and `footer-menu` respectively.

## Backend

The plugin registers a backend menu under *Pages* with the following tools (examples):

- Menus — manage menus and their links
- Create New Page — quick link to create a new CMS page
- Manage Pages — configure `PageSetting` items and sync metadata with CMS pages
- Footer Options — update footer content and options

## Installation

1. Place this repository into your OctoberCMS `plugins/ibox/pages` folder (directory structure must match `plugins/ibox/pages`).
2. Run OctoberCMS migrations:

```bash
php artisan october:up
```

3. Open the backend, go to the *Pages* area to start adding menus, menu links, pages, and sections.

Alternative: install via composer or package if the plugin is published to a registry — follow standard OctoberCMS plugin installation steps.

## Database / Migrations

The `updates/` directory contains the migration scripts that create the required tables for menus, menu links, pages, page sections, footer/global options, and seed data.

---
Author: Muhammad Naveed — Plugin maintained in this repository.

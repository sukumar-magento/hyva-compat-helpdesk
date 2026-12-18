# Mage2Expert Helpdesk – Hyvä Compatibility

Makes [Mage2Expert Helpdesk](https://magentoexpert.co.in/extensions/helpdesk.html) work on stores that use
the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features, tickets, emails and admin settings. This module only
replaces its Luma (RequireJS / jQuery) storefront templates with Hyvä versions built on Tailwind CSS and a
small vanilla script, so no RequireJS is loaded on Hyvä pages.

Without it, the "My Support Tickets" page fails to load on Hyvä ("An element with a
mage2expert.helpdesk.ticket.list.pager ID already exists") and the ticket pages are unstyled.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Helpdesk](https://magentoexpert.co.in/extensions/helpdesk.html) (`mage2expert/module-helpdesk`) 1.x
- Hyvä Theme with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-helpdesk
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento hyva:config:generate
```

Then rebuild your Hyvä theme's CSS so the module's styles are included:

```bash
cd app/design/frontend/<Vendor>/<theme>/web/tailwind
npm run build
```

In production mode, finish with `bin/magento setup:static-content:deploy` and `bin/magento cache:flush`.

## What it supports on Hyvä

Everything configured under **Stores → Configuration → Magento Expert → Helpdesk**:

- "My Support Tickets" in the customer account menu, with the ticket list, status and priority badges and paging
- Open a new ticket: subject, priority, related order and order item (items load when an order is chosen),
  message and file attachments
- Ticket page: conversation with customer and support agent messages, attachment downloads, reply with
  attachments, close and reopen
- Works with Hyvä's Content Security Policy (strict CSP) mode

## How it works

On Hyvä themes the base module's templates are replaced by Tailwind versions that post to the base
module's controllers. Luma themes keep using the base module unchanged.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com

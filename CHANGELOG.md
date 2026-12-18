# Changelog

## 1.0.1

- Tailwind now scans this module's templates and layouts (`@source` in `view/frontend/tailwind/module.css`),
  so classes used only by this module are included in the theme's styles.css.

## 1.0.0

- First release: Hyvä version of Mage2Expert Helpdesk (My Support Tickets, open a ticket with order and
  order item, ticket conversation with replies, attachments, close and reopen) without RequireJS.
- Hyvä only: avoids a duplicate layout build ("mage2expert.helpdesk.ticket.list.pager ID already exists")
  on My Support Tickets.

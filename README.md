# Contao 5 Calendar Modules and Content Elements (CMACE) Bundle

[![](https://img.shields.io/packagist/v/cgoit/contao-cmace-bundle.svg)](https://packagist.org/packages/cgoit/contao-cmace-bundle)
![Dynamic JSON Badge](https://img.shields.io/badge/dynamic/json?url=https%3A%2F%2Fraw.githubusercontent.com%2FcgoIT%2Fcontao-cmace-bundle%2Fmain%2Fcomposer.json&query=%24.require%5B%22contao%2Fcore-bundle%22%5D&label=Contao%20Version)
[![](https://img.shields.io/packagist/dt/cgoit/contao-cmace-bundle.svg)](https://packagist.org/packages/cgoit/contao-cmace-bundle)
[![CI](https://github.com/cgoIT/contao-cmace-bundle/actions/workflows/ci.yml/badge.svg)](https://github.com/cgoIT/contao-cmace-bundle/actions/workflows/ci.yml)

Additional front end module and content element for the [Contao](https://contao.org) calendar.

## Features

**Event list (fixed period)** lists the events of one or more calendars between two fixed dates, optionally with an
introductory text and a sub headline. Useful for example for a weekly report about past events.

It is available as a front end module and as a content element.

**News link for events**: calendar events get an additional field to select a related news item, and the event lists of
this bundle can link to it.

## Requirements

- Contao 5.7 (PHP 8.3 to 8.5) or Contao 6.0 (PHP 8.4 or 8.5)

The Contao calendar and news bundles are installed as dependencies. For Contao 4.13 use version 1.x of this bundle.

## Installation

```bash
composer require cgoit/contao-cmace-bundle
```

Then update the database, either in the Contao Manager or on the command line:

```bash
vendor/bin/contao-console contao:migrate
```

## Usage

Create a front end module or a content element of the type "Event list (fixed period)" (category "Calendar").

| Setting | Description |
|---------|-------------|
| Text | Introduction above the list |
| Calendars | Calendars to read events from (required) |
| Show events from / until | The period, including the whole last day (both required) |
| Headline events listing | Sub headline above the events, only shown if there are events |

The remaining settings (shortened view, featured events, sort order, event reader, limit, pagination, hide running
events, event template) behave like those of the Contao event list.

## Templates

The templates are Twig templates: `mod_eventlist_fixedrange.html.twig` (module) and
`ce_eventlist_fixedrange.html.twig` (content element). Both extend the `block_searchable` template of Contao. To
change them, place a file with the same name directly in your `templates/` folder. These variables are available:

| Variable | Content |
|----------|---------|
| `headline`, `hl` | Headline of the module or element and its tag |
| `text` | Introduction |
| `entriesHeadline`, `entriesHl` | Sub headline and its tag (`h3` to `h6`) |
| `events`, `eventCount`, `pagination` | The rendered events, their number and the pagination |
| `rangeStart`, `rangeEnd` | Start and end date of the period (`DateTimeImmutable`) |

### Upgrading from 1.x

The `.html5` templates were replaced by Twig templates. Your own `.html5` overrides still work with Contao 5.7, but
Contao 6 no longer supports them, so port them to Twig.

## Linking events to news

Select a news item in the "News" section of a calendar event. To show a link to it, choose the event template
`event_list_news` in the module or content element. It is the Contao template `event_list` plus the link.

Your own event template can use these variables:

| Variable | Content |
|----------|---------|
| `newsUrl` | URL of the news item, empty if there is nothing to link to |
| `news` | ID of the news item (`0` if none) |

`newsUrl` is only set by the module and the content element of this bundle, not by other calendar modules. It is empty
if the news item does not exist, is not published (including its start and stop date) or no URL can be built, for
example because the news archive has no redirect page. It is also empty if the visitor may not access the news archive.

**Protected news archives:** like the news modules of Contao, the event lists only link to a protected news item if the
logged in member is in one of the groups of its archive. Everyone else gets no link.

## Development

```bash
composer install
composer run tests
composer run build-tools   # static checks, as in CI
```

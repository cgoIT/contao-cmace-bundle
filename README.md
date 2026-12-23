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

**News link for events**: calendar events get an additional field to select a related news item.

## Requirements

- PHP 8.3, 8.4 or 8.5
- Contao 5.3 or higher (tested with 5.3 and 5.7)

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

Override `mod_eventlist_fixedrange` (module) or `ce_eventlist_fixedrange` (content element) in your template
folder. Besides the variables of the Contao event list, these are available:

| Variable | Content |
|----------|---------|
| `$this->text` | Introduction |
| `$this->entriesHeadline`, `$this->entriesHl` | Sub headline and its tag (`h3` to `h6`) |
| `$this->rangeStart`, `$this->rangeEnd` | Start and end date of the period (`DateTimeImmutable`) |

The linked news item is not rendered by the bundle. In an event template (`event_*`), `$this->news` holds the ID of
the news item (`0` if none).

## Development

```bash
composer install
composer run tests
composer run build-tools   # static checks, as in CI
```

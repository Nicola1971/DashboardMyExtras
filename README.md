# DashboardMyExtras

**English** | [Italiano](README-it.md)

**Dashboard widget for Evolution CMS 1.4.x and 3.x that lists the extras to update**

> **Requires the [MyExtras](https://github.com/Nicola1971/MyExtras) module, version 1.7.1 or later.**

The widget shows on the manager dashboard the extras with available updates found by MyExtras: name, type, installed
and new version, release date, newest releases first. **Open MyExtras** opens the module on the *Updates available*
category. When everything is up to date the widget is not shown.

The dashboard never waits for GitHub: the widget reads the catalog cached by MyExtras and, if it is older than 12
hours, the browser refreshes it in the background. If *Catalog refresh on open* is set to `manual` in MyExtras, it
never does.

## Installation

1. Install MyExtras 1.7.1 or later.
2. Install DashboardMyExtras from MyExtras, like any other extra, or upload the ZIP from *Install from file*.
3. Enable the **DashboardMyExtras** plugin in Elements > Plugins: it is **disabled by default**.

If you used MyExtras 1.7.0, which included the widget, you can delete its old **MyExtrasWidget** plugin.

## Configuration

The cog icon in the widget title opens the plugin configuration.

| Parameter (Configuration tab) | Default | Description |
|---|---|---|
| Show widget for | AdminOnly | `All`, `AdminOnly`, `AdminExcluded`, `ThisRoleOnly`, `ThisUserOnly` |
| Run only for this role (role id) | | With `ThisRoleOnly`: the id of the role |
| Run only for this user (username) | | With `ThisUserOnly`: the manager username |
| Widget width (columns) | 6 | `12` full width, `6` half, `4` a third, `3` a quarter |
| Widget sort order (menuindex) | 0 | Position among the dashboard widgets: the lowest number comes first |
| Show the widget when there are no updates | no | `yes` = always shown, with "All extras are up to date" |
| Check for updates from the dashboard every N hours (0: never) | 12 | Minimum age of the catalog before the dashboard refreshes it. `0` = the catalog is refreshed only by the module |

Whatever *Show widget for* says, only users who can run the MyExtras module and update extras (*Users who can install
and uninstall* in MyExtras) see the widget.

## Languages

The texts come from MyExtras: English, Italian, German, Spanish, French, Dutch, Russian and Ukrainian.

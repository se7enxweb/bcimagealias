# bcimagealias

> **Final release: deprecated in Exponential 6.0.15. Version 0.0.27 is the last release of this extension.**
>
> Exponential 6.0.15 includes on-demand image aliases in the kernel: an alias is made when the browser asks for it,
> new images' aliases can be made in the background after publishing, and bulk runs (generate, regenerate, purge) are
> available from **Setup > Image aliases**, the content tree's context menu and the command `./console exp:image:alias`.
> Use those on Exponential 6.0.15 and later. This extension stays available, unchanged, for Exponential 6.0.14 and
> earlier.

**Official status:** Officially Approved for Exponential 6 (6.0.14 and earlier).

## What replaces what

| bcimagealias | Exponential 6.0.15 kernel |
|---|---|
| `bin/php/bcimagealias.php --create` (and `bccreateimagealiases.php`, `bccreatesubtreeimagealiases.php`) | `./console exp:image:alias generate` with `--node=<id>` or `--subtree=<id>` (without a scope: the whole site) |
| `--create --regenerate --force` | `./console exp:image:alias regenerate` (a scope, or `--all` for the whole site) |
| `bin/php/bcimagealias.php --remove` (and `bcremoveimagealiases.php`, `bcremovesubtreeimagealiases.php`) | `./console exp:image:alias purge` (a scope, or `--all`) |
| `--node-id=<id> --subtree-children` | `--subtree=<id>` (the node included, no depth limit) |
| `--aliases=`, `--attributes=`, `--classes=` | `--alias=`, `--attribute=`, `--class=` (comma separated) |
| `--related-siteaccesses` | always: the aliases of the siteaccess (`-s`) and its `RelatedSiteAccessList[]` |
| `--dry` | `--dry-run` |
| `--object-id=<id>` | `--node=<id>` of the object's node; `test --object=<id>` shows and makes one object's aliases |
| Admin module views `bcimagealias/create`, `bcimagealias/remove` and the context menu additions | Content tree context menu **Advanced > Image aliases** (generate, regenerate or remove for an item or its subtree, as a job) and **Setup > Image aliases** (policies `setup/aliases`, `setup/managealiases`) |
| Workflow event "create object image variations" on publish | `image.ini [AliasSettings] PreGenerate=enabled` (the default): the new images' aliases are made in the background after publishing, with the job queue (expqueue) installed; without it they are made on demand |
| Cronjob parts `bcimagealiascreate`, `bcimagealiasregenerate`, `bcimagealiasremove` | No fixed cronjob parts, since aliases are made on demand; a scheduled run can call `exp:image:alias generate --since=1d` (add `--queue` to run it as a job). The kernel's cronjob `imagealiasbacklog.php` (part `frequent`) makes aliases left in the on-demand backlog. |
| Kernel overrides of `ezimagealiashandler.php` and `ezimagemanager.php` | Built into the kernel's own image alias handling |

Also in the kernel: `status` with pause, resume and cancel of bulk runs, `--since` and `--limit`, `--queue` to run as
an expqueue job, `resync` from a source installation for staging sites, the log `imagealias.log`, and WebP/AVIF
variants per alias.

## Documentation

- Upgrading to 6.0.15, image aliases made on demand:
  [English](https://github.com/se7enxweb/exponential/blob/main/doc/eng-us/bc/6.0/image-aliases-on-demand.md),
  [Deutsch](https://github.com/se7enxweb/exponential/blob/main/doc/ger-de/bc/6.0/bild-aliase-auf-abruf.md)
- Feature reference: [Image aliases made on demand](https://github.com/se7enxweb/exponential/blob/main/doc/eng-us/features/6.0/image-aliases-on-demand.md)
- Help: [Image aliases](https://github.com/se7enxweb/exponential/blob/main/doc/eng-us/help/image-aliases.md)
- Commands: [exp:image:alias](https://github.com/se7enxweb/exponential/blob/main/doc/eng-us/examples/commands/expimagealias.md),
  [expimagealiasdrain](https://github.com/se7enxweb/exponential/blob/main/doc/eng-us/examples/commands/expimagealiasdrain.md)
- Cronjob: [imagealiasbacklog.php](https://github.com/se7enxweb/exponential/blob/main/doc/eng-us/examples/cronjobs/imagealiasbacklog.md)
- Web server rules: [recipes](https://github.com/se7enxweb/exponential/blob/main/doc/eng-us/examples/web-servers/image-aliases-on-demand.md)

## Moving to the kernel's image aliases

1. Upgrade to Exponential 6.0.15 and follow the upgrade page above (rewrite rules for `index_image.php`; expqueue
   recommended).
2. Remove `bcimagealias` from `[ExtensionSettings] ActiveExtensions[]` (or `ActiveAccessExtensions[]`) in
   `settings/override/site.ini.append.php`, and from your project: `composer remove se7enxweb/bcimagealias`.
   The extension ships its own copies of `ezimagealiashandler.php` and `ezimagemanager.php`; removing it makes sure
   the 6.0.15 kernel classes are the ones in use.
3. Remove the workflow event "create object image variations" from your publish triggers, and the `bcimagealias*`
   cronjob parts from your cron or systemd timers.
4. Regenerate the autoloads and clear the caches (`./console exp:velocity deploy --kernel` under Velocity).
5. If you want aliases on disk right away instead of on demand:
   `./console exp:image:alias generate --subtree=2 --dry-run`, then the same without `--dry-run` (add `--queue` to run
   it as a job). Check the state with `./console exp:image:alias status` or Setup > Image aliases.

Aliases this extension already made stay on disk; the kernel serves an alias that exists from its storage path.

## Exponential 6.0.14 and earlier

The extension keeps working there as before. Its documentation is in [doc/](doc/): [INSTALL](doc/INSTALL),
[USAGE](doc/USAGE), [FEATURES](doc/FEATURES), [FAQ](doc/FAQ), [GETTINGSTARTED](doc/GETTINGSTARTED) and the
[changelogs](doc/changelogs/).

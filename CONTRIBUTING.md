## Local dev on WordPress sites on same machine

> Instructions for macOS. Perform these steps in the consuming WordPress site.

Add path repo to `composer.json.repositories`:

```json
{
  "type": "path",
  "url": "/{PATH FROM ROOT TO}/makewp-dev/core",
  "options": {
    "symlink": true,
    "relative": false
  }
},
```

Install package with `composer require makewp/core:@dev`.

### To undo

Delete path repo in `composer.json.repositories` and run `composer require makewp/core` to replace with remote package.

### If using Lando

Prefix all `composer` commands, i.e. `lando composer [...]`.

Create `.lando.local.yml` for isolated volume to serve this package:

```yml
services:
  appserver:
    overrides:
      volumes:
        - /{PATH FROM ROOT TO}/makewp-dev/site:/{PATH FROM ROOT TO}/makewp-dev/site
```

Rebuild Lando: `lando rebuild -y`.

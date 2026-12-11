# To do

Delete when complete.

- Site::disable_xmlrpc() kills pingbacks, but wp admin setting will still look like it works. Need to remove that, too.
- gotta be better name than Site::cull_output()
- Make post type labels and messages translatable by the consuming app. Translation tools only find literal `__()` strings in the app's code, so labels built at runtime from the names can't be translated.

- Create some way for consumers to load our entire recommended set of changes.
- Port code from Launchpad
- Port code from Campowerment

- I mean.. move all WP Admin Settings to here so they're version-controlled and environment-synced? Maybe there are some that should be unique across environments?

- Force admin color scheme to modern for everyone and hide color scheme picker.
- top menu bar
  - remove wordpress logo from top left (just links to wordpress stuff and takes up space)
  - remove dropdowns under link to dashboard/public site
  - remove customize link
- on logout, if in site, stay on the same page; if in admin, redirect to home page.

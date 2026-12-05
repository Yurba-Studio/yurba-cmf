# Redirects

"Redirects" in the sidebar keeps pairs of old and new URLs, for pages that moved. A global middleware applies them on
the site:

- only to GET and HEAD requests, and not inside the panel;
- old URLs match with or without a trailing slash, query string or URL encoding;
- disabled rows and rules that would loop are skipped;
- each use is counted while `redirects.log_hits` is on.

Turn the section and the middleware off with `YURBA_REDIRECTS=false`.

Next: [Media library](../07-media-library.md).

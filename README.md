# SnappyMail plugin: List-Unsubscribe headers

Adds **[RFC 2369](https://www.rfc-editor.org/rfc/rfc2369)** `List-Unsubscribe` and **[RFC 8058](https://www.rfc-editor.org/rfc/rfc8058)** `List-Unsubscribe-Post` on outgoing mail.

**Release date:** 11.04.2026 · **Version:** 1.1.0

## Author

| Field | Value |
|--------|--------|
| Author | Master3395 |
| Website | [https://newstargeted.com/](https://newstargeted.com/) |
| Support / suggestions | [Discord — News Targeted](https://discord.gg/nx9Kzrk) |

## Repository layout

- **`list-unsubscribe-header/`** — SnappyMail plugin directory (copy this entire folder into SnappyMail `plugins/`).

## Install

1. Copy `list-unsubscribe-header` to your SnappyMail data path, e.g.  
   `…/_data_/<domain>/plugins/list-unsubscribe-header/`
2. Enable the plugin in **Admin → Extensions** (or add `list-unsubscribe-header` to `enabled_list` in `application.ini`).
3. Open the extension **Config** tab and set:
   - **HTTPS unsubscribe URL** — must start with `https://` (RFC 8058 one-click target).
   - **Unsubscribe mailto address** — plain address or full `mailto:…`.
   - **List-Unsubscribe-Post (one-click)** — turn off if your HTTPS endpoint does not accept POST.

Defaults match NewsTargeted; you only need to change them for your own domain or endpoint.

## CI

This repo includes a small [GitHub Actions](https://docs.github.com/en/actions) workflow that runs `php -l` on the plugin. For **public** repositories, Actions minutes are included in GitHub’s free allowance (see [billing](https://docs.github.com/en/billing/managing-billing-for-github-actions/about-billing-for-github-actions)); private repos have separate limits.

## License

See [LICENSE](LICENSE) (AGPL-3.0).

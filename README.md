# SnappyMail plugin: List-Unsubscribe headers

Adds **[RFC 2369](https://www.rfc-editor.org/rfc/rfc2369)** `List-Unsubscribe` and **[RFC 8058](https://www.rfc-editor.org/rfc/rfc8058)** `List-Unsubscribe-Post` on outgoing mail.

**Release date:** 11.04.2026

## Author

| Field | Value |
|--------|--------|
| Author | Master3395 |
| Website | [https://newstargeted.com/](https://newstargeted.com/) |

## Repository layout

- **`list-unsubscribe-header/`** — this is the SnappyMail plugin directory (copy this entire folder into SnappyMail `plugins/`).

## Install

1. Copy `list-unsubscribe-header` to your SnappyMail data path, e.g.  
   `…/_data_/<domain>/plugins/list-unsubscribe-header/`
2. Enable the plugin in **Admin → Extensions** (or add `list-unsubscribe-header` to `enabled_list` in `application.ini`).
3. Edit `list-unsubscribe-header/index.php` if you need different HTTPS / `mailto` targets than the NewsTargeted defaults.

## License

See [LICENSE](LICENSE) (AGPL-3.0).

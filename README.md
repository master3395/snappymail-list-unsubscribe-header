<div align="center">

<pre>
╔═══════════════════════════════════════════════════════════════╗
║   List-Unsubscribe  ·  SnappyMail  ·  RFC 2369 + RFC 8058      ║
╚═══════════════════════════════════════════════════════════════╝
</pre>

# List-Unsubscribe headers

**Standards-compliant unsubscribe headers for every message sent through SnappyMail.**

[![CI](https://github.com/master3395/snappymail-list-unsubscribe-header/actions/workflows/ci.yml/badge.svg)](https://github.com/master3395/snappymail-list-unsubscribe-header/actions/workflows/ci.yml)
[![License](https://img.shields.io/github/license/master3395/snappymail-list-unsubscribe-header?label=License&logo=gnu&color=informational)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-7.4%20–%208.x-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![SnappyMail](https://img.shields.io/badge/SnappyMail-plugin-2ea44f)](https://snappymail.eu/)

**Version 1.1.0** · Release **11.04.2026**

[What you get](#what-you-get) · [Install](#install) · [Configuration](#configuration) · [Support](#support)

---

</div>

## What you get

| | |
|:---|:---|
| **`List-Unsubscribe`** | HTTPS + `mailto:` pair in the format mailbox providers expect ([RFC 2369](https://www.rfc-editor.org/rfc/rfc2369)). |
| **`List-Unsubscribe-Post`** | One-click unsubscribe signal ([RFC 8058](https://www.rfc-editor.org/rfc/rfc8058)) — optional via admin toggle. |
| **Admin UI** | No file hacking: set URL, mailto, and one-click in **Admin → Extensions → Config**. |
| **CI** | GitHub Actions runs `php -l` on every push/PR so syntax errors don’t ship. |

```mermaid
flowchart LR
  subgraph client["SnappyMail"]
    A[Outgoing message] --> B[filter.send-message]
  end
  B --> C["List-Unsubscribe"]
  B --> D["List-Unsubscribe-Post"]
  C --> E[Recipient / MUA]
  D --> E
```

## Repository layout

```
snappymail-list-unsubscribe-header/
├── list-unsubscribe-header/
│   └── index.php          ← plugin (copy this folder into SnappyMail plugins/)
├── .github/workflows/
│   └── ci.yml
├── LICENSE
└── README.md
```

## Install

1. Copy the folder **`list-unsubscribe-header/`** into your SnappyMail data tree, for example:  
   `…/_data_/<domain>/plugins/list-unsubscribe-header/`
2. Enable the plugin under **Admin → Extensions**, or add `list-unsubscribe-header` to `enabled_list` in `application.ini`.
3. Open the plugin and use the **Config** tab (see below).

## Configuration

| Setting | Purpose |
|--------|---------|
| **HTTPS unsubscribe URL** | Must start with `https://`. This is the RFC 8058 one-click target (your server must handle `POST` if one-click is enabled). |
| **Unsubscribe mailto address** | Plain address (e.g. `postmaster@example.com`) or full `mailto:user@example.com`. |
| **List-Unsubscribe-Post (one-click)** | Turn **off** if your HTTPS endpoint does not accept POST. |

> **Defaults** in the plugin match [NewsTargeted](https://newstargeted.com/)’s setup. Change them for your own domain or endpoint.

## Support

| | |
|:---|:---|
| **Author** | Master3395 |
| **Site** | [newstargeted.com](https://newstargeted.com/) |
| **Discord** | [News Targeted — support & suggestions](https://discord.gg/nx9Kzrk) |

## CI & GitHub Actions

This repo includes a small workflow that lints the plugin with PHP’s built-in checker. For **public** repositories, Actions minutes are included in GitHub’s free tier for typical use; see [GitHub Actions billing](https://docs.github.com/en/billing/managing-billing-for-github-actions/about-billing-for-github-actions).

## License

Distributed under **AGPL-3.0** — see [LICENSE](LICENSE).

---

<div align="center">

<sub>Built for SnappyMail · Unsubscribe UX that inboxes and filters recognize</sub>

</div>

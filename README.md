# MR PRO FIXER – FOXY CLOUD ADB

**Complete Automated Global Wireless ADB Platform**
Brand: **MR PRO FIXER** | Product: **FOXY CLOUD ADB** | Version: `1.0.0`

- **Main Domain:** `https://mrprofixer12.com/`
- **Application Subdomain:** `https://adb.mrprofixer12.com/`
- **Android Agent:** `Mr Pro Fixer – Foxy Agent` (Kotlin / Material 3 / Android 8.0–15+)

---

## Architecture Summary

| Component | Directory | Deployment Target | Responsibility |
| --- | --- | --- | --- |
| **Control Plane & Admin Dashboard** | `cpanel-web/` | cPanel Shared Hosting (PHP 8.1+, MySQL 8/MariaDB 10.6+) | Dark-themed Dashboard, 10-step `/install` Wizard, REST APIs, Auth/RBAC, Device Management, Approval Queue, Enrollment Tokens, Diagnostics & Google Connectivity, Cron Job, Logs |
| **Railway Cloud Backend (Free Plan)** | `railway-backend/` | Railway Free Trial / Free Plan (Node.js 20 Alpine) | Lightweight single-port REST + RFC 6455 WebSocket relay (`/ws/agent`, `/ws/dashboard`), device heartbeat sync, instant admin decision push (`approved`/`rejected`/`revoked`), HMAC cPanel sync |
| **Android Agent App** | `android-agent/` | Android Studio (APK) | Device-owner consent, Keystore-encrypted identity, Wi-Fi Manual Proxy detection, HMAC trusted auto-reconnect, live WS decision handling, on-device diagnostics, Wireless Debugging launcher |
| **Optional VPS Proxy & ADB Gateway** | `vps-gateway/` | Ubuntu 24.04 LTS VPS (future upgrade) | Persistent HTTP/HTTPS `CONNECT` proxy listener, local-only ADB relay (never exposes ports 5037/5555), Nginx/Certbot/UFW/Docker deployment |
| **Automated Test Suite** | `tests/` | Local / CI | PHP integration, MySQL schema, HTTP E2E, Railway unit, live bidirectional cPanel ↔ Railway E2E, and VPS gateway tests |
| **Documentation** | `docs/` | Reference | cPanel install, DNS records, VPS activation, Android Agent build/install, Security, Troubleshooting, Testing Report |

---

## Quick Start

1. **Deploy immediately on cPanel Shared Hosting:** Follow [docs/CPANEL_INSTALLATION.md](docs/CPANEL_INSTALLATION.md) and visit `https://adb.mrprofixer12.com/install`.
2. **Configure DNS records:** Follow [docs/DNS_CONFIGURATION.md](docs/DNS_CONFIGURATION.md).
3. **Build & install Android Agent:** Open `android-agent/` in Android Studio — see [docs/ANDROID_AGENT_GUIDE.md](docs/ANDROID_AGENT_GUIDE.md).
4. **Activate VPS Gateway later (when purchased):** Run `vps-gateway/deploy/install-ubuntu.sh` — see [docs/VPS_ACTIVATION.md](docs/VPS_ACTIVATION.md).

## Honest Infrastructure Separation

- **Works immediately on cPanel Shared Hosting:** Installer wizard, MySQL database & migrations, Admin login/RBAC, Device registration & approval queue, Pre-authorized one-time enrollment tokens, Trusted HMAC auto-reconnection, Heartbeat & online/offline monitoring, Proxy configuration profiles, Audit/command/session logs, API tokens, Real-time dashboard polling.
- **Requires activating `vps-gateway/` on Ubuntu VPS:** Persistent TCP listener on your configured proxy port (HTTP/HTTPS `CONNECT`), live WebSocket relay (`/ws/`), and live remote ADB shell command execution against paired devices. Until the VPS Gateway is enabled, the dashboard explicitly displays **Gateway: Shared-Host Mode (Not Configured)** and never simulates fake devices or fake ADB output.

## Security Notes

- Zero hardcoded database passwords or API secrets.
- Installer locks itself automatically after setup via `storage/install.lock`.
- Rotate any previously exposed database password in cPanel and update `cpanel-web/config/config.php` (or `FOXY_DB_PASS` in `.env`) — no rebuild required.
- See [docs/SECURITY.md](docs/SECURITY.md) for full hardening checklist.

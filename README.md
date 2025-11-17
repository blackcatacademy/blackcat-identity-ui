# BlackCat Identity UI

Referenční frontend (React/TypeScript) pro IdentityHub + Auth flows. Cílem je mít hotové komponenty a admin konzoli:

- Profile editor, consent management, device list (napojený na `blackcat-identity`).
- Magic link / WebAuthn onboarding (přes `blackcat-auth` API a `@blackcat/auth` SDK).
- Governance dashboard (policy status, audit results).
- Observability widgets (auth event stream, metrics) -> `blackcat-observability`.

Repo je ve stadiu návrhu; roadmap definuje jednotlivé sprinty. Bude sdílet UI komponenty s budoucí admin konzolí a CLI (`blackcat-cli`).

<p align="center">
  <img src="assets/images/keysq_main.svg" alt="KEYLON SQUAD" width="300">
</p>

<h1 align="center">KEYLON SQUAD</h1>
<p align="center"><strong>Counter-Strike 2 community portal</strong></p>
<p align="center">Game servers · Player rankings · Community management</p>

<p align="center">
  <img src="assets/images/keysq_back.jpg" alt="Original KEYLON SQUAD website artwork" width="100%">
</p>

KEYLON SQUAD built this portal around its Counter-Strike servers. Players could see who was online, find a Steam profile, follow their rank, and browse server privileges. The site also gave staff views for managing servers, players, and moderation.

## Inside the portal

| Area | What the templates show |
| --- | --- |
| [Community homepage](views/index.phtml) | Server monitoring, project news, and links to the community. |
| [Rankings](views/stats.phtml) and [player profiles](views/player/profile.phtml) | Steam-linked profiles, ranks, and [performance breakdowns](views/player/stats.phtml) by weapon and map, including kills, deaths, and headshot rates. |
| [VIP store](views/store.phtml) | A storefront for server privileges and a way for players to support their favorite servers. |
| [Moderation](views/blocks.phtml) and [admin panel](views/adminpanel/) | Public block listings and staff views for players, servers, groups, VIPs, and logs. |

## What survives in this backup

The repository preserves the original Russian-language PHP templates, custom artwork, stylesheets, scripts, and bundled frontend libraries such as Bootstrap, jQuery, and Chart.js.

The original [entry point](index.php) requires an `app/` directory containing the router, controllers, models, and database layer. That directory is missing from this backup, so this snapshot cannot run on its own. Sensitive settings in [the configuration](config.php) are read from environment variables, and generated cache files are excluded.

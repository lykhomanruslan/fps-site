<p align="center">
  <img src="assets/images/keysq_main.svg" alt="KEYLON SQUAD" width="300">
</p>

<p align="center"><strong>Counter-Strike 2 community portal · Frontend demo</strong></p>
<p align="center">Game servers · Player rankings · Community management</p>

<p align="center">
  <img src="assets/images/slides/slide_1.jpg" alt="Homepage carousel artwork for server privileges" width="100%">
  <img src="assets/images/slides/slide_2.jpg" alt="Homepage carousel artwork for ban appeals" width="100%">
  <img src="assets/images/slides/slide_3.jpg" alt="Homepage carousel artwork for community feedback" width="100%">
</p>

KEYLON SQUAD built this portal around its Counter-Strike servers. Players could see who was online, find a Steam profile, follow their rank, and browse server privileges. The site also gave staff views for managing servers, players, and moderation.

## Inside the portal

| Area | What the templates show |
| --- | --- |
| [Community homepage](views/index.phtml) | Server monitoring, project news, and links to the community. |
| [Rankings](views/stats.phtml) and [player profiles](views/player/profile.phtml) | Steam-linked profiles, ranks, and [performance breakdowns](views/player/stats.phtml) by weapon and map, including kills, deaths, and headshot rates. |
| [VIP store](views/store.phtml) | A storefront for server privileges and a way for players to support their favorite servers. |
| [Moderation](views/blocks.phtml) and [admin panel](views/adminpanel/) | Public block listings and staff views for players, servers, groups, VIPs, and logs. |

## Frontend demo

Explore the original Russian-language interface through its PHP templates, custom artwork, stylesheets, and scripts. The design uses Bootstrap, jQuery, and Chart.js for its layout, interactions, and player statistics.

## Related project

Explore the Levels Ranks Web edition of the community portal in [KEYLON SQUAD · LRWeb](https://github.com/lykhomanruslan/keylon-squad-lrweb).

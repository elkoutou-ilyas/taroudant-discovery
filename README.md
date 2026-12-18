# Taroudant Discovery

**A digital guide to the places, landscapes, culture, and local experiences of Taroudant Province.**

Taroudant Discovery brings the province's destinations together in an inviting, map-led travel guide. Visitors can explore places, find stays and activities, browse photographs, and use location-aware pages to plan what to discover. It is built as a custom WordPress theme that connects editorial content with geographic data.

## What visitors can do

- Explore and search destinations by category, zone, and commune.
- Browse an interactive map with place markers and the province boundary.
- Find local stays, activities, and photographs in dedicated directories.
- Read place pages with location, source, and verification details.
- Suggest a place for review by the site team.
- Use the responsive guide on desktop and mobile.

## Run locally with Docker

This repository includes a Docker Compose setup for WordPress and MariaDB. You do not need to install PHP, MySQL, or WordPress separately. Install and start [Docker Desktop](https://docs.docker.com/desktop/) (Windows, macOS, or Linux), then open a terminal in the project folder and run:

```sh
docker compose up -d
```

On the first run Docker downloads the required images, sets up WordPress, activates the theme, and installs the starter pages, destination listings, directories, and navigation menu. Give it a short moment, then open [http://localhost:8080](http://localhost:8080). The project folder is mounted directly into WordPress, so edits saved in VS Code appear on refresh without rebuilding the containers. The local WordPress dashboard is at [http://localhost:8080/wp-admin](http://localhost:8080/wp-admin); the preview tunnel does not expose it.

After the initial setup, start the site from the project folder with the same `docker compose up -d` command. To stop it, run:

```sh
docker compose down
```

The WordPress files, database, uploaded media, and installed plugins are stored in Docker volumes and remain available after stopping the containers. The Compose stack uses development-only credentials and binds the web server to this computer (`127.0.0.1`). Do not reuse its credentials elsewhere.

## Share a temporary preview

To let someone outside your Wi-Fi view the site, start the optional Cloudflare Quick Tunnel in another terminal:

```sh
docker compose --profile preview up -d preview
docker compose logs -f preview
```

Copy the `https://….trycloudflare.com` address shown in the logs and share it. Anyone with the link can view the public pages. WordPress login and dashboard URLs are blocked through the preview link. The link is temporary and stops working when you stop the preview service or turn off Docker/the computer. Stop sharing it with:

```sh
docker compose stop preview
```

Quick Tunnels are for testing and development. They do not require a Cloudflare account or domain. See [Cloudflare Quick Tunnels](https://developers.cloudflare.com/tunnel/get-started/quick-tunnels/) for details.

## Get the project from GitHub

Install Git and Docker Desktop, then run these commands in a terminal:

```sh
git clone https://github.com/elkoutou-ilyas/taroudant-discovery.git
cd taroudant-discovery
docker compose up -d
```

Open the cloned `taroudant-discovery` folder in VS Code to edit the theme. The first start provisions the local WordPress site and activates the theme automatically.

## Project structure

```text
.
├── assets/
│   ├── css/                 # Editorial styles
│   ├── data/                # Province boundary (GeoJSON)
│   └── js/                  # Map, navigation, interface, and gallery behavior
├── inc/                     # Theme setup, content types, map API, and directory logic
│   └── data/routes.json     # Route geometry and route details
├── 404.php                 # WordPress page templates at the theme root
├── archive-*.php           # Archive templates
├── functions.php           # Theme bootstrap and asset loading
├── front-page.php          # Home page template
├── single-*.php            # Detail page templates
├── style.css               # Theme metadata and main stylesheet
├── docker-compose.yml      # Local WordPress + MariaDB environment
├── docker/
│   └── mu-plugins/         # Local preview URL handling and dashboard lockout
└── README.md
```

## Content and map data

The province boundary is stored in `assets/data/taroudant-province.geojson`; route data is in `inc/data/routes.json`. Map markers come from published WordPress entries with coordinates, through the theme's REST endpoint. Add or correct a marker by editing the corresponding entry in the WordPress dashboard.

Review place descriptions, sources, image rights, and coordinates before publishing. Visitor suggestions are submitted for administrator review and are not published automatically.

The theme loads Leaflet and marker clustering from public CDNs for map features, Google Fonts for typography, and OpenStreetMap map tiles. The theme requires WordPress 6.2 or newer and PHP 7.4 or newer; the included local Docker environment provides WordPress with PHP 8.2.

## Contributing

Changes to templates, styles, scripts, and geographic data are welcome. Keep the theme compatible with the WordPress and PHP versions listed in `style.css`, and check that map and non-map pages remain usable on mobile screens.

## License

No project license is specified yet. Add a `LICENSE` file before redistributing this project under specific reuse terms.

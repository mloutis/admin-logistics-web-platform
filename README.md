# Downstream Administrative Logistics Web Platform

This repository contains the implementation of a web platform for managing downstream administrative logistics in fuel marketing operations, as described in the associated research paper.

## Project Structure

- **frontend/** – Client-side application of the web platform:
  - `src/` – Main source code for user interface components, pages, services, and routing.
  - `components/` – Reusable interface elements used across the platform.
  - `services/` – API communication services for administrative logistics records.
  - `assets/` – Static resources used by the web application.

- **backend/** – Server-side application and database layer:
  - `app/` – Models, controllers, and backend business logic.
  - `routes/` – API route definitions.
  - `database/migrations/` – Database schema.
  - `database/seeders/` – Initial sample data for testing and demonstration.
  - `config/` – Backend configuration files.

## Backend setup

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The API base URL is expected to be `http://localhost:8000/api`.

## Frontend setup

```bash
cd frontend
npm install
npm start
```

The web application is expected to run on `http://localhost:4200`.

## Technology stack

- Angular 12
- TypeScript
- Laravel 13
- PHP
- MySQL

## Citation

If you use, adapt, or draw inspiration from this work, please cite:

> **Loutis, Mohamed** and **Aïmeur, Esma** (2026).  
> *Web-Based Information System Engineering for Downstream Administrative Logistics in Fuel Marketing Operations*.  
> Preprint, 2026.

### BibTeX

```bibtex
@article{loutis2026webbased,
  title  = {Web-Based Information System Engineering for Downstream Administrative Logistics in Fuel Marketing Operations},
  author = {Loutis, Mohamed and Aïmeur, Esma},
  year   = {2026},
  note   = {Preprint}
}
```

## License

This project is licensed under the [MIT License](LICENSE.txt).

# Client Project Tracker

A full-stack web application for a digital agency to track client projects, monitor progress, and manage priorities.

---

## 🚀 Technology Choices

| Layer      | Technology      | Reason                                                                          |
|------------|-----------------|---------------------------------------------------------------------------------|
| Backend    | Laravel 11      | Robust PHP framework with excellent ORM, validation, and REST API support       |
| Database   | MariaDB 11      | Drop-in MySQL replacement; performant, open-source, Docker-friendly             |
| Frontend   | Vanilla HTML/CSS/JS | Lightweight, zero-build-step; fully self-contained in a single Blade view  |
| Web Server | Nginx (Alpine)  | Fast, lightweight reverse proxy routing HTTP → PHP-FPM                         |
| Container  | Docker + Compose| Reproducible, isolated environment; one-command startup                         |

---

## 📋 Requirements Implemented

### Core (Required)

- ✅ **GET** `/api/projects` — List all projects
- ✅ **GET** `/api/projects/{id}` — Get a single project
- ✅ **POST** `/api/projects` — Create a project
- ✅ **PUT** `/api/projects/{id}` — Update a project
- ✅ **DELETE** `/api/projects/{id}` — Delete a project
- ✅ Frontend: Project list, create, edit, delete

### Validation
- ✅ Client Name is required
- ✅ Project Name is required
- ✅ Status must be one of: Planning, In Progress, On Hold, Completed
- ✅ Priority must be one of: Low, Medium, High
- ✅ Due Date cannot be earlier than Start Date
- ✅ Meaningful error messages returned on invalid requests (422 JSON responses)

### Bonus Features
- ✅ Search by client name, project name, or description
- ✅ Filter by Status
- ✅ Filter by Priority
- ✅ Sorting by any column (asc/desc)
- ✅ Docker Setup (this file!)

---

## 🛠 Setup & Running

### Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running

### 1. Clone the repository

```bash
git clone <your-repo-url>
cd fds
```

### 2. Build and start containers

```bash
docker compose up -d --build
```

The first run will:
- Build the PHP 8.3 + Nginx images
- Start MariaDB (with health check)
- Run database migrations automatically
- Seed the database with 12 sample projects from `test_data.json`

### 3. Open the application

```
http://localhost:8012
```

### 4. API Base URL

```
http://localhost:8012/api/projects
```

---

## 🔧 Useful Commands

```bash
# Start containers in background
make up
# or: docker compose up -d

# Stop containers
make down

# Rebuild images from scratch
make build

# Open a shell inside the app container
make shell

# Run migrations manually
make migrate

# Re-seed the database
make seed

# Fresh migration + seed (⚠️ destroys all data)
make fresh

# View live logs
make logs
```

---

## 📡 API Reference

All responses follow this envelope:

```json
{
  "success": true,
  "data": { ... },
  "message": "..."
}
```

### GET /api/projects

Query parameters:

| Parameter        | Type   | Description                                      |
|------------------|--------|--------------------------------------------------|
| `search`         | string | Search client name, project name, description    |
| `status`         | string | Filter by exact status value                     |
| `priority`       | string | Filter by exact priority value                   |
| `sort_by`        | string | Column to sort (default: `created_at`)           |
| `sort_direction` | string | `asc` or `desc` (default: `desc`)                |

### POST /api/projects / PUT /api/projects/{id}

Request body (JSON):

```json
{
  "client_name":  "Acme Corp",
  "project_name": "Website Redesign",
  "description":  "Optional description",
  "status":       "Planning",
  "priority":     "High",
  "start_date":   "2026-06-01",
  "due_date":     "2026-08-01"
}
```

### Validation Error Response (422)

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "client_name": ["The client name field is required."],
    "due_date": ["The due date field must be a date after or equal to start date."]
  }
}
```

---

## 🏗 Architecture

```
fds/
├── app/                      # Laravel application
│   ├── app/
│   │   ├── Http/Controllers/Api/ProjectController.php
│   │   └── Models/Project.php
│   ├── database/
│   │   ├── migrations/       # projects table migration
│   │   └── seeders/          # 12 sample projects
│   ├── resources/views/
│   │   └── projects.blade.php  # Single-page frontend UI
│   └── routes/
│       ├── api.php           # REST API routes
│       └── web.php           # Frontend route
├── docker/
│   ├── app/
│   │   ├── Dockerfile        # PHP 8.3-FPM Alpine image
│   │   ├── entrypoint.sh     # Auto-migrate + seed on startup
│   │   └── php.ini
│   └── nginx/
│       └── default.conf      # Nginx virtual host
├── docker-compose.yml        # Services: app, webserver, db
├── Makefile                  # Convenience commands
└── test_data.json            # Sample data (used in seeder)
```

---

## 💭 Technical Reflection

### 1. Why this implementation approach?

Laravel was chosen for the backend because it provides battle-tested patterns for REST APIs (resourceful routing, Form Request validation, Eloquent ORM) with minimal boilerplate. MariaDB is used as the database engine — it is wire-compatible with MySQL and has excellent Docker support.

For the frontend, vanilla HTML/CSS/JS was deliberately chosen over a framework like React or Vue. Since this is a single-entity CRUD application, a JavaScript framework would introduce unnecessary build complexity. The entire UI fits in a single Blade view, making it easy to understand, maintain, and modify.

### 2. What tradeoffs were made?

- **Vanilla JS over React/Vue**: Simpler toolchain at the cost of less component reusability. Appropriate given the scope.
- **Blade view over SPA**: The frontend is server-rendered HTML shell with client-side API calls — a hybrid that avoids CORS configuration without sacrificing interactivity.
- **No authentication**: Omitted as per the requirements (optional bonus). Adding it would involve Laravel Sanctum or Passport.
- **Enum validation via Rule::in() vs DB enum**: PHP-level validation ensures clean error messages even before a DB constraint fires.

### 3. What would you improve given more time?

- **Pagination**: For large datasets, add server-side pagination with a cursor or offset strategy.
- **Unit & Feature Tests**: Add PHPUnit tests covering all API endpoints, validation edge cases, and seeder integrity.
- **Authentication**: Add Laravel Sanctum for API token auth and a login UI.
- **Real-time updates**: WebSocket or SSE so changes from one tab appear instantly in another.
- **Optimistic UI updates**: Update the UI immediately on action, roll back if the API fails.
- **Audit log**: Track who changed what and when.

### 4. Most challenging part?

Ensuring the entrypoint script is resilient — the MariaDB container reports healthy before it can actually accept connections, so a double-guard (compose `healthcheck` + PHP PDO retry loop) was needed.

### 5. AI tools used?

Yes — **Google Antigravity (Claude Sonnet 4.6 Thinking)** was used as a pair programming assistant throughout the assessment. It helped with:
- Scaffolding the Laravel application structure
- Writing the Dockerfile and docker-compose.yml configuration
- Building the frontend UI with animations and responsive design
- Structuring validation logic and API response envelopes

All generated code was reviewed, understood, and verified for correctness.

---

## 📦 Docker Services

| Service    | Container   | Internal Port | External Port |
|------------|-------------|--------------|--------------|
| PHP-FPM    | fds_app     | 9000         | —            |
| Nginx      | fds_nginx   | 80           | **8012**     |
| MariaDB    | fds_db      | 3306         | 33060        |

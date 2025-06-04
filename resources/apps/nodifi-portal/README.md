# Nodifi Frontend Application

This is the main Nodifi web application, built with React, TypeScript, Vite, and Material UI. It provides a modern, responsive interface for Nodifi users, integrating authentication, API access, and a shared UI component library.

## Tech Stack

- **React** (with hooks and functional components)
- **TypeScript**
- **Vite** (for fast development and builds)
- **Material UI (MUI)** for design system and components
- **React Router** for routing
- **React Query** for data fetching and caching
- **@nodifi/auth** for authentication
- **@nodifi/client-api** for API integration
- **@nodifi/ui** for shared UI components
- **@nodifi/i18n** for internationalization

## Getting Started

### Prerequisites

- Node.js (v18+ recommended)
- Bun (for dependency management and scripts)

### Installation

1. Install dependencies:

   ```bash
   bun install
   ```

2. Start the development server:

   ```bash
   bun run dev
   ```

   The app will be available at `http://localhost:5173` by default.

3. To build for production:

   ```bash
   bun run build
   ```

4. To preview the production build:

   ```bash
   bun run preview
   ```

### Linting

Run ESLint to check for code quality issues:

```bash
bun run lint
```

## Project Structure

- `src/` – Main source code
  - `components/` – Shared React components
  - `pages/` – Route-based pages (authentication, dashboard, etc.)
  - `routes/` – Route definitions and providers
  - `constants/`, `utils/`, `types/` – Helpers and type definitions
- `public/` – Static assets
- `index.html` – Main HTML entry point

## Authentication & API

- Uses `@nodifi/auth` for authentication and session management
- API calls are made via `@nodifi/client-api`
- UI is standardized with `@nodifi/ui` components

```
 $$$$$$\                                 $$\           $$$$$$$$\ $$\                                                         $$$$$$$$\                     $$\                                               
$$  __$$\                                $$ |          $$  _____|\__|                                                        $$  _____|                    $$ |                                              
$$ /  $$ | $$$$$$$\  $$$$$$$\  $$$$$$\ $$$$$$\         $$ |      $$\ $$$$$$$\   $$$$$$\  $$$$$$$\   $$$$$$$\  $$$$$$\        $$ |      $$\   $$\  $$$$$$$\ $$$$$$$\   $$$$$$\  $$$$$$$\   $$$$$$\   $$$$$$\  
$$$$$$$$ |$$  _____|$$  _____|$$  __$$\\_$$  _|        $$$$$\    $$ |$$  __$$\  \____$$\ $$  __$$\ $$  _____|$$  __$$\       $$$$$\    \$$\ $$  |$$  _____|$$  __$$\  \____$$\ $$  __$$\ $$  __$$\ $$  __$$\ 
$$  __$$ |\$$$$$$\  \$$$$$$\  $$$$$$$$ | $$ |          $$  __|   $$ |$$ |  $$ | $$$$$$$ |$$ |  $$ |$$ /      $$$$$$$$ |      $$  __|    \$$$$  / $$ /      $$ |  $$ | $$$$$$$ |$$ |  $$ |$$ /  $$ |$$$$$$$$ |
$$ |  $$ | \____$$\  \____$$\ $$   ____| $$ |$$\       $$ |      $$ |$$ |  $$ |$$  __$$ |$$ |  $$ |$$ |      $$   ____|      $$ |       $$  $$<  $$ |      $$ |  $$ |$$  __$$ |$$ |  $$ |$$ |  $$ |$$   ____|
$$ |  $$ |$$$$$$$  |$$$$$$$  |\$$$$$$$\  \$$$$  |      $$ |      $$ |$$ |  $$ |\$$$$$$$ |$$ |  $$ |\$$$$$$$\ \$$$$$$$\       $$$$$$$$\ $$  /\$$\ \$$$$$$$\ $$ |  $$ |\$$$$$$$ |$$ |  $$ |\$$$$$$$ |\$$$$$$$\ 
\__|  \__|\_______/ \_______/  \_______|  \____/       \__|      \__|\__|  \__| \_______|\__|  \__| \_______| \_______|      \________|\__/  \__| \_______|\__|  \__| \_______|\__|  \__| \____$$ | \_______|
                                                                                                                                                                                         $$\   $$ |          
                                                                                                                                                                                         \$$$$$$  |          
                                                                                                                                                                                          \______/          
```
A React-based web application for the Asset Finance Exchange, built with TypeScript and Vite.

## Overview

Asset Finance Exchange is part of a larger Nodifi application ecosystem.

## Tech Stack

- React + TypeScript
- Vite for build tooling and development
- Material-UI components
- React Router for routing
- i18n for internationalization

## Project Structure

```
src/
  ├── app/             # Main application files
  ├── pages/           # Pages for routes
  ├── routes/          # Route definitions and components
  └── utils/           # Utility functions
```

## Getting Started

### Prerequisites

- Node.js (LTS version recommended)
- npm or bun package manager

### Installation

1. Install dependencies:

```bash
bun install
```

### Development

Start the development server:

```bash
bun run dev
```

This will start the Vite dev server with HMR (Hot Module Replacement).

### Building for Production

Build the application:

```bash
bun run build
```

The built files will be in the `dist` directory.

### Type Checking

Run TypeScript type checking:

```bash
bun run typecheck
```

### Linting

Run ESLint:

```bash
bun run lint
```

## Integration with Nodifi UI

This application uses shared components from the @nodifi/ui package, which provides:

- Common UI components
- HTML Client
- Authentication

## Development Guidelines

- Follow TypeScript best practices
- Use ESLint for code quality
- Implement proper type definitions
- Follow the established routing structure
- Use shared components from @nodifi/ui when available

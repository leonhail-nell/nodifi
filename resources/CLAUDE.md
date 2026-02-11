# Frontend Architecture

React 18 / TypeScript 5.8 / Material-UI 7 / Vite 7 frontend conventions for the Nodifi Data Platform.

## Monorepo Structure

```
resources/
├── apps/                           # Frontend applications
│   ├── customer-portal/            # @nodifi/customer-portal
│   ├── introducer-portal/          # @nodifi/introducer-portal
│   ├── nodifi-portal/              # @nodifi/nodifi-portal
│   └── asset-finance-exchange/     # @nodifi/asset-finance-exchange
└── packages/                       # Shared packages
    ├── nodifi-ui/                  # Component library (842 components)
    ├── nodifi-types/               # Auto-generated TypeScript types
    ├── nodifi-auth/                # Authentication utilities
    ├── nodifi-client-api/          # Axios HTTP client
    ├── nodifi-loaders/             # React Router data loaders
    ├── nodifi-paths/               # Type-safe route paths
    ├── nodifi-pages/               # Shared page components
    ├── nodifi-utils/               # Utility functions
    ├── nodifi-i18n/                # Internationalisation
    ├── nodifi-insights/            # AI insights components
    ├── nodifi-datadog/             # Datadog RUM integration
    ├── nodifi-eslint/              # Shared ESLint config
    └── nodifi-tsconfig/            # Shared TypeScript configs
```

## Shared Tooling Architecture

**IMPORTANT**: Development tools (ESLint, TypeScript config) are NOT installed globally. They exist as shared packages:

- **@nodifi/eslint**: Contains all linting dependencies and configs
- **@nodifi/tsconfig**: Contains base TypeScript configurations

Apps reference these via workspace protocol:

```json
{
    "devDependencies": {
        "@nodifi/eslint": "*",
        "@nodifi/tsconfig": "*"
    }
}
```

## Key Patterns

### Type Generation Workflow

```bash
# After backend DTO changes:
bun run generate  # Runs: php artisan app:generate-typescript

# Updates:
# - resources/packages/nodifi-types/src/generated.d.ts
# - resources/packages/nodifi-types/src/enums.ts
```

### React Query for Server State

```typescript
import { useQuery } from "@tanstack/react-query";
import type { App } from "@nodifi/types";

const useApplication = (id: number) => {
    return useQuery<App.Data.Applications.ApplicationData>({
        queryKey: ["application", id],
        queryFn: () => clientApi.get(`/applications/${id}`),
    });
};
```

### Form Handling (react-hook-form + Zod)

```typescript
import { useForm } from "react-hook-form";
import { zodResolver } from "@hookform/resolvers/zod";
import { applicationSchema } from "@nodifi/ui/schemas";

const { control, handleSubmit } = useForm({
    resolver: zodResolver(applicationSchema),
});
```

### React Router v7 Data Loading

```typescript
{
  path: paths.applications.application.path,
  loader: async ({ params }) =>
    await applicationLoader({ queryClient, application: params.application }),
  lazy: () => import('@/pages/Application.page').then(convertModule())
}
```

## UI Component Library (@nodifi/ui)

```
src/
├── components/     # 842 components in domain folders
│   ├── Applications/
│   ├── Forms/
│   ├── Tables/
│   ├── ConsumerAsset/
│   ├── CommercialLending/
│   └── ...
├── hooks/          # 447 custom hooks
├── schemas/        # 146 Zod validation schemas
├── providers/      # Context providers (Auth, Theme, Platform)
├── themes/         # Material-UI customisation
└── utils/          # Component utilities
```

## Quick Reference Patterns

### React Query Hook Pattern

```typescript
import { clientApi } from "@nodifi/client-api";
import { useQuery, useMutation, useQueryClient } from "@tanstack/react-query";

// Query hook
export const useFeature = (id?: string) => {
    return useQuery<App.Data.Feature.FeatureData>({
        queryKey: ["features", id],
        queryFn: () => clientApi.get(`features/${id}`),
        enabled: !!id,
    });
};

// Mutation hook
export const useCreateFeature = () => {
    const queryClient = useQueryClient();

    return useMutation({
        mutationFn: (data: CreateFeatureData) =>
            clientApi.post("features", data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ["features"] });
        },
    });
};
```

### Form Component Pattern

```typescript
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Stack, TextField } from '@mui/material';
import { Controller, useForm } from 'react-hook-form';
import { featureSchema, FeatureSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const FeatureForm = () => {
  const { control, handleSubmit, formState: { errors, isValid } } = useForm<FeatureSchemaType>({
    resolver: zodResolver(featureSchema),
    mode: 'onChange',
  });

  return (
    <Stack spacing={2}>
      <FieldWrapper
        fieldId="name"
        label="Name"
        renderField={(error) => (
          <Controller
            control={control}
            name="name"
            render={({ field }) => (
              <TextField {...field} error={!!error} />
            )}
          />
        )}
      />
      <Button type="submit" disabled={!isValid}>Submit</Button>
    </Stack>
  );
};
```

## TypeScript Import Conventions

```typescript
// 1. External libraries
import { zodResolver } from "@hookform/resolvers/zod";
import { Button, Stack, TextField } from "@mui/material";
import { useQuery } from "@tanstack/react-query";
import { useCallback } from "react";
import { Controller, useForm } from "react-hook-form";
import { useNavigate } from "react-router";

// 2. @nodifi packages
import { clientApi } from "@nodifi/client-api";
import { t } from "@nodifi/i18n";
import { SomeEnum } from "@nodifi/types";

// 3. Relative imports (../../)
import { useFeature } from "../../hooks";
import { featureSchema } from "../../schemas";
import { FieldWrapper } from "../Forms/FieldWrapper/FieldWrapper.component";
```

## React Query Key Conventions

```typescript
["applications"][("applications", applicationId)][ // List all applications // Single application
    ("applications", applicationId, "details")
][("applications", applicationId, "notes")][("users", "accessible-users")][ // Application with expanded data // Application notes // Accessible users list
    ("users", "current")
]["lenders"][("features", featureId)]; // Current user // All lenders // Single feature
```

## Code Quality Standards

### TypeScript Standards

- **No `any` or `unknown` types**: Create proper interfaces
- **Explicit typing**: All functions must have return types
- **Generated types**: Use `@nodifi/types` for API contracts

### ESLint Rules

- No `any` types (enforced)
- No unused imports (auto-removed)
- React hooks rules (enforced)
- Prettier integration (formatting)

## Creating New Frontend Features

1. **Add shared components** to `@nodifi/ui` if reusable
2. **Create Zod schema** in `@nodifi/ui/schemas`
3. **Create React Query hooks** for data fetching
4. **Use generated types** from `@nodifi/types`
5. **Run quality checks**: `bun run lint && bun run typecheck`

## Testing (Vitest)

```bash
bun run test:vitest
```

Tests located in `@nodifi/ui/src/tests/` and alongside components as `*.test.tsx` files.

## Common Issues & Solutions

### "eslint: command not found"

**Cause**: ESLint is in `@nodifi/eslint`, not globally installed.
**Solution**: Verify `@nodifi/eslint: "*"` in package.json, then `bun install --linker=hoisted`

### Type errors after backend changes

**Cause**: TypeScript types not regenerated.
**Solution**: `bun run generate` then restart TypeScript server

### Module resolution errors

**Cause**: Bun installed without hoisted linker.
**Solution**: `rm -rf node_modules && bun install --linker=hoisted`

## Frontend Gotchas

### Bun Package Management

**CRITICAL**: Always use hoisted linker for ALL Bun operations:

```bash
bun install --linker=hoisted
bun add --linker=hoisted package-name
```

### Component File Naming

```
ComponentName.component.tsx  # React component
useHookName.ts               # Custom hook
schemaName.schema.ts         # Zod schema
```

### Enum Imports

```typescript
// Import enums from @nodifi/types
import { EnumsApplicationsApplicationFormType } from "@nodifi/types";
```

## Performance Notes

- **React Query**: 1-minute stale time, disabled window refocus
- **Code Splitting**: Route-based lazy loading in frontend
- **Asset CDN**: Public S3 bucket for static assets

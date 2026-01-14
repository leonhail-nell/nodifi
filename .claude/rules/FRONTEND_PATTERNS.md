# Frontend Development Patterns

## Component Location Logic

When creating/finding components:
- **Shared components**: `resources/packages/nodifi-ui/src/components/{Domain}/`
- **App-specific pages**: `resources/apps/{app}/src/pages/`
- **Shared pages**: `resources/packages/nodifi-pages/src/`

## Hook Location Logic

When creating/finding hooks:
- **All shared hooks**: `resources/packages/nodifi-ui/src/hooks/`
- **Export via**: `resources/packages/nodifi-ui/src/hooks/index.ts`

## Schema Location Logic

When creating/finding Zod schemas:
- **All schemas**: `resources/packages/nodifi-ui/src/schemas/`
- **Export via**: `resources/packages/nodifi-ui/src/schemas/index.ts`

## Type Location Logic

- **Generated types**: `resources/packages/nodifi-types/src/generated.d.ts`
- **Generated enums**: `resources/packages/nodifi-types/src/enums.ts`
- **Regenerate with**: `bun run generate`

## Route Location Logic

| App | Routes File |
|-----|-------------|
| customer-portal | `resources/apps/customer-portal/src/routes/` |
| introducer-portal | `resources/apps/introducer-portal/src/routes/` |
| nodifi-portal | `resources/apps/nodifi-portal/src/routes/` |
| asset-finance-exchange | `resources/apps/asset-finance-exchange/src/routes/` |

## Common Component Imports

```typescript
// MUI components
import { Button, Stack, TextField, Box, Typography } from '@mui/material';

// Form handling
import { Controller, useForm, useWatch } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';

// React Query
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';

// Router
import { useNavigate, useParams } from 'react-router';

// Internal packages
import { clientApi } from '@nodifi/client-api';
import { t } from '@nodifi/i18n';
import { SomeEnum, TypeOfSomeEnum } from '@nodifi/types';

// Internal UI components
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { useCurrentUser, useApplication } from '../../hooks';
import { someSchema, SomeSchemaType } from '../../schemas';
```

## API Client Usage

```typescript
// GET request
const data = await clientApi.get('applications/123');

// POST request
const result = await clientApi.post('applications', { data });

// PATCH request
await clientApi.patch(`applications/${id}`, { data });

// DELETE request
await clientApi.delete(`applications/${id}`);
```

## Form Pattern with FieldWrapper

```typescript
<FieldWrapper
  fieldId="fieldName"
  label="Field Label"
  error={!!errors.fieldName}
  errorMessage={errors.fieldName?.message}
  renderField={(error) => (
    <Controller
      control={control}
      name="fieldName"
      render={({ field }) => (
        <TextField {...field} error={!!error} />
      )}
    />
  )}
/>
```

## Notification Pattern

```typescript
import { useNotifications } from '../../providers';

const { addNotification } = useNotifications();

// Success
addNotification({ title: 'Success message', severity: 'success' });

// Error
addNotification({ title: 'Error message', severity: 'error' });
```

## Data Loading Pattern

```typescript
// In route definition
{
  path: paths.feature.path,
  loader: async ({ params }) =>
    await featureLoader({ queryClient, id: params.id }),
  lazy: () => import('@/pages/Feature.page').then(convertModule())
}

// In loader file
export const featureLoader = async ({ queryClient, id }) => {
  return queryClient.fetchQuery({
    queryKey: ['features', id],
    queryFn: () => clientApi.get(`features/${id}`),
  });
};
```

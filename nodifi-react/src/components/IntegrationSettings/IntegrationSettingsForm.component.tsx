import { FieldWrapper } from '@/components';
import { IntegrationSettingSchemaType } from '@/schemas';
import { Stack, TextField } from '@mui/material';
import { capitalize, lowerCase } from 'lodash';
import { useFormContext } from 'react-hook-form';

export const IntgerationSettingsForm = ({ fieldNames }: { fieldNames: string[] }) => {
  const {
    formState: { errors },
    register,
  } = useFormContext<IntegrationSettingSchemaType>();

  if (!fieldNames.length) {
    return null;
  }

  return (
    <Stack spacing={1}>
      {fieldNames.map((field) => (
        <FieldWrapper
          key={field}
          fieldId={field}
          label={capitalize(lowerCase(field))}
          error={!!errors.credentials?.[field]}
          errorMessage={
            errors.credentials?.[field]?.message
              ? `${capitalize(lowerCase(field))} is ${errors.credentials?.[field]?.message}`
              : undefined
          }
          renderField={(error) => <TextField {...register(`credentials.${field}`)} error={error} />}
        />
      ))}
    </Stack>
  );
};

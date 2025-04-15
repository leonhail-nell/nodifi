import { Autocomplete, Stack, TextField } from '@mui/material';
import { AccountSettingsIntegrationsEnumsFieldType } from '@nodifi/types';
import { useFormContext } from 'react-hook-form';
import { IntegrationSettingSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const IntegrationSettingsForm = ({
  fields,
}: {
  fields: App.AccountSettings.Integrations.Data.Responses.FieldData[];
}) => {
  const {
    formState: { errors },
    register,
    setValue,
  } = useFormContext<IntegrationSettingSchemaType>();

  return (
    <Stack spacing={1}>
      {fields.map((field) => (
        <FieldWrapper
          key={field.name}
          fieldId={field.name}
          label={field.label}
          error={!!errors.credentials?.[field.name]}
          errorMessage={errors.credentials?.[field.name]?.message}
          renderField={(error) => (
            <>
              {field.type === AccountSettingsIntegrationsEnumsFieldType.Text && (
                <TextField {...register(`credentials.${field.name}`)} error={error} />
              )}

              {field.type === AccountSettingsIntegrationsEnumsFieldType.Password && (
                <TextField
                  {...register(`credentials.${field.name}`)}
                  placeholder={field.isMaskingInput ? '••••••••' : ''}
                  error={error}
                  type="password"
                />
              )}

              {field.type === AccountSettingsIntegrationsEnumsFieldType.Email && (
                <TextField
                  {...register(`credentials.${field.name}`)}
                  error={error}
                  type="email"
                  placeholder={field.isMaskingInput ? '••••••••' : ''}
                />
              )}

              {field.type === AccountSettingsIntegrationsEnumsFieldType.Phone && (
                <TextField
                  {...register(`credentials.${field.name}`)}
                  error={error}
                  type="tel"
                  placeholder={field.isMaskingInput ? '••••••••' : ''}
                />
              )}

              {field.type === AccountSettingsIntegrationsEnumsFieldType.Select && (
                <Autocomplete
                  value={field.options.find((o) => o.value === field.value)}
                  getOptionLabel={(option) => option.label}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  onChange={(_, option) => {
                    setValue(`credentials.${field.name}`, option?.value ?? '');
                  }}
                  options={field.options}
                  renderInput={(params) => <TextField {...params} error={error} />}
                />
              )}
            </>
          )}
        />
      ))}
    </Stack>
  );
};

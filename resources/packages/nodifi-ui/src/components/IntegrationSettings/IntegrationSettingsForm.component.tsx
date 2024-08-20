import { FieldWrapper } from '@/components';
import { IntegrationSettingsAggregatorOptions, IntegrationSettingsSecuredFields } from '@/constants';
import { IntegrationSettingSchemaType } from '@/schemas';
import { VisibilityOffOutlined, VisibilityOutlined } from '@mui/icons-material';
import { Autocomplete, InputAdornment, Stack, TextField } from '@mui/material';
import { capitalize, lowerCase } from 'lodash';
import { useEffect, useState } from 'react';
import { useFormContext } from 'react-hook-form';

export const IntegrationSettingsForm = ({ fieldNames }: { fieldNames: string[] }) => {
  const [hidePassword, setHidePassword] = useState<string[]>(IntegrationSettingsSecuredFields);

  const {
    formState: { errors },
    register,
    resetField,
    reset,
    setValue,
  } = useFormContext<IntegrationSettingSchemaType>();

  useEffect(() => {
    if (fieldNames) {
      resetField('credentials');
      reset();
    }
  }, [fieldNames, resetField, reset]);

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
          renderField={(error) =>
            field === 'aggregator' ? (
              <Autocomplete
                getOptionLabel={(option) => option.label}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                onChange={(_, option) => {
                  setValue(`credentials.${field}`, option?.value ?? '');
                }}
                options={IntegrationSettingsAggregatorOptions}
                renderInput={(params) => <TextField {...params} error={error} />}
              />
            ) : (
              <TextField
                {...register(`credentials.${field}`)}
                error={error}
                InputProps={{
                  endAdornment: IntegrationSettingsSecuredFields.includes(field) ? (
                    <InputAdornment
                      position="end"
                      sx={{ cursor: 'pointer' }}
                      onClick={() =>
                        setHidePassword((prev) => {
                          if (prev.some((p) => p === field)) {
                            return prev.filter((p) => p !== field);
                          }

                          return [...prev, field];
                        })
                      }
                    >
                      {hidePassword.includes(field) ? <VisibilityOffOutlined /> : <VisibilityOutlined />}
                    </InputAdornment>
                  ) : null,
                }}
                type={hidePassword.includes(field) ? 'password' : 'text'}
              />
            )
          }
        />
      ))}
    </Stack>
  );
};

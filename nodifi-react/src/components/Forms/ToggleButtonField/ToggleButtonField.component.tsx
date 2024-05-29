import { ToggleButtonGroup } from '@mui/material';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { ToggleButtonFieldProps } from './ToggleButtonField.types';

export const ToggleButtonField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  children,
  onChange,
  shouldUnregister,
  clearable = false,
  ...rest
}: ToggleButtonFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      shouldUnregister={shouldUnregister}
      render={({ field: { onChange: setFormState, ...field } }) => (
        <ToggleButtonGroup
          onChange={(e, d) => {
            onChange?.(e, d);
            if (d === null && !clearable) return undefined;
            setFormState(d);
          }}
          fullWidth
          exclusive
          size="medium"
          {...rest}
          {...field}
        >
          {children}
        </ToggleButtonGroup>
      )}
    />
  );
};

import { ToggleButtonGroup } from '@mui/material';
import { ComponentPropsWithRef } from 'react';
import { Control, Controller, ControllerProps, FieldPath, FieldValues } from 'react-hook-form';

interface ToggleButtonFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends ComponentPropsWithRef<typeof ToggleButtonGroup> {
  name: TName;
  clearable?: boolean;
  shouldUnregister?: ControllerProps['shouldUnregister'];
  control: Control<TFieldValues>;
}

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
            if (d === null && !clearable) return undefined;
            setFormState(d);
            onChange?.(e, d);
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

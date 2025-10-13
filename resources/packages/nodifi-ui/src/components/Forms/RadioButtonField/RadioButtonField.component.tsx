import { StackProps } from '@mui/material';
import { ReactElement } from 'react';
import { Control, Controller, ControllerProps, FieldPath, FieldValues } from 'react-hook-form';
import { RadioButtonGroup } from './RadioButtonGroup.component';

export interface RadioButtonFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> {
  name: TName;
  onChange?: (value: string) => void;
  control: Control<TFieldValues>;
  shouldUnregister?: ControllerProps['shouldUnregister'];
  children: ReactElement[];
  sx?: StackProps['sx'];
}

export const RadioButtonField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  onChange,
  children,
  shouldUnregister,
  sx,
}: RadioButtonFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      shouldUnregister={shouldUnregister}
      render={({ field: { onChange: fieldOnChange, value } }) => (
        <RadioButtonGroup
          value={value}
          onChange={(_e, value) => {
            onChange?.(value);
            fieldOnChange(value);
          }}
          sx={sx}
        >
          {children}
        </RadioButtonGroup>
      )}
    />
  );
};

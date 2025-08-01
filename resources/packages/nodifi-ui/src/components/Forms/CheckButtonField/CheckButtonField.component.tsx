import { ReactElement } from 'react';
import { Control, Controller, ControllerProps, FieldPath, FieldValues } from 'react-hook-form';
import { CheckButtonGroup } from './CheckButtonGroup.component';

export interface CheckButtonFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> {
  name: TName;
  control: Control<TFieldValues>;
  shouldUnregister?: ControllerProps['shouldUnregister'];
  children: ReactElement[] | ReactElement;
}

export const CheckButtonField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  children,
  shouldUnregister,
}: CheckButtonFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      shouldUnregister={shouldUnregister}
      render={({ field: { onChange, value } }) => (
        <CheckButtonGroup value={value} onChange={(_e, value) => onChange(value)}>
          {children}
        </CheckButtonGroup>
      )}
    />
  );
};

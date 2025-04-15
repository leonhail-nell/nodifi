import { Button, ButtonProps, FormControlLabel } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { CheckboxField } from './CheckboxField.component';

interface ContainedCheckboxProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<ButtonProps, 'name' | 'onChange'> {
  label: string;
  checked: boolean;
  name: TName;
  control: Control<TFieldValues>;
}

export const ContainedCheckbox = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  label,
  checked,
  name,
  control,
  ...rest
}: ContainedCheckboxProps<TFieldValues, TName>) => {
  return (
    <Button
      variant={'outlined'}
      {...rest}
      sx={(theme) => ({
        width: '100%',
        padding: 0,
        justifyContent: 'flex-start',
        borderColor: checked ? theme.palette.primary.main : theme.palette.grey[300],
      })}
    >
      <FormControlLabel
        label={label}
        control={<CheckboxField control={control} name={name} sx={{ paddingLeft: 0, paddingY: 0 }} disableRipple />}
        sx={{
          flexGrow: 1,
          margin: 0,
          paddingX: '12px',
          paddingY: '14px',
        }}
      />
    </Button>
  );
};

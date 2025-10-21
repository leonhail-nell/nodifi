import { FormControlLabel, InputAdornment } from '@mui/material';
import { FieldPath, FieldValues } from 'react-hook-form';
import { CheckboxField } from './CheckboxField.component';
import { CurrencyField, CurrencyFieldProps } from './CurrencyField.component';

export interface ICurrencyFieldWithCheckbox<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends CurrencyFieldProps<TFieldValues, TName> {
  checkboxName: TName;
  checkboxLabel: string;
}

export const CurrencyFieldWithCheckbox = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  checkboxName,
  checkboxLabel,
  ...rest
}: ICurrencyFieldWithCheckbox<TFieldValues, TName>) => {
  return (
    <CurrencyField
      {...rest}
      // We must overwrite all the slotProps to ensure the component is rendered correctly
      // This is because the slotProp types do not easily allow merging of nested objects...
      slotProps={{
        htmlInput: {
          name: checkboxName,
          style: { textAlign: 'right', paddingRight: '8px' },
          sx: (theme) => ({
            textAlign: 'right',
            paddingRight: 1,
            borderRight: theme.palette.grey[300],
            borderRightStyle: 'solid',
            borderRightWidth: 1,
          }),
          inputMode: 'numeric',
        },
        input: {
          name: rest.name,
          sx: { paddingRight: 0 },
          startAdornment: <InputAdornment position="start">$</InputAdornment>,
          endAdornment: (
            <InputAdornment
              position="end"
              sx={(theme) => ({
                backgroundColor: rest.disabled ? theme.palette.grey[200] : theme.palette.grey[50],
                paddingLeft: 1.5,
                marginLeft: 0,
                maxHeight: '40px',
              })}
            >
              <FormControlLabel
                label={checkboxLabel}
                control={<CheckboxField control={rest.control} name={checkboxName} disabled={rest.disabled} />}
              />
            </InputAdornment>
          ),
        },
      }}
    />
  );
};

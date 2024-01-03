import { FormControl, FormHelperText, FormLabel, Stack } from '@mui/material';
import { FieldWrapperProps } from './';
import { Counter } from './FieldWrapperCounter.component';

export const FieldWrapper = ({
  fieldId,
  label,
  errorMessage,
  helpText,
  renderField,
  error = false,
  counter = false,
  length = 0,
  maxLength = 0,
  ...rest
}: FieldWrapperProps) => {
  return (
    <FormControl fullWidth {...rest}>
      <Stack display={'flex'} flexDirection={'row'} justifyContent={'space-between'}>
        <FormLabel id={`${fieldId}Label`} htmlFor={fieldId} sx={{ marginBottom: 0.5 }}>
          {label}
        </FormLabel>
        {counter && <Counter length={length} maxLength={maxLength} />}
      </Stack>
      {renderField && renderField(error)}
      <FormHelperText id={`${fieldId}Helper`} error={error} sx={{ marginTop: 0.5, mx: 0 }}>
        {errorMessage || helpText || ' '}
      </FormHelperText>
    </FormControl>
  );
};

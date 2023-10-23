import { FormControl, FormHelperText, FormLabel } from '@mui/material';
import { FieldWrapperProps } from './';

export const FieldWrapper = ({
  fieldId,
  label,
  errorMessage,
  helpText,
  children,
  error = false,
}: FieldWrapperProps) => {
  return (
    <FormControl fullWidth>
      <FormLabel id={`${fieldId}Label`} htmlFor={fieldId} sx={{ marginBottom: 0.5 }}>
        {label}
      </FormLabel>
      {children}
      <FormHelperText id={`${fieldId}Helper`} error={error} sx={{ marginTop: 0.5, mx: 0 }}>
        {errorMessage || helpText || ' '}
      </FormHelperText>
    </FormControl>
  );
};

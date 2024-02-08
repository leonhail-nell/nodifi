import { InfoOutlined } from '@mui/icons-material';
import { FormControl, FormHelperText, FormLabel, Stack, Tooltip } from '@mui/material';
import { FieldWrapperProps } from './';
import { Counter } from './FieldWrapperCounter.component';

export const FieldWrapper = ({
  fieldId,
  label,
  errorMessage,
  helpText,
  tooltip,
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
        {!tooltip && counter && <Counter length={length} maxLength={maxLength} />}
        {!counter && tooltip && (
          <Tooltip placement={'top'} title={tooltip}>
            <InfoOutlined fontSize={'small'} color={'info'} />
          </Tooltip>
        )}
      </Stack>
      {renderField && renderField(error)}
      <FormHelperText id={`${fieldId}Helper`} error={error} sx={{ marginTop: 0.5, mx: 0 }}>
        {errorMessage || helpText || ' '}
      </FormHelperText>
    </FormControl>
  );
};

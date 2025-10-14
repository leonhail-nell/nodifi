import InfoOutlined from '@mui/icons-material/InfoOutlined';
import {
  FormControl,
  FormControlProps,
  FormHelperText,
  FormLabel,
  FormLabelProps,
  Stack,
  Tooltip,
  TooltipProps,
} from '@mui/material';
import { ReactNode } from 'react';
import { Counter } from './FieldWrapperCounter.component';

export interface FieldWrapperProps extends FormControlProps {
  fieldId: string;
  label?: string;
  renderField?: (error: boolean, id: string) => ReactNode;
  error?: boolean;
  helpText?: string;
  errorMessage?: string;
  counter?: boolean;
  length?: number;
  maxLength?: number;
  tooltip?: TooltipProps['title'];
  disableHelperText?: boolean;
  labelAdornment?: ReactNode;
  labelProps?: FormLabelProps;
}

export const FieldWrapper = ({
  fieldId,
  label,
  errorMessage,
  helpText,
  tooltip,
  renderField,
  disableHelperText = false,
  error = false,
  counter = false,
  maxLength = 0,
  length,
  labelAdornment,
  labelProps,
  ...rest
}: FieldWrapperProps) => {
  return (
    <FormControl fullWidth {...rest} data-testid={`${fieldId}-container`}>
      <Stack display={'flex'} flexDirection={'row'} justifyContent={'space-between'}>
        <FormLabel htmlFor={fieldId} sx={{ marginBottom: 0.5 }} {...labelProps}>
          {label}
        </FormLabel>
        {labelAdornment && labelAdornment}
        {!tooltip && counter && <Counter length={length} maxLength={maxLength} />}
        {!counter && tooltip && (
          <Tooltip placement={'top'} title={tooltip}>
            <InfoOutlined fontSize={'small'} color={'info'} />
          </Tooltip>
        )}
      </Stack>
      {renderField && renderField(error, fieldId)}
      {!disableHelperText && (
        <FormHelperText error={error} sx={{ marginTop: 0.5, mx: 0 }}>
          {errorMessage || helpText || ' '}
        </FormHelperText>
      )}
    </FormControl>
  );
};

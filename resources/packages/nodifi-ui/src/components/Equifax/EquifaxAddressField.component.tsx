import { Stack } from '@mui/material';
import { LayoutGridProps } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper, FieldWrapperProps } from '../Forms/FieldWrapper/FieldWrapper.component';
import { EquifaxManualAddressForm } from './EquifaxManualAddressForm.component';

const ADDRESS_FIELD_DEFAULT = 'address';

interface EquifaxAddressFielddProps extends FieldWrapperProps {
  name?: string;
  breakPoints?: LayoutGridProps['breakPoints'];
}

export const EquifaxAddressField = ({
  name = ADDRESS_FIELD_DEFAULT,
  label = 'Address',
  breakPoints,
  ...rest
}: EquifaxAddressFielddProps) => {
  return (
    <FieldWrapper
      label={label}
      disableHelperText
      {...rest}
      renderField={() => (
        <Stack data-testid={`${name}-container`}>
          <EquifaxManualAddressForm name={name} breakPoints={breakPoints} />
        </Stack>
      )}
    />
  );
};

import { Stack, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { EquifaxBeneficialOwnershipFormSchemaType } from '../../schemas';
import { LayoutGrid, LayoutGridProps } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../Forms/MaskedField.component';

export interface EquifaxBeneficialOwnershipFormProps {
  breakPoints?: LayoutGridProps['breakPoints'];
}

export const EquifaxBeneficialOwnershipForm = ({
  breakPoints = { xs: 12, sm: 6, md: 3 },
}: EquifaxBeneficialOwnershipFormProps) => {
  const {
    formState: { errors },
    control,
  } = useFormContext<EquifaxBeneficialOwnershipFormSchemaType>();

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={breakPoints}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography>
            Enter an Australian Company Number (ACN) to retrieve the beneficial ownership structure.
          </Typography>
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId={'acn'}
            label={'ACN'}
            error={!!errors.acn}
            errorMessage={errors.acn?.message}
            renderField={(error) => (
              <MaskedField id={'acn'} control={control} name={'acn'} error={error} format={'### ### ###'} />
            )}
          ></FieldWrapper>
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};

import { Stack, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { EquifaxCompanyFileCurrentFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../Forms/MaskedField.component';

export const EquifaxCompanyFileCurrentForm = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<EquifaxCompanyFileCurrentFormSchemaType>();

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography>Enter an Australian Company Number (ACN) to retrieve the company file current report.</Typography>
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

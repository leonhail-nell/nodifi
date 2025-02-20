import { FieldWrapper, LayoutGrid, LayoutGridItem, MaskedField } from '@/components';
import { EquifaxCompanyFileCurrentFormSchemaType } from '@/schemas';
import { Stack } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const EquifaxCompanyFileCurrentForm = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<EquifaxCompanyFileCurrentFormSchemaType>();

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'acn'}
            label={'Australian Company Number'}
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

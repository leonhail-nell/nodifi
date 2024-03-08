import {
  CommercialEntityForm,
  CommercialEntitySchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  ToggleButtonField,
} from '@/components';
import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const AddBusiness = <O,>({
  existingBusinessOptions,
  isTrust = false,
  isSpv = false,
}: {
  existingBusinessOptions?: Array<O>;
  isTrust?: boolean;
  isSpv?: boolean;
}) => {
  const {
    control,
    register,
    watch,
    formState: { errors },
  } = useFormContext<CommercialEntitySchemaType>();

  const selectExisting = watch('selectExisting');

  return (
    <Stack spacing={1}>
      <LayoutGrid breakPoints={{ xs: 12 }}>
        {isSpv && (
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'spvPurpose'}
              label={'What is the purpose of this SPV'}
              error={!!errors.selectExisting}
              errorMessage={errors.selectExisting?.message}
              renderField={() => <TextField {...register('spvPurpose')} />}
            />
          </LayoutGridItem>
        )}

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          <FieldWrapper
            fieldId={'selectExisting'}
            error={!!errors.selectExisting}
            errorMessage={errors.selectExisting?.message}
            renderField={() => (
              <ToggleButtonField id={'selectExisting'} name={'selectExisting'} control={control} exclusive>
                <ToggleButton value={false}>Create New</ToggleButton>
                <ToggleButton value={true}>Select Existing</ToggleButton>
              </ToggleButtonField>
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>

      {selectExisting ? (
        <Stack spacing={2}>
          <Typography variant="h4">Select Existing</Typography>

          <Autocomplete options={existingBusinessOptions ?? []} renderInput={(params) => <TextField {...params} />} />
        </Stack>
      ) : (
        <Stack spacing={2}>
          <Typography variant="h4">New Entity</Typography>

          <CommercialEntityForm isTrust={isTrust} />
        </Stack>
      )}
    </Stack>
  );
};

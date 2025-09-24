import { Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat } from '../../../constants';
import { IndividualIncomeBusinessDetailsFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../../Forms/MaskedField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

type AddSelfEmployedFormBusinessDetailsProps = {
  situation?: TypeOfNodifiEnumValuesIncomeSituation;
};

export const AddSelfEmployedFormBusinessDetails = ({ situation }: AddSelfEmployedFormBusinessDetailsProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
  } = useFormContext<IndividualIncomeBusinessDetailsFormSchemaType>();

  const gstRegistered = watch('individualIncomeBusinessDetails.gstRegistered');

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Business Details</Typography>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          label={'Business Name'}
          fieldId={'businessName'}
          error={!!errors.individualIncomeBusinessDetails?.businessName}
          errorMessage={errors.individualIncomeBusinessDetails?.businessName?.message}
          renderField={() => (
            <TextField id={'businessName'} {...register('individualIncomeBusinessDetails.businessName')} />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12, sm: 3 }}>
          <FieldWrapper
            label={'ABN'}
            fieldId={'abn'}
            error={!!errors.individualIncomeBusinessDetails?.abn}
            errorMessage={errors.individualIncomeBusinessDetails?.abn?.message}
            renderField={(error, id) => (
              <MaskedField
                id={id}
                control={control}
                name={'individualIncomeBusinessDetails.abn'}
                error={error}
                format={'## ### ### ###'}
                fullWidth
              />
            )}
          />
        </LayoutGridItem>

        <FieldWrapper
          label={'Nature of Business'}
          fieldId={'natureOfBusiness'}
          error={!!errors.individualIncomeBusinessDetails?.natureOfBusiness}
          errorMessage={errors.individualIncomeBusinessDetails?.natureOfBusiness?.message}
          renderField={() => (
            <TextField id={'natureOfBusiness'} {...register('individualIncomeBusinessDetails.natureOfBusiness')} />
          )}
        />

        {situation === NodifiEnumValuesIncomeSituation.Current && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 3 }}>
            <FieldWrapper
              fieldId={'gstRegistered'}
              label={'GST Registered'}
              error={!!errors.individualIncomeBusinessDetails?.gstRegistered}
              errorMessage={errors.individualIncomeBusinessDetails?.gstRegistered?.message}
              renderField={() => (
                <ToggleButtonField
                  id={'gstRegistered'}
                  name={'individualIncomeBusinessDetails.gstRegistered'}
                  control={control}
                  exclusive
                  clearable
                >
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />
          </LayoutGridItem>
        )}

        {situation === NodifiEnumValuesIncomeSituation.Current && gstRegistered && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 3 }}>
            <FieldWrapper
              fieldId={'gstDateRegistered'}
              label={'Date Registered'}
              error={!!errors.individualIncomeBusinessDetails?.gstDateRegistered}
              errorMessage={errors.individualIncomeBusinessDetails?.gstDateRegistered?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="individualIncomeBusinessDetails.gstDateRegistered"
                  render={({ field }) => (
                    <DesktopDatePicker
                      {...field}
                      disableFuture
                      format={DateFormat.DAY_MONTH_YEAR}
                      slotProps={{
                        textField: {
                          error: !!errors.individualIncomeBusinessDetails?.gstDateRegistered,
                          id: 'gstDateRegistered',
                        },
                      }}
                    />
                  )}
                />
              )}
            />
          </LayoutGridItem>
        )}

        {situation === NodifiEnumValuesIncomeSituation.Current && (
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <AddressField name={'individualIncomeBusinessDetails.address'} fieldId={'address'} label={'Address'} />
          </LayoutGridItem>
        )}
      </LayoutGrid>
    </Stack>
  );
};

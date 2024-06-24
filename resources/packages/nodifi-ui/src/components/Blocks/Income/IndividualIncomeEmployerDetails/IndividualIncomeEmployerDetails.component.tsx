import { AddressField, FieldWrapper, LayoutGrid, LayoutGridItem } from '@/components';
import { IndividualIncomeEmployerDetailsFormSchemaType } from '@/schemas';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

type IndividualIncomeEmployerDetailsProps = {
  situation: Extract<TypeOfNodifiEnumValuesIncomeSituation, 'Current' | 'Previous'>;
};

export const IndividualIncomeEmployerDetails = ({ situation }: IndividualIncomeEmployerDetailsProps) => {
  const {
    formState: { errors },
    register,
  } = useFormContext<IndividualIncomeEmployerDetailsFormSchemaType>();

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Employer Details</Typography>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          label={'Employer Name'}
          fieldId={'employerName'}
          error={!!errors.individualIncomeEmployerDetails?.employerName}
          errorMessage={errors.individualIncomeEmployerDetails?.employerName?.message}
          renderField={() => (
            <TextField id={'employerName'} {...register('individualIncomeEmployerDetails.employerName')} />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12, sm: 3 }}>
          <FieldWrapper
            label={'ABN'}
            fieldId={'abn'}
            error={!!errors.individualIncomeEmployerDetails?.abn}
            errorMessage={errors.individualIncomeEmployerDetails?.abn?.message}
            renderField={() => <TextField id={'abn'} {...register('individualIncomeEmployerDetails.abn')} />}
          />
        </LayoutGridItem>

        <FieldWrapper
          label={'Nature of Business'}
          fieldId={'natureOfBusiness'}
          error={!!errors.individualIncomeEmployerDetails?.natureOfBusiness}
          errorMessage={errors.individualIncomeEmployerDetails?.natureOfBusiness?.message}
          renderField={() => (
            <TextField id={'natureOfBusiness'} {...register('individualIncomeEmployerDetails.natureOfBusiness')} />
          )}
        />

        {situation === NodifiEnumValuesIncomeSituation.Current && (
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <AddressField name={'address'} fieldId={'address'} label={'Address'} />
          </LayoutGridItem>
        )}
      </LayoutGrid>

      {NodifiEnumValuesIncomeSituation.Current === situation && (
        <>
          <Stack spacing={1}>
            <Typography variant={'h6'}>Contact Person</Typography>

            <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
              <FieldWrapper
                label={'Name'}
                fieldId={'name'}
                error={!!errors.individualIncomeEmployerDetails?.contactPerson?.name}
                errorMessage={errors.individualIncomeEmployerDetails?.contactPerson?.name?.message}
                renderField={() => (
                  <TextField id={'name'} {...register('individualIncomeEmployerDetails.contactPerson.name')} />
                )}
              />

              <FieldWrapper
                label={'Landline'}
                fieldId={'landline'}
                error={!!errors.individualIncomeEmployerDetails?.contactPerson?.landline}
                errorMessage={errors.individualIncomeEmployerDetails?.contactPerson?.landline?.message}
                renderField={() => (
                  <TextField id={'landline'} {...register('individualIncomeEmployerDetails.contactPerson.landline')} />
                )}
              />

              <FieldWrapper
                label={'Direct Mobile'}
                fieldId={'directMobile'}
                error={!!errors.individualIncomeEmployerDetails?.contactPerson?.directMobile}
                errorMessage={errors.individualIncomeEmployerDetails?.contactPerson?.directMobile?.message}
                renderField={() => (
                  <TextField
                    id={'directMobile'}
                    {...register('individualIncomeEmployerDetails.contactPerson.directMobile')}
                  />
                )}
              />
            </LayoutGrid>
          </Stack>
        </>
      )}
    </Stack>
  );
};

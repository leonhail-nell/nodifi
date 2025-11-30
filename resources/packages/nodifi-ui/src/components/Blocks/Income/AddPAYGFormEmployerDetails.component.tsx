import { Stack, TextField, Typography } from '@mui/material';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useCallback } from 'react';
import { useFormContext, useWatch } from 'react-hook-form';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { IndividualIncomeEmployerDetailsFormSchemaType } from '../../../schemas';
import { AbnLookupDrawer, AbnLookupDrawerProps } from '../../AbnLookup/AbnLookupDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { AbnField } from '../../Forms/AbnField.component';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../../Forms/MaskedPhoneField.component';

type AddPAYGFormEmployerDetailsProps = {
  situation?: TypeOfNodifiEnumValuesIncomeSituation;
};

export const AddPAYGFormEmployerDetails = ({ situation }: AddPAYGFormEmployerDetailsProps) => {
  const [open, close] = useModal(Modal.SearchAbnDrawer);
  const {
    formState: { errors },
    control,
    register,
    setValue,
  } = useFormContext<IndividualIncomeEmployerDetailsFormSchemaType>();

  const abn = useWatch({ control, name: 'individualIncomeEmployerDetails.abn' });

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('individualIncomeEmployerDetails.employerName', selected.legalEntityName ?? '');
      setValue('individualIncomeEmployerDetails.abn', selected.abn ?? '');
      close();
    },
    [close, setValue]
  );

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

        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            label={'ABN'}
            fieldId={'abn'}
            error={!!errors.individualIncomeEmployerDetails?.abn}
            errorMessage={errors.individualIncomeEmployerDetails?.abn?.message}
            renderField={(error, id) => (
              <AbnField
                id={id}
                name={'individualIncomeEmployerDetails.abn'}
                control={control}
                error={error}
                onSearch={open}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <AddressField name={'individualIncomeEmployerDetails.address'} fieldId={'address'} label={'Address'} />
        </LayoutGridItem>
      </LayoutGrid>

      {situation !== NodifiEnumValuesIncomeSituation.Previous && (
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
              renderField={(error, id) => (
                <MaskedPhoneField
                  id={id}
                  name={'individualIncomeEmployerDetails.contactPerson.landline'}
                  control={control}
                  error={error}
                />
              )}
            />

            <FieldWrapper
              label={'Direct Mobile'}
              fieldId={'directMobile'}
              error={!!errors.individualIncomeEmployerDetails?.contactPerson?.directMobile}
              errorMessage={errors.individualIncomeEmployerDetails?.contactPerson?.directMobile?.message}
              renderField={(error, id) => (
                <MaskedPhoneField
                  id={id}
                  name={'individualIncomeEmployerDetails.contactPerson.directMobile'}
                  control={control}
                  error={error}
                />
              )}
            />
          </LayoutGrid>
        </Stack>
      )}

      <AbnLookupDrawer onSelected={handleSelectAbn} value={abn} />
    </Stack>
  );
};

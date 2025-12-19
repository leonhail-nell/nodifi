import { FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { PersonalDetailsFormSchemaType } from '../../../../schemas';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../../../Forms/AddressField/AddressField.component';
import { CheckboxField } from '../../../Forms/CheckboxField.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../../../Forms/MaskedPhoneField.component';

interface PersonalDetailsFormProps {
  showSoleTrader?: boolean;
}

export const PersonalDetailsForm = ({ showSoleTrader = false }: PersonalDetailsFormProps) => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<{ personalDetails: PersonalDetailsFormSchemaType }>();

  return (
    <Stack>
      <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
          error={!!errors.personalDetails?.firstName}
          errorMessage={errors.personalDetails?.firstName?.message}
          renderField={(error) => (
            <TextField id={'firstName'} {...register('personalDetails.firstName')} error={error} />
          )}
        />

        <FieldWrapper
          fieldId={'middleName'}
          label={'Middle Name'}
          error={!!errors.personalDetails?.middleName}
          errorMessage={errors.personalDetails?.middleName?.message}
          renderField={(error) => (
            <TextField id={'middleName'} {...register('personalDetails.middleName')} error={error} />
          )}
        />

        <FieldWrapper
          fieldId={'lastName'}
          label={'Last Name'}
          error={!!errors.personalDetails?.lastName}
          errorMessage={errors.personalDetails?.lastName?.message}
          renderField={(error) => <TextField id={'lastName'} {...register('personalDetails.lastName')} error={error} />}
        />

        <FieldWrapper
          fieldId={'phone'}
          label={'Phone Number'}
          error={!!errors.personalDetails?.phone}
          errorMessage={errors.personalDetails?.phone?.message}
          renderField={(error) => (
            <MaskedPhoneField id={'phone'} control={control} name={'personalDetails.phone'} error={error} />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12, md: 8 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.personalDetails?.email}
            errorMessage={errors.personalDetails?.email?.message}
            renderField={(error) => <TextField id={'email'} {...register('personalDetails.email')} error={error} />}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <AddressField name={'personalDetails.address'} fieldId={'address'} label={'Current Address'} />
        </LayoutGridItem>

        {showSoleTrader && (
          <LayoutGridItem breakPoints={{ xs: 12 }} spacing={2}>
            <Typography variant={'h4'}>Sole Trader</Typography>

            <FormControlLabel
              label={'This individual operates as a sole trader entity'}
              control={<CheckboxField control={control} name={'personalDetails.isSoleTrader'} />}
              sx={{ ml: 1 }}
            />
          </LayoutGridItem>
        )}
      </LayoutGrid>
    </Stack>
  );
};

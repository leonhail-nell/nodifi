import { AddressField, FieldWrapper, LayoutGrid, LayoutGridItem, PersonalDetailsSchemaType } from '@/components';
import { Stack, TextField } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export type PersonalDetailsForm = {
  personalDetails: PersonalDetailsSchemaType;
};

export const PersonalDetailsForm = () => {
  const {
    formState: { errors },
    register,
  } = useFormContext<{ personalDetails: PersonalDetailsSchemaType }>();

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
          fieldId={'contactNumber'}
          label={'Phone Number'}
          error={!!errors.personalDetails?.contactNumber}
          errorMessage={errors.personalDetails?.contactNumber?.message}
          renderField={(error) => (
            <TextField id={'contactNumber'} {...register('personalDetails.contactNumber')} error={error} />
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
          <AddressField fieldId={'address'} label={'Current Address'} />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'role'}
            label={'Role'}
            error={!!errors.personalDetails?.role}
            errorMessage={errors.personalDetails?.role?.message}
            renderField={(error) => <TextField id={'role'} {...register('personalDetails.role')} error={error} />}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};

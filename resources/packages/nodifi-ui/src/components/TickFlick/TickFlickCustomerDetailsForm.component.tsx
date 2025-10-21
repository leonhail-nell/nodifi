import { Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { TickFlickCustomerDetailsFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export interface ITickFlickCustomerDetailsForm {
  customerDetails: TickFlickCustomerDetailsFormSchemaType;
}

export const TickFlickCustomerDetailsForm = () => {
  const {
    register,
    formState: { errors },
  } = useFormContext<{ customerDetails: TickFlickCustomerDetailsFormSchemaType }>();

  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Customer Details</Typography>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
          error={!!errors.customerDetails?.firstName}
          errorMessage={errors.customerDetails?.firstName?.message}
          renderField={(error) => <TextField {...register('customerDetails.firstName')} error={error} />}
        />
        <FieldWrapper
          fieldId={'lastName'}
          label={'Last Name'}
          error={!!errors.customerDetails?.lastName}
          errorMessage={errors.customerDetails?.lastName?.message}
          renderField={(error) => <TextField {...register('customerDetails.lastName')} error={error} />}
        />
        <FieldWrapper
          fieldId={'mobileNumber'}
          label={'Mobile Number'}
          error={!!errors.customerDetails?.mobileNumber}
          errorMessage={errors.customerDetails?.mobileNumber?.message}
          renderField={(error) => <TextField {...register('customerDetails.mobileNumber')} error={error} />}
        />
        <FieldWrapper
          fieldId={'otherContactNumber'}
          label={'Other Contact Number'}
          error={!!errors.customerDetails?.otherContactNumber}
          errorMessage={errors.customerDetails?.otherContactNumber?.message}
          renderField={(error) => <TextField {...register('customerDetails.otherContactNumber')} error={error} />}
        />
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.customerDetails?.email}
            errorMessage={errors.customerDetails?.email?.message}
            renderField={(error) => <TextField {...register('customerDetails.email')} error={error} />}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'submissionNotes'}
            label={'Submission Notes'}
            error={!!errors.customerDetails?.submissionNotes}
            errorMessage={errors.customerDetails?.submissionNotes?.message}
            renderField={(error) => (
              <TextField {...register('customerDetails.submissionNotes')} error={error} multiline rows={2} />
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};

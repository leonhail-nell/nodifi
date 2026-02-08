import { Box, Stack, TextField } from '@mui/material';
import { Control, FieldErrors, UseFormRegister } from 'react-hook-form';
import { CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../../Forms/MaskedPhoneField.component';

interface NewContactFormProps {
  control: Control<CreateDealSchemaType>;
  register: UseFormRegister<CreateDealSchemaType>;
  errors: FieldErrors<CreateDealSchemaType>;
  isSubmitting?: boolean;
}

export const NewContactForm = ({ control, register, errors, isSubmitting }: NewContactFormProps) => {
  return (
    <Box
      sx={(theme) => ({
        backgroundColor: theme.palette.grey[100],
        borderRadius: 1,
        p: 2,
        '& .MuiInputBase-root': {
          backgroundColor: theme.palette.common.white,
        },
      })}
    >
      <Stack spacing={2}>
        <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId="applicant.newContact.firstName"
            label="First Name"
            error={!!errors.applicant?.newContact?.firstName}
            errorMessage={errors.applicant?.newContact?.firstName?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                disabled={isSubmitting}
                {...register('applicant.newContact.firstName')}
              />
            )}
          />
          <FieldWrapper
            fieldId="applicant.newContact.middleName"
            label="Middle Name"
            error={!!errors.applicant?.newContact?.middleName}
            errorMessage={errors.applicant?.newContact?.middleName?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                disabled={isSubmitting}
                {...register('applicant.newContact.middleName')}
              />
            )}
          />
          <FieldWrapper
            fieldId="applicant.newContact.lastName"
            label="Last Name"
            error={!!errors.applicant?.newContact?.lastName}
            errorMessage={errors.applicant?.newContact?.lastName?.message}
            renderField={(error, id) => (
              <TextField id={id} error={error} disabled={isSubmitting} {...register('applicant.newContact.lastName')} />
            )}
          />
          <FieldWrapper
            fieldId="applicant.newContact.phone"
            label="Phone"
            error={!!errors.applicant?.newContact?.phone}
            errorMessage={errors.applicant?.newContact?.phone?.message}
            renderField={(error) => (
              <MaskedPhoneField
                id="applicant.newContact.phone"
                control={control}
                name="applicant.newContact.phone"
                error={error}
                disabled={isSubmitting}
              />
            )}
          />
          <FieldWrapper
            fieldId="applicant.newContact.email"
            label="Email"
            error={!!errors.applicant?.newContact?.email}
            errorMessage={errors.applicant?.newContact?.email?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                disabled={isSubmitting}
                type="email"
                {...register('applicant.newContact.email')}
              />
            )}
          />
        </LayoutGrid>
      </Stack>
    </Box>
  );
};

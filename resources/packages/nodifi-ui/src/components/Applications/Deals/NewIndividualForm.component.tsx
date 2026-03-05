import { Box, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { LayoutGridItem } from '@nodifi/ui/src/components';
import { Control, FieldErrors, UseFormRegister, useWatch } from 'react-hook-form';
import { CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../../Forms/MaskedPhoneField.component';

interface NewIndividualFormProps {
  control: Control<CreateDealSchemaType>;
  register: UseFormRegister<CreateDealSchemaType>;
  errors: FieldErrors<CreateDealSchemaType>;
  isSubmitting?: boolean;
}

export const NewIndividualForm = ({ control, register, errors, isSubmitting }: NewIndividualFormProps) => {
  const isSoleTrader = useWatch({ control, name: 'applicant.newIndividual.isSoleTrader' });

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
        <Typography variant="h4">New Contact</Typography>

        <LayoutGrid container rowSpacing={1} columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId="applicant.newIndividual.firstName"
            label="First Name"
            error={!!errors.applicant?.newIndividual?.firstName}
            errorMessage={errors.applicant?.newIndividual?.firstName?.message}
            labelAdornment={
              <Typography variant="small" fontStyle={'italic'}>
                Required
              </Typography>
            }
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                disabled={isSubmitting}
                {...register('applicant.newIndividual.firstName')}
              />
            )}
          />
          <FieldWrapper
            fieldId="applicant.newIndividual.middleName"
            label="Middle Name"
            error={!!errors.applicant?.newIndividual?.middleName}
            errorMessage={errors.applicant?.newIndividual?.middleName?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                disabled={isSubmitting}
                {...register('applicant.newIndividual.middleName')}
              />
            )}
          />
          <FieldWrapper
            fieldId="applicant.newIndividual.lastName"
            label="Last Name"
            error={!!errors.applicant?.newIndividual?.lastName}
            errorMessage={errors.applicant?.newIndividual?.lastName?.message}
            labelAdornment={
              <Typography variant="small" fontStyle={'italic'}>
                Required
              </Typography>
            }
            renderField={(error, id) => (
              <TextField
                id={id}
                error={error}
                disabled={isSubmitting}
                {...register('applicant.newIndividual.lastName')}
              />
            )}
          />
          <FieldWrapper
            fieldId="applicant.newIndividual.phone"
            label="Phone"
            error={!!errors.applicant?.newIndividual?.phone}
            errorMessage={errors.applicant?.newIndividual?.phone?.message}
            renderField={(error) => (
              <MaskedPhoneField
                id="applicant.newIndividual.phone"
                control={control}
                name="applicant.newIndividual.phone"
                error={error}
                disabled={isSubmitting}
              />
            )}
          />
          <LayoutGridItem size={'grow'}>
            <FieldWrapper
              fieldId="applicant.newIndividual.email"
              label="Email"
              error={!!errors.applicant?.newIndividual?.email}
              errorMessage={errors.applicant?.newIndividual?.email?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  error={error}
                  disabled={isSubmitting}
                  type="email"
                  {...register('applicant.newIndividual.email')}
                />
              )}
            />
          </LayoutGridItem>
          {isSoleTrader && (
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FormControlLabel
                label={'Sole Trader'}
                control={<CheckboxField control={control} name="applicant.newIndividual.isSoleTrader" disabled />}
              />
            </LayoutGridItem>
          )}
        </LayoutGrid>
      </Stack>
    </Box>
  );
};

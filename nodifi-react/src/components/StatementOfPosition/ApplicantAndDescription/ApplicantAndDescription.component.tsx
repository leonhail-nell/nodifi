import { FieldWrapper, LayoutGrid } from '@/components';
import { TextField } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const ApplicantAndDescription = () => {
  const {
    formState: { errors },
    register,
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  return (
    <LayoutGrid container breakPoints={{ xs: 12 }}>
      <FieldWrapper
        fieldId="nameOfApplicant"
        label="Name of Applicant"
        error={!!errors.input?.nameOfApplicant}
        errorMessage={errors.input?.nameOfApplicant?.message}
        renderField={(error) => <TextField error={error} id={'applicantName'} {...register('input.nameOfApplicant')} />}
      />
      <FieldWrapper
        fieldId="description"
        label="Description"
        error={!!errors.input?.description}
        errorMessage={errors.input?.description?.message}
        renderField={(error) => (
          <TextField error={error} id={'description'} {...register('input.description')} multiline minRows={2} />
        )}
      />
    </LayoutGrid>
  );
};

import { FieldWrapper, LayoutGrid } from '@/components';
import { TextField } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { StatementOfPositionFormSchemaType } from '../StatementOfPosition.schema';

export const ApplicantAndDescription = () => {
  const {
    formState: { errors },
    register,
  } = useFormContext<StatementOfPositionFormSchemaType>();

  return (
    <LayoutGrid container breakPoints={{ xs: 12 }}>
      <FieldWrapper
        fieldId="nameOfApplicant"
        label="Name of Applicant"
        error={!!errors.nameOfApplicant}
        errorMessage={errors.nameOfApplicant?.message}
        renderField={(error) => <TextField error={error} id={'applicantName'} {...register('nameOfApplicant')} />}
      />
      <FieldWrapper
        fieldId="description"
        label="Description"
        error={!!errors.description}
        errorMessage={errors.description?.message}
        renderField={(error) => (
          <TextField error={error} id={'description'} {...register('description')} multiline minRows={2} />
        )}
      />
    </LayoutGrid>
  );
};

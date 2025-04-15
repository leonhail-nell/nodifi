import { TextField } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { TemplateDetailsFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const TemplateDetailsForm = () => {
  const {
    formState: { errors },
    watch,
    register,
  } = useFormContext<{ templateDetails: TemplateDetailsFormSchemaType }>();

  const name = watch('templateDetails.name');
  const description = watch('templateDetails.description');

  return (
    <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
      <FieldWrapper
        fieldId="templateName"
        label="Template Name"
        length={name.length}
        maxLength={32}
        counter
        error={!!errors.templateDetails?.name}
        errorMessage={errors.templateDetails?.name?.message}
        renderField={(error) => (
          <TextField
            id="templateName"
            sx={{ flexGrow: 1 }}
            {...register('templateDetails.name')}
            inputProps={{ maxLength: 32 }}
            error={error}
          />
        )}
      />
      <FieldWrapper
        fieldId="templateDescription"
        label="Template Description"
        length={description.length}
        maxLength={64}
        counter
        error={!!errors.templateDetails?.description}
        errorMessage={errors.templateDetails?.description?.message}
        renderField={(error) => (
          <TextField
            id="description"
            sx={{ flexGrow: 1 }}
            {...register('templateDetails.description')}
            inputProps={{ maxLength: 64 }}
            error={error}
          />
        )}
      />
    </LayoutGrid>
  );
};

import { TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { CreateGroupSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const CreateGroupForm = () => {
  const methods = useFormContext<CreateGroupSchemaType>();

  const {
    formState: { errors },
    register,
  } = methods;

  return (
    <LayoutGrid container spacing={2} breakPoints={{ xs: 12 }}>
      <FieldWrapper
        fieldId={'Name'}
        label={'First Name'}
        error={!!errors?.name}
        errorMessage={errors?.name?.message}
        labelAdornment={
          <Typography variant="small" fontStyle={'italic'}>
            Required
          </Typography>
        }
        renderField={(error, id) => <TextField id={id} error={error} {...register('name')} />}
      />
      <FieldWrapper
        fieldId={'groupSummary'}
        label={'Group Summary'}
        error={!!errors?.groupSummary}
        errorMessage={errors?.groupSummary?.message}
        renderField={(error) => (
          <TextField id={'groupSummary'} {...register('groupSummary')} rows={4} multiline error={error} />
        )}
      />
    </LayoutGrid>
  );
};

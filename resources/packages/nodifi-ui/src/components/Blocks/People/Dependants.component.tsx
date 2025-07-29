import { Stack, Typography } from '@mui/material';
import { useEffect } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { DependantsSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../../Forms/MaskedNumberField.component';

export type Dependants = {
  dependants: DependantsSchemaType;
};

export const Dependants = ({ showDescription }: { showDescription?: boolean }) => {
  const {
    watch,
    control,
    formState: { errors },
  } = useFormContext<Dependants>();

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'dependants.ageOfDependants',
  });

  const numberOfDependants = watch('dependants.numberOfDependants');

  useEffect(() => {
    if (numberOfDependants === '') return;

    const newVal = Number(numberOfDependants || '0');
    const oldVal = fields.length;

    if (newVal > oldVal) {
      for (let i = oldVal; i < newVal; i++) {
        append({ age: '' }, { shouldFocus: false });
      }
    } else {
      for (let i = oldVal; i > newVal; i--) {
        remove(i - 1);
      }
    }
  }, [numberOfDependants, append, remove, fields.length]);

  return (
    <Stack spacing={{ xs: 0, sm: 1 }}>
      <Typography variant="h3">Dependants</Typography>
      {showDescription && (
        <Typography color={'textSecondary'}>
          A dependant is an individual such as another family member under the age of 18 who relies on the applicant(s)
          for financial support.
        </Typography>
      )}

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId="numberOfDependants"
          label="Number of Dependants"
          error={!!errors.dependants?.numberOfDependants?.message}
          errorMessage={errors.dependants?.numberOfDependants?.message}
          renderField={(error) => (
            <MaskedNumberField
              id={'numberOfDependants'}
              control={control}
              maxValue={20}
              name="dependants.numberOfDependants"
              error={error}
            />
          )}
        />
      </LayoutGrid>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }} data-testid="ageOfDependants">
        {fields.map((field, index) => (
          <FieldWrapper
            key={field.id}
            fieldId="ageOfDependants"
            label={`Age of Dependant ${index + 1}`}
            error={!!errors.dependants?.ageOfDependants?.[index]?.age?.message}
            errorMessage={errors.dependants?.ageOfDependants?.[index]?.age?.message}
            renderField={(error) => (
              <MaskedNumberField
                control={control}
                maxValue={100}
                error={error}
                id={`dependants.ageOfDependants.${index}.age`}
                name={`dependants.ageOfDependants.${index}.age`}
              />
            )}
          />
        ))}
      </LayoutGrid>
    </Stack>
  );
};

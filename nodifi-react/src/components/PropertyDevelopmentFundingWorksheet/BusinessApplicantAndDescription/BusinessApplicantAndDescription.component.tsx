import { FieldWrapper, LayoutGrid } from '@/components';
import { Autocomplete, ListItem, ListItemText, TextField, createFilterOptions } from '@mui/material';
import { memo } from 'react';
import { useFormContext } from 'react-hook-form';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../PropertyDevelopmentFundingWorksheet.schema';

export interface BusinessApplicantAndDescriptionProps {
  existingBusinesses?: App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData[];
}

const ExistingBusinessOption = memo(
  ({ option, ...props }: { option: App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData }) => (
    <ListItem {...props} disablePadding>
      <ListItemText primary={option.name} />
    </ListItem>
  )
);

export const BusinessApplicantAndDescription = ({ existingBusinesses }: BusinessApplicantAndDescriptionProps) => {
  const {
    formState: { errors },
    register,
    setValue,
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const filter = createFilterOptions<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData>();

  return (
    <LayoutGrid container breakPoints={{ xs: 12 }} columnSpacing={3} rowSpacing={1}>
      {existingBusinesses ? (
        <FieldWrapper
          fieldId={'existingBusiness'}
          label={'Entity'}
          error={!!errors.businessId}
          errorMessage={errors.businessId?.message}
          renderField={(error) => (
            <Autocomplete
              id={'existingBusiness'}
              getOptionLabel={(option) => option.name}
              isOptionEqualToValue={(option, value) => option.id === value.id}
              onChange={(_, selected) => {
                setValue('businessId', selected?.id ?? '');
              }}
              renderOption={(props, option) => <ExistingBusinessOption key={option.id} {...props} option={option} />}
              options={existingBusinesses}
              filterOptions={(options, params) => filter(options, params)}
              renderInput={(params) => <TextField {...params} error={error} />}
            />
          )}
        />
      ) : (
        <FieldWrapper
          fieldId={'calculatorName'}
          label={'Name'}
          error={!!errors.calculatorName}
          errorMessage={errors.calculatorName?.message}
          renderField={(error) => <TextField error={error} id={'calculatorName'} {...register('calculatorName')} />}
        />
      )}

      <FieldWrapper
        fieldId={'address'}
        label={'Address'}
        error={!!errors.description}
        errorMessage={errors.description?.message}
        renderField={(error) => <TextField error={error} id={'address'} {...register('address')} />}
      />
      <FieldWrapper
        fieldId={'description'}
        label={'Description'}
        error={!!errors.description}
        errorMessage={errors.description?.message}
        renderField={(error) => (
          <TextField error={error} id={'description'} {...register('description')} multiline minRows={2} />
        )}
      />
    </LayoutGrid>
  );
};

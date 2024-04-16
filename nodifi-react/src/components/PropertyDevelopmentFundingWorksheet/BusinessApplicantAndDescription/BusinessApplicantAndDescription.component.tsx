import { FieldWrapper, LayoutGrid } from '@/components';
import { Autocomplete, ListItem, ListItemText, TextField, createFilterOptions } from '@mui/material';
import { memo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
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
    control,
  } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();

  const filter = createFilterOptions<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData>();

  return (
    <LayoutGrid container breakPoints={{ xs: 12 }} columnSpacing={3} rowSpacing={1}>
      {existingBusinesses ? (
        <FieldWrapper
          fieldId={'existingBusiness'}
          label={'Entity'}
          error={!!errors.input?.businessId}
          errorMessage={errors.input?.businessId?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'input.businessId'}
              render={({ field: { value, onChange, ref, ...field } }) => (
                <Autocomplete
                  id={'existingBusiness'}
                  getOptionLabel={(option) => option.name}
                  isOptionEqualToValue={(option, value) => option.id === value.id}
                  value={existingBusinesses.find((business) => business.id === value) ?? null}
                  onChange={(_, selected) => {
                    onChange(selected?.id ?? '');
                  }}
                  renderOption={(props, option) => (
                    <ExistingBusinessOption key={option.id} {...props} option={option} />
                  )}
                  options={existingBusinesses}
                  {...field}
                  filterOptions={(options, params) => filter(options, params)}
                  renderInput={(params) => <TextField {...params} error={error} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      ) : (
        <FieldWrapper
          fieldId={'calculatorName'}
          label={'Name'}
          error={!!errors.input?.calculatorName}
          errorMessage={errors.input?.calculatorName?.message}
          renderField={(error) => (
            <TextField error={error} id={'calculatorName'} {...register('input.calculatorName')} />
          )}
        />
      )}

      <FieldWrapper
        fieldId={'address'}
        label={'Address'}
        error={!!errors.input?.description}
        errorMessage={errors.input?.description?.message}
        renderField={(error) => <TextField error={error} id={'address'} {...register('input.address')} />}
      />
      <FieldWrapper
        fieldId={'description'}
        label={'Description'}
        error={!!errors.input?.description}
        errorMessage={errors.input?.description?.message}
        renderField={(error) => (
          <TextField error={error} id={'description'} {...register('input.description')} multiline minRows={2} />
        )}
      />
    </LayoutGrid>
  );
};

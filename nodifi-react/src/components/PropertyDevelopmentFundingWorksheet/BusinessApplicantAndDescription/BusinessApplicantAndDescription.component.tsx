import { FieldWrapper, LayoutGrid } from '@/components';
import { getBusinessPrimaryLabel } from '@/utils';
import { Autocomplete, ListItem, ListItemText, TextField, createFilterOptions } from '@mui/material';
import { memo } from 'react';
import { useFormContext } from 'react-hook-form';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../PropertyDevelopmentFundingWorksheet.schema';

export interface BusinessApplicantAndDescriptionProps {
  existingBusinesses?: App.ApplicationForms.Data.Responses.BusinessData[];
}

const ExistingBusinessOption = memo(
  ({ option, ...props }: { option: App.ApplicationForms.Data.Responses.BusinessData }) => (
    <ListItem {...props} disablePadding>
      <ListItemText primary={getBusinessPrimaryLabel(option)} />
    </ListItem>
  )
);

export const BusinessApplicantAndDescription = ({ existingBusinesses }: BusinessApplicantAndDescriptionProps) => {
  const {
    formState: { errors },
    register,
    setValue,
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const filter = createFilterOptions<App.ApplicationForms.Data.Responses.BusinessData>();

  return (
    <LayoutGrid container breakPoints={{ xs: 12 }}>
      {existingBusinesses ? (
        <FieldWrapper
          fieldId={'existingBusiness'}
          label={'Entity'}
          error={!!errors.businessId}
          errorMessage={errors.businessId?.message}
          renderField={(error) => (
            <Autocomplete
              id={'existingBusiness'}
              getOptionLabel={(option) => getBusinessPrimaryLabel(option)}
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

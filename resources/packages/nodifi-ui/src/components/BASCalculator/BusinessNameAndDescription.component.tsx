import { Autocomplete, ListItem, ListItemText, TextField, createFilterOptions } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsKind } from '@nodifi/types';
import { memo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { BusinessActivityStatementFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface BusinessNameAndDescriptionProps {
  existingBusinesses?: App.Calculators.Data.PartyData[];
}

const ExistingBusinessOption = memo(({ option, ...props }: { option: App.Calculators.Data.PartyData }) => (
  <ListItem {...props} disablePadding>
    <ListItemText primary={option.name} />
  </ListItem>
));

export const BusinessNameAndDescription = ({ existingBusinesses }: BusinessNameAndDescriptionProps) => {
  const {
    formState: { errors },
    register,
    control,
    setValue,
  } = useFormContext<{ input: BusinessActivityStatementFormSchemaType }>();

  const filter = createFilterOptions<App.Calculators.Data.PartyData>();

  return (
    <LayoutGrid container breakPoints={{ xs: 12 }} columnSpacing={3} rowSpacing={1}>
      {existingBusinesses ? (
        <FieldWrapper
          fieldId={'existingBusiness'}
          label={'Entity'}
          error={!!errors.input?.selectedBusiness}
          errorMessage={errors.input?.selectedBusiness?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'input.selectedBusiness'}
              render={({ field: { value, onChange, ref, ...field } }) => (
                <Autocomplete
                  id={'selectedBusiness'}
                  getOptionLabel={(option) => option.name}
                  isOptionEqualToValue={(option, value) => option.id === value.id}
                  value={value ?? null}
                  onChange={(_, selected) => {
                    onChange(selected || null);
                    setValue('input.name', selected?.name ?? '');
                  }}
                  getOptionKey={(option) => option.id}
                  renderOption={(props, option) => (
                    <ExistingBusinessOption {...props} key={option.id} option={option} />
                  )}
                  options={existingBusinesses}
                  {...field}
                  filterOptions={(options, params) => filter(options, params)}
                  renderInput={(params) => <TextField {...params} error={error} inputRef={ref} />}
                  groupBy={(option) =>
                    option.kind.id === EnumsKind.Business || option.kind.id === EnumsKind.Person
                      ? t(option.kind.id, { ns: 'commercialFeasibility' })
                      : option.kind.name
                  }
                />
              )}
            />
          )}
        />
      ) : (
        <FieldWrapper
          fieldId={'name'}
          label={'Name'}
          error={!!errors.input?.name}
          errorMessage={errors.input?.name?.message}
          renderField={(error) => <TextField error={error} id={'name'} {...register('input.name')} />}
        />
      )}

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

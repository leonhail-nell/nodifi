import { FieldWrapper, LayoutGrid } from '@/components';
import { StatementOfPositionFormSchemaType } from '@/schemas';
import { Autocomplete, ListItem, ListItemText, TextField } from '@mui/material';
import { memo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export interface ApplicantAndDescriptionProps {
  availableApplicants?: App.Calculators.Data.PartyData[];
}

const ExistingApplicantOption = memo(({ option, ...props }: { option: App.Calculators.Data.PartyData }) => (
  <ListItem {...props} disablePadding>
    <ListItemText primary={option.name} />
  </ListItem>
));

export const ApplicantAndDescription = ({ availableApplicants }: ApplicantAndDescriptionProps) => {
  const {
    control,
    formState: { errors },
    register,
    setValue,
  } = useFormContext<{ input: StatementOfPositionFormSchemaType }>();

  return (
    <LayoutGrid container breakPoints={{ xs: 12 }} columnSpacing={3} rowSpacing={1}>
      {availableApplicants ? (
        <FieldWrapper
          fieldId={'parties'}
          label={'Entity'}
          error={!!errors.input?.parties}
          errorMessage={errors.input?.parties?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'input.parties'}
              render={({ field: { value, onChange, ref, ...field } }) => (
                <Autocomplete
                  id={'parties'}
                  getOptionLabel={(option) => option.name}
                  isOptionEqualToValue={(option, value) => option.id === value.id}
                  value={
                    availableApplicants?.filter((applicant) =>
                      value.map((party) => party?.id || '').includes(applicant.id)
                    ) ?? []
                  }
                  onChange={(_, selected) => {
                    onChange(selected);
                    setValue('input.name', selected.map((party) => party.name).join(', ') ?? '');
                  }}
                  getOptionKey={(option) => option.id}
                  renderOption={(props, option) => (
                    <ExistingApplicantOption {...props} key={option.id} option={option} />
                  )}
                  options={availableApplicants}
                  {...field}
                  renderInput={(params) => <TextField {...params} error={error} inputRef={ref} />}
                  multiple
                  selectOnFocus
                  clearOnBlur
                  limitTags={4}
                />
              )}
            />
          )}
        />
      ) : (
        <FieldWrapper
          fieldId="name"
          label="Name of Applicant"
          error={!!errors.input?.name}
          errorMessage={errors.input?.name?.message}
          renderField={(error) => <TextField error={error} id={'name'} {...register('input.name')} />}
        />
      )}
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

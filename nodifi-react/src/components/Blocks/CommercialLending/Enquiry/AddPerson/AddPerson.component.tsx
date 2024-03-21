import {
  AddPersonSchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  PersonalDetails,
  ToggleButtonField,
} from '@/components';
import { getPersonPrimaryLabel, getPersonSecondaryLabel, handlePersonOption } from '@/utils';
import {
  Autocomplete,
  ListItem,
  ListItemText,
  Stack,
  TextField,
  ToggleButton,
  Typography,
  createFilterOptions,
} from '@mui/material';
import { memo } from 'react';
import { useFormContext } from 'react-hook-form';

export interface PersonAddProps {
  showRoleField?: boolean;
  existingPeople?: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[];
}

const ExistingContactOption = memo(
  ({ option }: { option: App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData }) => {
    return (
      <ListItemText
        key={option.id}
        primary={getPersonPrimaryLabel(option)}
        secondary={getPersonSecondaryLabel(option)}
        secondaryTypographyProps={{
          variant: 'small',
        }}
      />
    );
  }
);

export const AddPerson = ({ showRoleField = false, existingPeople = [] }: PersonAddProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<AddPersonSchemaType>();

  const selectExisting = watch('selectExisting');

  const filter = createFilterOptions<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData>();

  return (
    <LayoutGrid rowSpacing={1} breakPoints={{ xs: 12 }}>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <FieldWrapper
          fieldId={'selectExisting'}
          error={!!errors.selectExisting}
          errorMessage={errors.selectExisting?.message}
          renderField={() => (
            <ToggleButtonField id={'selectExisting'} name={'selectExisting'} control={control} exclusive>
              <ToggleButton value={false}>Create New</ToggleButton>
              <ToggleButton value={true}>Select Existing</ToggleButton>
            </ToggleButtonField>
          )}
        />
      </LayoutGridItem>

      {selectExisting ? (
        <Stack spacing={2}>
          <FieldWrapper
            fieldId={'existingContact'}
            label={'Existing Contact'}
            error={!!errors.personId}
            errorMessage={errors.personId?.message}
            renderField={(error) => (
              <Autocomplete
                getOptionLabel={handlePersonOption}
                isOptionEqualToValue={(option, value) => option.id === value.id}
                onChange={(_, selected) => {
                  setValue('personId', selected?.id ?? '');
                }}
                renderOption={(props, option) => (
                  <ListItem {...props} disablePadding>
                    <ExistingContactOption option={option} />
                  </ListItem>
                )}
                options={existingPeople}
                filterOptions={(options, params) => filter(options, params)}
                renderInput={(params) => <TextField {...params} error={error} />}
              />
            )}
          />
          {showRoleField && (
            <FieldWrapper
              fieldId={'role'}
              label={'Role'}
              error={!!errors?.role}
              errorMessage={errors?.role?.message}
              renderField={(error) => <TextField id={'role'} {...register('role')} error={error} />}
            />
          )}
        </Stack>
      ) : (
        <Stack spacing={2}>
          <Typography variant={'h4'}>Personal Details</Typography>
          <PersonalDetails />

          {showRoleField && (
            <FieldWrapper
              fieldId={'role'}
              label={'Role'}
              error={!!errors?.role}
              errorMessage={errors?.role?.message}
              renderField={(error) => <TextField id={'role'} {...register('role')} error={error} />}
            />
          )}
        </Stack>
      )}
    </LayoutGrid>
  );
};

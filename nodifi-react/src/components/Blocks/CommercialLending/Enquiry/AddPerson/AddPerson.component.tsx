import {
  AddPersonSchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  PersonalDetails,
  ToggleButtonField,
} from '@/components';
import { useDebounce, useKeyContacts } from '@/hooks';
import { Autocomplete, ListItem, ListItemText, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { memo, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export interface PersonAddProps {
  showRoleField?: boolean;
}

const ExistingContactOption = memo(({ option }: { option: App.Data.Applications.RoleData }) => {
  return (
    <ListItemText
      primary={option.title}
      primaryTypographyProps={{
        variant: 'body1',
      }}
      secondary={`${option.primaryDetail} • ${option.secondaryDetail}`}
      secondaryTypographyProps={{
        variant: 'small',
      }}
    />
  );
});

export const AddPerson = ({ showRoleField = false }: PersonAddProps) => {
  const { application } = useParams();
  const [inputValue, setInputValue] = useState('');
  const debounceFilter = useDebounce(inputValue, 400);
  const { data: users, isFetching } = useKeyContacts(application, debounceFilter);

  const {
    formState: { errors },
    control,
    register,
    watch,
  } = useFormContext<AddPersonSchemaType>();

  const selectExisting = watch('selectExisting');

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
        <>
          <FieldWrapper
            fieldId={'existingContact'}
            label={'Existing Contact'}
            renderField={() => (
              <Autocomplete
                getOptionLabel={(option) => `${option.title} - ${option.primaryDetail} • ${option.secondaryDetail}`}
                isOptionEqualToValue={(option, value) => option.key === value.key}
                loading={isFetching}
                onInputChange={(_, newInputValue) => {
                  setInputValue(newInputValue);
                }}
                renderOption={(props, option) => (
                  <ListItem {...props} disablePadding>
                    <ExistingContactOption option={option} />
                  </ListItem>
                )}
                options={users ?? []}
                filterOptions={(x) => x}
                renderInput={(params) => <TextField {...params} />}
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
        </>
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

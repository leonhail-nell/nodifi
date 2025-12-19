import {
  Autocomplete,
  FormControlLabel,
  ListItem,
  ListItemText,
  Stack,
  TextField,
  ToggleButton,
  Typography,
} from '@mui/material';
import { getPersonPrimaryLabel, getPersonSecondaryLabel, handlePersonOption } from '@nodifi/utils';
import { memo } from 'react';
import { useFormContext, useWatch } from 'react-hook-form';
import { AddPersonSchemaType } from '../../../../schemas';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';
import { CheckboxField } from '../../../Forms/CheckboxField.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../../Forms/ToggleButtonField.component';
import { PersonalDetailsForm } from './PersonalDetailsForm.component';

interface PersonAddProps {
  showRoleField?: boolean;
  showSoleTrader?: boolean;
  existingPeople?: App.ApplicationForms.Data.Responses.PersonData[];
  isSpv?: boolean;
}

const ExistingContactOption = memo(({ option }: { option: App.ApplicationForms.Data.Responses.PersonData }) => {
  return (
    <ListItemText
      key={option.id}
      primary={getPersonPrimaryLabel(option)}
      secondary={getPersonSecondaryLabel(option)}
      slotProps={{
        secondary: {
          variant: 'small',
        },
      }}
    />
  );
});

export const AddPerson = ({
  showRoleField = false,
  showSoleTrader = false,
  existingPeople = [],
  isSpv = false,
}: PersonAddProps) => {
  const {
    formState: { errors },
    control,
    register,
    setValue,
  } = useFormContext<AddPersonSchemaType>();

  const [selectExisting, personId] = useWatch({ control, name: ['selectExisting', 'personId'] });

  return (
    <LayoutGrid rowSpacing={1} breakPoints={{ xs: 12 }}>
      {isSpv && (
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'purpose'}
            label={'What is the purpose of this entity?'}
            error={!!errors.selectExisting}
            errorMessage={errors.selectExisting?.message}
            renderField={() => <TextField {...register('purpose')} />}
          />
        </LayoutGridItem>
      )}

      <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <FieldWrapper
          fieldId={'selectExisting'}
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
                  setValue('personalDetails.isSoleTrader', selected?.isSoleTrader ?? false);
                }}
                renderOption={(props, option) => (
                  <ListItem {...props} disablePadding>
                    <ExistingContactOption option={option} />
                  </ListItem>
                )}
                options={existingPeople}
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

          {showSoleTrader && !!personId && (
            <LayoutGridItem breakPoints={{ xs: 12 }} spacing={2}>
              <Typography variant={'h4'}>Sole Trader</Typography>

              <FormControlLabel
                label={'This individual operates as a sole trader entity'}
                control={<CheckboxField control={control} name={'personalDetails.isSoleTrader'} />}
                sx={{ ml: 1 }}
              />
            </LayoutGridItem>
          )}
        </Stack>
      ) : (
        <Stack spacing={2}>
          <Typography variant={'h4'}>Personal Details</Typography>
          <PersonalDetailsForm showSoleTrader={showSoleTrader} />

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

import { Autocomplete, ListItem, ListItemText, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { TypeOfNodifiEnumKindsBusiness } from '@nodifi/types';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { CommercialEntitySchemaType } from '../../schemas';
import { AbnLookupDrawer, AbnLookupDrawerProps } from '../AbnLookup/AbnLookupDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';
import { CommercialEntityForm } from './CommercialLending/Enquiry/CommercialEntityForm.component';

export const AddBusiness = ({
  existingBusinessOptions = [],
  isTrust = false,
  isSpv = false,
  hideSelectExisting = false,
}: {
  existingBusinessOptions?: App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData[];
  isTrust?: boolean;
  isSpv?: boolean;
  hideSelectExisting?: boolean;
}) => {
  const {
    control,
    register,
    watch,
    setValue,
    formState: { errors },
  } = useFormContext<CommercialEntitySchemaType>();

  const [open, close] = useModal(Modal.SearchAbnDrawer);

  const selectExisting = watch('selectExisting');

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('abn', selected.abn ?? '');
      setValue('abnRegistrationDate', selected.abnRegistered ? new Date(selected.abnRegistered) : null);
      setValue('gstRegistrationDate', selected.gstRegistered ? new Date(selected.gstRegistered) : null);
      setValue('legalEntityName', selected.legalEntityName ?? '');
      setValue('acn', selected?.acn ?? '');
      close();
    },
    [close, setValue]
  );

  return (
    <Stack spacing={1}>
      <LayoutGrid breakPoints={{ xs: 12 }}>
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

        {!hideSelectExisting && (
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
        )}
      </LayoutGrid>

      {selectExisting ? (
        <Stack spacing={1}>
          <Typography variant="h4">Select Existing</Typography>

          <FieldWrapper
            fieldId={'existingBusiness'}
            label={''}
            error={!!errors.id}
            errorMessage={errors.id?.message}
            renderField={(error) => (
              <Autocomplete
                getOptionKey={(option) => option.id}
                getOptionLabel={(option) => option.name}
                isOptionEqualToValue={(option, value) => option.id === value.id}
                onChange={(_, value) => {
                  setValue('id', value?.id ?? '');
                  setValue('entityType', (value?.kind?.id as TypeOfNodifiEnumKindsBusiness) || null);
                }}
                renderOption={(props, option) => (
                  <ListItem {...props} disablePadding>
                    <ListItemText
                      key={option.id}
                      primary={option.name}
                      secondary={option.abn ? `${option.kind.name} • ABN: ${option.abn}` : `${option.kind.name}`}
                      primaryTypographyProps={{
                        variant: 'body1',
                      }}
                      secondaryTypographyProps={{
                        variant: 'small',
                      }}
                    />
                  </ListItem>
                )}
                options={existingBusinessOptions}
                renderInput={(params) => <TextField {...params} error={error} />}
              />
            )}
          />
        </Stack>
      ) : (
        <Stack spacing={2}>
          <CommercialEntityForm isTrust={isTrust} onClickSearch={open} />

          <AbnLookupDrawer onSelected={handleSelectAbn} />
        </Stack>
      )}
    </Stack>
  );
};

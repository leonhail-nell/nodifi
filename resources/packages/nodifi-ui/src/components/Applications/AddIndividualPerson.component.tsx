import { Autocomplete, ListItem, ListItemText, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Control, Controller, UseFormRegister, useFormState, useWatch } from 'react-hook-form';
import { FieldWrapper, LayoutGrid, LayoutGridItem, MaskedPhoneField, ToggleButtonField } from '..';
import { AddPersonConsumerFormSchemaType } from '../../schemas';

interface AddIndividualPersonProps {
  control: Control<AddPersonConsumerFormSchemaType>;
  register: UseFormRegister<AddPersonConsumerFormSchemaType>;
  orphanedPeople?: App.ApplicationForms.Data.Responses.PersonData[];
  showSelectExisting?: boolean;
}

export const AddIndividualPerson = ({
  control,
  register,
  orphanedPeople = [],
  showSelectExisting = false,
}: AddIndividualPersonProps) => {
  const { errors } = useFormState({ control });
  const [selectExisting] = useWatch({ control, name: ['selectExisting'] });

  const formatLabelMeta = useCallback((properties: string[]) => properties.filter(Boolean).join(' • '), []);

  const formatOptionLabel = useCallback(
    (name: string, meta: string[]) => (meta.filter(Boolean).length ? `${name} - ${formatLabelMeta(meta)}` : name),
    [formatLabelMeta]
  );

  const typeOptions = useMemo(
    () => [
      {
        label: t(NodifiEnumKindsPart.Applicant, { ns: 'kinds' }),
        value: NodifiEnumKindsPart.Applicant,
      },
      {
        label: t(NodifiEnumKindsPart.NonBorrowingSpouse, { ns: 'kinds' }),
        value: NodifiEnumKindsPart.NonBorrowingSpouse,
      },
    ],
    []
  );

  return (
    <>
      <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 4 }} columnSpacing={3}>
        <FieldWrapper
          sx={{ marginBottom: 2 }}
          fieldId={'type'}
          label={'Type'}
          error={!!errors.partKind}
          errorMessage={errors.partKind?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'partKind'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={typeOptions.find((o) => o.value === value) ?? null}
                  options={typeOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 0, sm: 6, md: 8 }} />

        {showSelectExisting && (
          <FieldWrapper
            fieldId={'createNew'}
            renderField={(_, id) => (
              <ToggleButtonField id={id} control={control} name={'selectExisting'}>
                <ToggleButton value={false}>Create New</ToggleButton>
                <ToggleButton value={true}>Select Existing</ToggleButton>
              </ToggleButtonField>
            )}
          />
        )}

        <LayoutGridItem breakPoints={{ xs: 0, sm: 6, md: 8 }} />
      </LayoutGrid>

      {selectExisting ? (
        <LayoutGrid breakPoints={{ xs: 12 }} columnSpacing={3}>
          <FieldWrapper
            fieldId={'existingContact'}
            label={'Existing Contact'}
            error={!!errors.existingContact}
            errorMessage={errors.existingContact?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'existingContact'}
                shouldUnregister
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    onChange={(_, data) => {
                      onChange(data?.id ?? null);
                    }}
                    getOptionLabel={(option) => formatOptionLabel(option.name, [option.phone, option.email])}
                    value={orphanedPeople?.find((o) => o.id === value) ?? null}
                    options={orphanedPeople ?? []}
                    renderOption={(props, option) => (
                      <ListItem {...props}>
                        <ListItemText
                          primary={option.name}
                          secondary={formatLabelMeta([option.phone, option.email])}
                          slotProps={{
                            secondary: {
                              variant: 'small',
                            },
                          }}
                        />
                      </ListItem>
                    )}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGrid>
      ) : (
        <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 4 }} columnSpacing={3}>
          <LayoutGridItem breakPoints={{ xs: 12 }} marginBottom={1}>
            <Typography variant={'h4'}>Personal Details</Typography>
          </LayoutGridItem>

          <FieldWrapper
            fieldId={'firstName'}
            label={'First Name'}
            error={!!errors.personalDetails?.firstName}
            errorMessage={errors.personalDetails?.firstName?.message}
            renderField={(error) => (
              <TextField
                id="firstName"
                {...register('personalDetails.firstName')}
                error={error}
                slotProps={{
                  htmlInput: { maxLength: 255 },
                }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'middleName'}
            label={'Middle Name'}
            error={!!errors.personalDetails?.middleName}
            errorMessage={errors.personalDetails?.middleName?.message}
            renderField={(error) => (
              <TextField
                id="middleName"
                {...register('personalDetails.middleName')}
                error={error}
                slotProps={{
                  htmlInput: { maxLength: 255 },
                }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'lastName'}
            label={'Last Name'}
            error={!!errors.personalDetails?.lastName}
            errorMessage={errors.personalDetails?.lastName?.message}
            renderField={(error, id) => (
              <TextField
                id={id}
                {...register('personalDetails.lastName')}
                error={error}
                slotProps={{
                  htmlInput: { maxLength: 255 },
                }}
              />
            )}
          />

          <FieldWrapper
            fieldId={'phone'}
            label={'Phone'}
            error={!!errors.personalDetails?.phone}
            errorMessage={errors.personalDetails?.phone?.message}
            renderField={(error, id) => (
              <MaskedPhoneField id={id} name={'personalDetails.phone'} control={control} error={error} />
            )}
          />

          <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 8 }}>
            <FieldWrapper
              fieldId={'email'}
              label={'Email'}
              error={!!errors.personalDetails?.email}
              errorMessage={errors.personalDetails?.email?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  {...register('personalDetails.email')}
                  error={error}
                  slotProps={{
                    htmlInput: {
                      type: 'email',
                      maxLength: 255,
                    },
                  }}
                />
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}
    </>
  );
};

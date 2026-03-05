import { Autocomplete, Box, Stack, TextField, Typography } from '@mui/material';
import { EnumsTrustType, NodifiEnumKindsBusiness } from '@nodifi/types';
import { abnEntityDetails } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { Control, Controller, FieldErrors, UseFormRegister, UseFormSetValue, useWatch } from 'react-hook-form';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { AbnLookupDrawer } from '../../AbnLookup/AbnLookupDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { AbnField } from '../../Forms/AbnField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../../Forms/MaskedField.component';

interface NewOrganisationFormProps {
  control: Control<CreateDealSchemaType>;
  register: UseFormRegister<CreateDealSchemaType>;
  setValue: UseFormSetValue<CreateDealSchemaType>;
  errors: FieldErrors<CreateDealSchemaType>;
  isSubmitting?: boolean;
}

export const NewOrganisationForm = ({
  control,
  register,
  setValue,
  errors,
  isSubmitting,
}: NewOrganisationFormProps) => {
  const [openAbnModal, closeAbnModal] = useModal(Modal.SearchAbnDrawer);
  const entityType = useWatch({ control, name: 'applicant.newOrganisation.entityType' });
  const abnValue = useWatch({ control, name: 'applicant.newOrganisation.abn' });

  const handleSelectAbn = useCallback(
    (selected: ReturnType<typeof abnEntityDetails>) => {
      setValue('applicant.newOrganisation.legalName', selected.legalEntityName ?? '');
      setValue('applicant.newOrganisation.abn', selected.abn ?? '');
      closeAbnModal();
    },
    [closeAbnModal, setValue]
  );

  const entityTypeOptions = useMemo(
    () =>
      Object.entries(NodifiEnumKindsBusiness)
        .map(([label, value]) => ({ value, label }))
        .filter((option) => option.value !== NodifiEnumKindsBusiness.Business),
    []
  );

  return (
    <Box
      sx={(theme) => ({
        backgroundColor: theme.palette.grey[100],
        borderRadius: 1,
        p: 2,
        '& .MuiInputBase-root': {
          backgroundColor: theme.palette.common.white,
        },
      })}
    >
      <Stack spacing={2}>
        <Typography variant="h4">New Contact</Typography>

        <LayoutGrid container rowSpacing={1} columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId="applicant.newOrganisation.entityType"
            label="Entity Type"
            error={!!errors.applicant?.newOrganisation?.entityType}
            errorMessage={errors.applicant?.newOrganisation?.entityType?.message}
            labelAdornment={
              <Typography variant="small" fontStyle={'italic'}>
                Required
              </Typography>
            }
            renderField={(error) => (
              <Controller
                control={control}
                name="applicant.newOrganisation.entityType"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    disabled={isSubmitting}
                    onChange={(_, data) => onChange(data?.value)}
                    value={entityTypeOptions.find((i) => i.value === value) ?? null}
                    getOptionKey={(option) => option.value}
                    getOptionLabel={(option) => option.label}
                    options={entityTypeOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
          {entityType === NodifiEnumKindsBusiness.Trust && (
            <FieldWrapper
              fieldId="applicant.newOrganisation.trustType"
              label="Trust Type"
              error={!!errors.applicant?.newOrganisation?.trustType}
              errorMessage={errors.applicant?.newOrganisation?.trustType?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name="applicant.newOrganisation.trustType"
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      disabled={isSubmitting}
                      onChange={(_, data) => onChange(data)}
                      value={value ?? null}
                      options={Object.values(EnumsTrustType)}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          )}
        </LayoutGrid>
        <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, sm: 4 }}>
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId="applicant.newOrganisation.abn"
              label="ABN"
              error={!!errors.applicant?.newOrganisation?.abn}
              errorMessage={errors.applicant?.newOrganisation?.abn?.message}
              renderField={(error, id) => (
                <AbnField
                  id={id}
                  control={control}
                  name="applicant.newOrganisation.abn"
                  error={error}
                  disabled={isSubmitting}
                  onSearch={openAbnModal}
                />
              )}
            />
          </LayoutGridItem>
          {entityType === NodifiEnumKindsBusiness.Company && (
            <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
              <FieldWrapper
                fieldId="applicant.newOrganisation.acn"
                label="ACN"
                error={!!errors.applicant?.newOrganisation?.acn}
                errorMessage={errors.applicant?.newOrganisation?.acn?.message}
                renderField={(error, id) => (
                  <MaskedField
                    id={id}
                    control={control}
                    name="applicant.newOrganisation.acn"
                    format="### ### ###"
                    error={error}
                    disabled={isSubmitting}
                  />
                )}
              />
            </LayoutGridItem>
          )}
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId="applicant.newOrganisation.legalName"
              label="Legal Entity Name"
              error={!!errors.applicant?.newOrganisation?.legalName}
              errorMessage={errors.applicant?.newOrganisation?.legalName?.message}
              labelAdornment={
                <Typography variant="small" fontStyle={'italic'}>
                  Required
                </Typography>
              }
              renderField={(error, id) => (
                <TextField
                  id={id}
                  error={error}
                  disabled={isSubmitting}
                  {...register('applicant.newOrganisation.legalName')}
                />
              )}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId="applicant.newOrganisation.businessName"
              label="Business Name"
              error={!!errors.applicant?.newOrganisation?.businessName}
              errorMessage={errors.applicant?.newOrganisation?.businessName?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  error={error}
                  disabled={isSubmitting}
                  {...register('applicant.newOrganisation.businessName')}
                />
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>
      </Stack>
      <AbnLookupDrawer onSelected={handleSelectAbn} value={abnValue} />
    </Box>
  );
};

import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { EnumsApplicationsApplicationFormType, EnumsLeadsSource, TypeOfEnumsLeadsSource } from '@nodifi/types';
import { useCallback, useEffect, useMemo } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { leadPurposeOptions, leadSourceOptions, productTypeOptionsForApplication } from '../../../constants';
import { useAccessibleUsers, useCurrentUser, useIntroducerOrganisations, useIntroducerUsers } from '../../../hooks';
import { createDealSchema, CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { ApplicantForm } from './ApplicantForm.component';

export interface CreateDealFormProps {
  onSubmit?: (data: CreateDealSchemaType) => void;
  isSubmitting?: boolean;
}

export interface CreateDealFormRef {
  submit: () => void;
  isValid: boolean;
}

export const CreateDealForm = ({ onSubmit, isSubmitting }: CreateDealFormProps) => {
  const {
    control,
    handleSubmit,
    setValue,
    register,
    formState: { errors },
  } = useForm<CreateDealSchemaType>({
    resolver: zodResolver(createDealSchema),
    mode: 'onChange',
    defaultValues: {
      assignTo: '',
      applicationType: EnumsApplicationsApplicationFormType.Individual,
      isForBusiness: false,
      productType: null,
      applicant: {
        type: 'individual',
        id: '',
        isCreatingNew: false,
        newContact: undefined,
        newOrganisation: undefined,
        duplicatesChecked: false,
      },
      primaryContactId: null,
      lead: {
        source: null,
        amount: null,
        purpose: null,
        introducerOrganisationId: null,
        introducerContactId: null,
        notes: null,
      },
    },
  });

  const applicationType = useWatch({ control, name: 'applicationType' });
  const isForBusiness = useWatch({ control, name: 'isForBusiness' });
  const leadSource = useWatch({ control, name: 'lead.source' });
  const introducerOrganisationId = useWatch({ control, name: 'lead.introducerOrganisationId' });

  // Data fetching hooks
  const { data: currentUserData } = useCurrentUser();
  const { data: accessibleUsers } = useAccessibleUsers({ canOwnApplications: true });
  const { data: introducerOrganisations } = useIntroducerOrganisations({
    enabled: leadSource === EnumsLeadsSource.ReferralPrivateIntroducer,
  });
  const { data: introducerUsers } = useIntroducerUsers({
    organisationId: introducerOrganisationId,
  });

  // Show introducer fields when source is "Referral - Private Introducer"
  const showIntroducerFields = leadSource === EnumsLeadsSource.ReferralPrivateIntroducer;

  // Get product type options based on application type and business use
  const productTypeOptions = useMemo(
    () => productTypeOptionsForApplication(applicationType, isForBusiness ?? false),
    [applicationType, isForBusiness]
  );

  // Clear introducer contact when organisation changes
  useEffect(() => {
    if (introducerOrganisationId) {
      setValue('lead.introducerContactId', null);
    }
  }, [introducerOrganisationId, setValue]);

  // Reset applicant type based on application type
  useEffect(() => {
    if (applicationType === EnumsApplicationsApplicationFormType.Individual) {
      setValue('applicant.type', 'individual');
      setValue('applicant.newOrganisation', undefined);
    } else {
      setValue('applicant.type', 'organisation');
      setValue('applicant.newContact', undefined);
    }
    setValue('applicant.id', '');
    setValue('applicant.isCreatingNew', false);
    setValue('primaryContactId', null);
  }, [applicationType, setValue]);

  // Auto-populate assignTo with current user if they can own applications
  useEffect(() => {
    if (currentUserData?.user?.id && accessibleUsers?.data) {
      // Check if current user is in the accessible users list (can own applications)
      const currentUserCanOwn = accessibleUsers.data.find((user) => user.id === currentUserData.user.id);
      if (currentUserCanOwn) {
        setValue('assignTo', currentUserData.user.id);
      }
    }
  }, [currentUserData?.user?.id, accessibleUsers?.data, setValue]);

  const handleFormSubmit = useCallback(
    (data: CreateDealSchemaType) => {
      onSubmit?.(data);
    },
    [onSubmit]
  );

  // Form submission handler for external triggering
  const submitForm = useCallback(() => {
    handleSubmit(handleFormSubmit)();
  }, [handleSubmit, handleFormSubmit]);

  // Expose submit method via data attribute for parent access
  useEffect(() => {
    const form = document.getElementById('create-deal-form');
    if (form) {
      (form as HTMLFormElement).dataset.submit = 'true';
      // Store submit function on window for parent access
      (window as unknown as { __createDealSubmit?: () => void }).__createDealSubmit = submitForm;
    }
    return () => {
      delete (window as unknown as { __createDealSubmit?: () => void }).__createDealSubmit;
    };
  }, [submitForm]);

  return (
    <Stack id="create-deal-form" component="form" onSubmit={handleSubmit(handleFormSubmit)} spacing={3}>
      <LayoutGrid container spacing={2}>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId="assignTo"
            label="Assign To"
            error={!!errors.assignTo}
            errorMessage={errors.assignTo?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name="assignTo"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    disabled={isSubmitting}
                    noOptionsText="No assignees found"
                    getOptionLabel={(option) => option.name ?? ''}
                    onChange={(_, data) => onChange(data?.id ?? '')}
                    value={accessibleUsers?.data.find((u) => u.id === value) ?? null}
                    isOptionEqualToValue={(option, val) => option.id === val?.id}
                    options={accessibleUsers?.data ?? []}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
          <FieldWrapper
            fieldId="applicationType"
            label="Application Type"
            error={!!errors.applicationType}
            errorMessage={errors.applicationType?.message}
            renderField={(_, id) => (
              <Controller
                control={control}
                name="applicationType"
                render={({ field: { onChange, value } }) => (
                  <ToggleButtonGroup
                    id={id}
                    fullWidth
                    value={value}
                    onChange={(_, newValue) => {
                      if (newValue !== null) {
                        onChange(newValue);
                      }
                    }}
                    exclusive
                    disabled={isSubmitting}
                  >
                    <ToggleButton value={EnumsApplicationsApplicationFormType.Individual}>Individual</ToggleButton>
                    <ToggleButton value={EnumsApplicationsApplicationFormType.Business}>Business</ToggleButton>
                    <ToggleButton value={EnumsApplicationsApplicationFormType.Commercial}>Commercial</ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        </LayoutGridItem>

        {applicationType === EnumsApplicationsApplicationFormType.Individual && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId="isForBusiness"
              label="Is this for at least 50% business use?"
              error={!!errors.isForBusiness}
              errorMessage={errors.isForBusiness?.message}
              renderField={(_, id) => (
                <Controller
                  control={control}
                  name="isForBusiness"
                  render={({ field: { onChange, value } }) => (
                    <ToggleButtonGroup
                      id={id}
                      fullWidth
                      value={value}
                      onChange={(_, newValue) => {
                        if (newValue !== null) {
                          onChange(newValue);
                        }
                      }}
                      exclusive
                      disabled={isSubmitting}
                    >
                      <ToggleButton value={false}>No</ToggleButton>
                      <ToggleButton value={true}>Yes</ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              )}
            />
          </LayoutGridItem>
        )}

        {(applicationType === EnumsApplicationsApplicationFormType.Individual ||
          applicationType === EnumsApplicationsApplicationFormType.Business) && (
          <LayoutGridItem
            breakPoints={{ xs: 12, sm: applicationType === EnumsApplicationsApplicationFormType.Individual ? 8 : 12 }}
          >
            <FieldWrapper
              fieldId="productType"
              label="Product Type"
              error={!!errors.productType}
              errorMessage={errors.productType?.message}
              renderField={(error, id) => (
                <Controller
                  control={control}
                  name="productType"
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={id}
                      disabled={isSubmitting}
                      getOptionLabel={(option) => option.label}
                      onChange={(_, data) => onChange(data?.value ?? null)}
                      value={productTypeOptions.find((o) => o.value === value) ?? null}
                      isOptionEqualToValue={(option, val) => option.value === val?.value}
                      options={productTypeOptions}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </LayoutGridItem>
        )}
      </LayoutGrid>

      <ApplicantForm
        control={control}
        register={register}
        setValue={setValue}
        applicationType={applicationType}
        isSubmitting={isSubmitting}
        errors={errors}
      />

      <Typography variant="h3">Lead Information</Typography>
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId="lead.source"
          label="Source"
          error={!!errors.lead?.source}
          errorMessage={errors.lead?.source?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name="lead.source"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  disabled={isSubmitting}
                  getOptionLabel={(option) => option.label}
                  onChange={(_, data) => onChange((data?.value as TypeOfEnumsLeadsSource) ?? null)}
                  value={leadSourceOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, val) => option.value === val?.value}
                  options={leadSourceOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId="lead.amount"
          label="Amount"
          error={!!errors.lead?.amount}
          errorMessage={errors.lead?.amount?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              error={error}
              control={control}
              name="lead.amount"
              decimalScale={0}
              placeholder="0"
              allowNegative={false}
              disabled={isSubmitting}
            />
          )}
        />
        <FieldWrapper
          fieldId="lead.purpose"
          label="Purpose"
          error={!!errors.lead?.purpose}
          errorMessage={errors.lead?.purpose?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name="lead.purpose"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  disabled={isSubmitting}
                  getOptionLabel={(option) => option.label}
                  onChange={(_, data) => onChange(data?.value ?? null)}
                  value={leadPurposeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, val) => option.value === val?.value}
                  options={[...leadPurposeOptions]}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        {showIntroducerFields && (
          <>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId="lead.introducerOrganisationId"
                label="Introducer Organisation"
                error={!!errors.lead?.introducerOrganisationId}
                errorMessage={errors.lead?.introducerOrganisationId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="lead.introducerOrganisationId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        disabled={isSubmitting}
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.id ?? null)}
                        value={
                          introducerOrganisations?.data.find(
                            (o: App.Crm.Deals.Data.Responses.IntroducerOrganisationData) => o.id === value
                          ) ?? null
                        }
                        isOptionEqualToValue={(option, val) => option.id === val?.id}
                        options={introducerOrganisations?.data ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId="lead.introducerContactId"
                label="Introducer Contact"
                error={!!errors.lead?.introducerContactId}
                errorMessage={errors.lead?.introducerContactId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="lead.introducerContactId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        disabled={isSubmitting || !introducerOrganisationId}
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.id ?? null)}
                        value={
                          introducerUsers?.find(
                            (c: App.Crm.Deals.Data.Responses.IntroducerUserData) => c.id === value
                          ) ?? null
                        }
                        isOptionEqualToValue={(option, val) => option.id === val?.id}
                        options={introducerUsers ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
          </>
        )}

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            label="Notes"
            fieldId="lead.notes"
            error={!!errors.lead?.notes}
            errorMessage={errors.lead?.notes?.message}
            sx={{ height: '100%' }}
            renderField={(error) => (
              <Controller
                control={control}
                name="lead.notes"
                render={({ field: { onChange, value } }) => (
                  <TextEditorField
                    error={error}
                    editable={!isSubmitting}
                    height="100%"
                    value={value ?? ''}
                    onChange={onChange}
                    sx={(theme) => ({
                      minHeight: theme.spacing(25),
                    })}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};

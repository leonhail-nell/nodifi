import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import {
  CrmEnumsEntityType,
  EnumsApplicationsApplicationFormType,
  EnumsLeadsSource,
  TypeOfEnumsApplicationsApplicationFormType,
  TypeOfEnumsApplicationsProductType,
  TypeOfEnumsLeadsSource,
} from '@nodifi/types';
import { AccessibleUsersField, PageLoader } from '@nodifi/ui/src/components';
import { validProductTypes } from '@nodifi/utils';
import { useCallback, useEffect, useMemo } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { useLocation } from 'react-router-dom';
import { leadPurposeOptions, leadSourceOptions, productTypeOptionsForApplication } from '../../../constants';
import { useCurrentUser, useFeatureAccess, useIntroducerGroups, useIntroducerUsers } from '../../../hooks';
import { createDealSchema, CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { ApplicantForm } from './ApplicantForm.component';

const defaultProductType = (
  applicationType?: TypeOfEnumsApplicationsApplicationFormType,
  isForBusiness?: boolean,
  options?: { commercialInvestmentEnabled?: boolean }
): TypeOfEnumsApplicationsProductType | null => {
  return (
    validProductTypes(
      applicationType ?? EnumsApplicationsApplicationFormType.Individual,
      isForBusiness ?? false,
      options
    )[0] ?? null
  );
};

export interface CreateDealFormProps {
  onSubmit?: (data: CreateDealSchemaType) => void;
}

export const CreateDealForm = ({ onSubmit }: CreateDealFormProps) => {
  const { state } = useLocation();
  const { data: currentUserData } = useCurrentUser();
  const { isAccessible } = useFeatureAccess();
  const commercialInvestmentEnabled = isAccessible('commercialInvestmentProduct');

  const {
    control,
    watch,
    handleSubmit,
    setValue,
    register,
    formState: { errors },
  } = useForm<CreateDealSchemaType>({
    resolver: zodResolver(createDealSchema),
    mode: 'onChange',
    defaultValues: {
      assignTo: '',
      applicationType: state?.applicationType ?? EnumsApplicationsApplicationFormType.Individual,
      isForBusiness: false,
      productType: defaultProductType(state?.applicationType, false, { commercialInvestmentEnabled }),
      applicant: {
        type: state?.applicantType ?? CrmEnumsEntityType.Individual,
        id: state?.applicantId ?? '',
        name: state?.applicantName ?? '',
        isCreatingNew: false,
        newIndividual: undefined,
        newOrganisation: undefined,
        duplicatesChecked: false,
      },
      lead: {
        source: state?.introducerGroupId
          ? state?.isAfxIntroducer
            ? EnumsLeadsSource.ReferralAssetFinanceExchange
            : EnumsLeadsSource.ReferralPrivateIntroducer
          : null,
        amount: null,
        purpose: null,
        introducerGroupId: state?.introducerGroupId ? state.introducerGroupId : null,
        introducerUserId: state?.introducerUserId ? state.introducerUserId : null,
        introducerSupportUserId: state?.introducerSupportUserId ? state.introducerSupportUserId : null,
        notes: null,
      },
    },
    values: {
      assignTo: currentUserData ? currentUserData.user.id : '',
      applicationType: state?.applicationType ?? EnumsApplicationsApplicationFormType.Individual,
      isForBusiness: false,
      productType: defaultProductType(state?.applicationType, false, { commercialInvestmentEnabled }),
      applicant: {
        type: state?.applicantType ?? CrmEnumsEntityType.Individual,
        id: state?.applicantId ?? '',
        name: state?.applicantName ?? '',
        isCreatingNew: false,
        newIndividual: undefined,
        newOrganisation: undefined,
        duplicatesChecked: false,
      },
      lead: {
        source: state?.introducerGroupId
          ? state?.isAfxIntroducer
            ? EnumsLeadsSource.ReferralAssetFinanceExchange
            : EnumsLeadsSource.ReferralPrivateIntroducer
          : null,
        amount: null,
        purpose: null,
        introducerGroupId: state?.introducerGroupId ? state.introducerGroupId : null,
        introducerUserId: state?.introducerUserId ? state.introducerUserId : null,
        introducerSupportUserId: state?.introducerSupportUserId ? state.introducerSupportUserId : null,
        notes: null,
      },
    },
  });

  const applicationType = useWatch({ control, name: 'applicationType' });
  const isForBusiness = useWatch({ control, name: 'isForBusiness' });
  const leadSource = useWatch({ control, name: 'lead.source' });
  const introducerGroupId = useWatch({ control, name: 'lead.introducerGroupId' });

  const isAfxSource = leadSource === EnumsLeadsSource.ReferralAssetFinanceExchange;
  const showIntroducerFields = leadSource === EnumsLeadsSource.ReferralPrivateIntroducer || isAfxSource;

  const { data: introducerGroups } = useIntroducerGroups({
    enabled: showIntroducerFields,
  });
  const { data: introducers } = useIntroducerUsers({
    groupId: introducerGroupId,
  });

  const filteredIntroducerGroups = useMemo(
    () => introducerGroups?.filter((g) => (isAfxSource ? g.isAfx : !g.isAfx)) ?? [],
    [introducerGroups, isAfxSource]
  );

  const introducerUsers = useMemo(() => introducers?.filter((i) => i.isIntroducer) ?? [], [introducers]);
  const introducerSupportUsers = useMemo(() => introducers?.filter((i) => i.isIntroducerSupport) ?? [], [introducers]);

  // Get product type options based on application type and business use
  const productTypeOptions = useMemo(
    () => productTypeOptionsForApplication(applicationType, isForBusiness ?? false, { commercialInvestmentEnabled }),
    [applicationType, commercialInvestmentEnabled, isForBusiness]
  );

  // Automatically set the introducer user if there is only one.
  useEffect(() => {
    if (introducerUsers?.length === 1) {
      setValue('lead.introducerUserId', introducerUsers[0].userId);
    }
  }, [introducerUsers, setValue]);

  useEffect(() => {
    const sub = watch((value, { name }) => {
      // Clear introducer contact when organisation changes
      if (name === 'lead.introducerGroupId' && value.lead?.introducerGroupId === null) {
        setValue('lead.introducerUserId', null);
      }

      // Clear introducer data if the lead source is changed.
      if (name === 'lead.source') {
        setValue('lead.introducerGroupId', null);
        setValue('lead.introducerUserId', null);
        setValue('lead.introducerSupportUserId', null);
      }

      if (name === 'applicant.type') {
        setValue('applicant.id', '');
        setValue('applicant.isCreatingNew', false);
        setValue('applicant.newOrganisation', undefined);
        setValue('applicant.newIndividual', undefined);
      }

      if (name === 'isForBusiness') {
        setValue('productType', defaultProductType(value.applicationType, value.isForBusiness));
      }

      // Set defaults for each application type.
      if (name === 'applicationType') {
        if (value.applicationType === EnumsApplicationsApplicationFormType.Individual) {
          setValue('applicant.type', CrmEnumsEntityType.Individual);
          setValue('applicant.newOrganisation', undefined);
        } else {
          setValue('applicant.type', CrmEnumsEntityType.Organisation);
          setValue('applicant.newIndividual', undefined);
        }
        setValue('applicant.id', '');
        setValue('applicant.name', '');
        setValue('applicant.isCreatingNew', false);
        setValue('productType', defaultProductType(value.applicationType, value.isForBusiness));
      }
    });

    return () => sub.unsubscribe();
  }, [watch, setValue]);

  const handleFormSubmit = useCallback(
    (data: CreateDealSchemaType) => {
      onSubmit?.(data);
    },
    [onSubmit]
  );

  // Form submission handler for external triggering
  const submitForm = useCallback(() => {
    handleSubmit(handleFormSubmit, (errors) => console.error(errors))();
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

  if (!currentUserData) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <Stack id="create-deal-form" component="form" onSubmit={handleSubmit(handleFormSubmit)} spacing={1}>
      <LayoutGrid container rowSpacing={1} columnSpacing={3}>
        <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
          <FieldWrapper
            fieldId="assignTo"
            label="Assign To"
            error={!!errors.assignTo}
            errorMessage={errors.assignTo?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'assignTo'}
                render={({ field: { ref, onChange, ...field } }) => (
                  <AccessibleUsersField
                    {...field}
                    onChange={(_, user) => onChange(user?.id ?? '')}
                    renderInput={(params) => <TextField {...params} error={!!error} inputRef={ref} />}
                    defaultSelectedUser={currentUserData?.user || null}
                    canOwnApplications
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

        {applicationType === EnumsApplicationsApplicationFormType.Commercial && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
            <FieldWrapper
              fieldId="applicant.type"
              label="Primary Applicant Type"
              error={!!errors.applicant?.type}
              errorMessage={errors.applicant?.type?.message}
              renderField={(_, id) => (
                <Controller
                  control={control}
                  name="applicant.type"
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
                    >
                      <ToggleButton value={CrmEnumsEntityType.Organisation}>Organisation</ToggleButton>
                      <ToggleButton value={CrmEnumsEntityType.Individual}>Individual</ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              )}
            />
          </LayoutGridItem>
        )}
      </LayoutGrid>

      <ApplicantForm control={control} register={register} setValue={setValue} errors={errors} />

      <Typography variant="h3" mt={1}>
        Lead Information
      </Typography>
      <LayoutGrid container rowSpacing={1} columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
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
                fieldId="lead.introducerGroupId"
                label="Introducer Organisation"
                error={!!errors.lead?.introducerGroupId}
                errorMessage={errors.lead?.introducerGroupId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="lead.introducerGroupId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        noOptionsText="No introducer contacts for this organisation."
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.groupId ?? null)}
                        value={filteredIntroducerGroups?.find((o) => o.groupId === value) ?? null}
                        isOptionEqualToValue={(option, val) => option.groupId === val?.groupId}
                        options={filteredIntroducerGroups}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId="lead.introducerUserId"
                label="Introducer Contact"
                error={!!errors.lead?.introducerUserId}
                errorMessage={errors.lead?.introducerUserId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="lead.introducerUserId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        disabled={!introducerGroupId}
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.userId ?? null)}
                        value={
                          introducerUsers?.find(
                            (c: App.Crm.Deals.Data.Responses.IntroducerUserData) => c.userId === value
                          ) ?? null
                        }
                        isOptionEqualToValue={(option, val) => option.userId === val?.userId}
                        options={introducerUsers ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId="lead.introducerSupportUserId"
                label="Introducer Support"
                error={!!errors.lead?.introducerSupportUserId}
                errorMessage={errors.lead?.introducerSupportUserId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="lead.introducerSupportUserId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        disabled={!introducerGroupId}
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.userId ?? null)}
                        value={
                          introducerSupportUsers?.find(
                            (c: App.Crm.Deals.Data.Responses.IntroducerUserData) => c.userId === value
                          ) ?? null
                        }
                        isOptionEqualToValue={(option, val) => option.userId === val?.userId}
                        options={introducerSupportUsers ?? []}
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

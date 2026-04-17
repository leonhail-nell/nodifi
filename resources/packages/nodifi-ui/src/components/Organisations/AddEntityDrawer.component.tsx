import { zodResolver } from '@hookform/resolvers/zod';
import LinkIcon from '@mui/icons-material/Link';
import OpenInNew from '@mui/icons-material/OpenInNew';
import {
  Alert,
  AlertTitle,
  Autocomplete,
  CircularProgress,
  Collapse,
  Divider,
  IconButton,
  ListItem,
  ListItemButton,
  ListItemIcon,
  ListItemText,
  Radio,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  CrmEnumsEntityType,
  EnumsApplicationsProductType,
  EnumsTrustType,
  NodifiEnumKindsBusiness,
  NodifiEnumKindsPart,
  TypeOfCrmEnumsEntityType,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';
import { formatAbn, formatAcn, formatPhoneWithPattern } from '@nodifi/utils';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useOnInView } from 'react-intersection-observer';
import { BaseDrawerSizes } from '../../constants';
import { useFeatureAccess } from '../../hooks';
import { getApplicableEntitySchema, GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { EntityStructurePartKind, IndividualPartKind } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { AbnField } from '../Forms/AbnField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../Forms/MaskedField.component';
import { MaskedPhoneField } from '../Forms/MaskedPhoneField.component';

const individualRoleOptions = [
  {
    label: t(NodifiEnumKindsPart.Applicant, { ns: 'kinds' }),
    value: NodifiEnumKindsPart.Applicant as string,
  },
  {
    label: t(NodifiEnumKindsPart.NonBorrowingSpouse, { ns: 'kinds' }),
    value: NodifiEnumKindsPart.NonBorrowingSpouse as string,
  },
];

type AddEntityDrawerProps = {
  open: boolean;
  title?: string;
  actionLabel?: string;
  type?: TypeOfCrmEnumsEntityType;
  onClose: () => void;
  onSearchChange: (filters: GetApplicableEntitySchemaType) => void;
  onLinkExisting: (contact: App.Data.ApplicableEntityData) => void;
  contacts: App.Data.ApplicableEntityData[];
  isLoading: boolean;
  fetchNextPage?: () => void;
  hasNextPage?: boolean;
  isFetchingNextPage?: boolean;
  isMutating?: boolean;
  getEntityHref?: (contact: App.Data.ApplicableEntityData) => string | undefined;
  defaultValues?: Partial<GetApplicableEntitySchemaType>;
  onCreateNew?: (data: GetApplicableEntitySchemaType) => void;
  isCreating?: boolean;
  isCreateDisabled?: boolean;
  displayWatchState?: boolean;
  hasHardDuplicates?: boolean;
  errorText?: string;
  partKind?: EntityStructurePartKind | IndividualPartKind;
  useNewCRM?: boolean;
  showIndividualRoles?: boolean;
  isIndividualForBusiness?: boolean;
  productType?: TypeOfEnumsApplicationsProductType | null;
};

export const AddEntityDrawer = ({
  open,
  title = 'Add Entity',
  actionLabel = 'Link Contact',
  type,
  onClose,
  onSearchChange,
  onLinkExisting,
  contacts,
  isLoading,
  fetchNextPage,
  hasNextPage,
  isFetchingNextPage,
  isMutating,
  getEntityHref,
  defaultValues,
  onCreateNew,
  isCreating,
  isCreateDisabled,
  displayWatchState,
  hasHardDuplicates,
  errorText,
  partKind,
  useNewCRM = false,
  showIndividualRoles = false,
  isIndividualForBusiness = false,
  productType,
}: AddEntityDrawerProps) => {
  const { isAccessible } = useFeatureAccess();
  const [selectedEntity, setSelectedEntity] = useState('');
  const [isCreatingNew, setIsCreatingNew] = useState(false);
  const showRequiredLabels = useMemo(() => isCreatingNew && useNewCRM, [isCreatingNew, useNewCRM]);

  const roleOptions = useMemo(
    () =>
      isIndividualForBusiness
        ? individualRoleOptions.filter((option) => option.value === NodifiEnumKindsPart.Applicant)
        : individualRoleOptions,
    [isIndividualForBusiness]
  );

  const showMultipleApplicantsAlert = useMemo(
    () =>
      isIndividualForBusiness &&
      isAccessible('commercialInvestmentProduct') &&
      productType !== EnumsApplicationsProductType.InvestmentCommercialProperty,
    [productType, isIndividualForBusiness, isAccessible]
  );

  const showPurposeField = useMemo(
    () => partKind === NodifiEnumKindsPart.SpecialPurposeVehicle || partKind === NodifiEnumKindsPart.Guarantor,
    [partKind]
  );
  const {
    register,
    control,
    watch,
    reset,
    handleSubmit,
    formState: { errors },
  } = useForm<GetApplicableEntitySchemaType>({
    resolver: zodResolver(getApplicableEntitySchema),
    defaultValues: {
      ...(showIndividualRoles && { partKind: NodifiEnumKindsPart.Applicant }),
    },
  });

  useEffect(() => {
    reset({ ...(showIndividualRoles && { partKind: NodifiEnumKindsPart.Applicant }), ...defaultValues });
    setSelectedEntity('');
    setIsCreatingNew(false);
  }, [open, reset, defaultValues, showIndividualRoles]);

  useEffect(() => {
    if (!!onCreateNew && contacts.length === 0 && !isLoading && !isFetchingNextPage) {
      setSelectedEntity('');
      setIsCreatingNew(true);
    }
  }, [onCreateNew, contacts, isLoading, isFetchingNextPage]);

  const {
    firstName,
    lastName,
    phone,
    email,
    abn,
    acn,
    entityName,
    entityType,
    trustType,
    purpose,
    partKind: formPartKind,
  } = watch();

  useEffect(() => {
    onSearchChange({
      firstName,
      lastName,
      phone,
      email,
      abn,
      acn,
      entityName,
      entityType,
      trustType,
      purpose,
      partKind: formPartKind,
    });
  }, [
    firstName,
    lastName,
    phone,
    email,
    abn,
    acn,
    entityName,
    entityType,
    trustType,
    purpose,
    formPartKind,
    onSearchChange,
  ]);

  const fetchNextPageCallback = useCallback(() => {
    if (hasNextPage && !isFetchingNextPage && fetchNextPage) {
      fetchNextPage();
    }
  }, [fetchNextPage, hasNextPage, isFetchingNextPage]);

  const inViewRef = useOnInView((inView) => inView && fetchNextPageCallback());

  const handleClose = useCallback(() => {
    onClose();
    setSelectedEntity('');
    setIsCreatingNew(false);
  }, [onClose, setSelectedEntity]);

  const onSubmit = useCallback(() => {
    if (isCreatingNew && onCreateNew) {
      onCreateNew({ ...defaultValues });
      return;
    }

    const selected = contacts.find((c) => c.id === selectedEntity);

    if (selected) {
      onLinkExisting(selected);
    }
  }, [isCreatingNew, onCreateNew, contacts, defaultValues, selectedEntity, onLinkExisting]);

  const entityTypeOptions = useMemo(
    () =>
      Object.entries(NodifiEnumKindsBusiness)
        .map(([label, value]) => ({ value, label }))
        .filter((option) => option.value !== NodifiEnumKindsBusiness.Business),
    []
  );

  const entityTypeLabel = useMemo(
    () => entityTypeOptions.find((o) => o.value === defaultValues?.entityType)?.label ?? '',
    [entityTypeOptions, defaultValues?.entityType]
  );

  const trustTypeOptions = useMemo(() => Object.values(EnumsTrustType), []);

  const handleAddContactClick = useCallback(() => {
    setIsCreatingNew(true);
    setSelectedEntity('');
  }, []);

  const handleContactSelect = useCallback((id: string) => {
    setSelectedEntity(id);
    setIsCreatingNew(false);
  }, []);

  const showFormErrors = useMemo(() => {
    if (!isCreatingNew) {
      return null;
    }

    if (type === CrmEnumsEntityType.Individual && useNewCRM) {
      if (!firstName) return t('common.required', { ns: 'fields', field: 'First Name' });
      if (!lastName) return t('common.required', { ns: 'fields', field: 'Last Name' });
    }

    if (type === CrmEnumsEntityType.Organisation) {
      if (useNewCRM && !entityName) return t('common.required', { ns: 'fields', field: 'Entity Name' });
      if (!entityType) return t('common.required', { ns: 'fields', field: 'Entity Type' });
      if (entityType === NodifiEnumKindsBusiness.Trust && !trustType)
        return t('common.required', { ns: 'fields', field: 'Trust Type' });
    }

    const firstError = Object.values(errors).find((error) => error?.message);

    return firstError?.message ?? null;
  }, [isCreatingNew, type, useNewCRM, errors, firstName, lastName, entityName, entityType, trustType]);

  const isButtonDisabled = useMemo(
    () =>
      isCreatingNew
        ? isCreateDisabled || isMutating || isCreating || hasHardDuplicates || !!showFormErrors
        : !selectedEntity || isMutating,
    [hasHardDuplicates, isCreateDisabled, isCreating, isCreatingNew, isMutating, selectedEntity, showFormErrors]
  );

  return (
    <BaseDrawer
      open={open}
      title={title}
      onClose={handleClose}
      primaryAction={{
        text: actionLabel,
        onClick: isCreatingNew ? handleSubmit(onSubmit) : onSubmit,
        buttonProps: {
          startIcon: <LinkIcon />,
          variant: 'contained',
          disabled: isButtonDisabled,
          loading: isMutating || isCreating,
        },
      }}
      secondaryAction={{
        text: 'Close',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      size={{ xs: '100%', md: BaseDrawerSizes.lg }}
      disableContentPadding
    >
      <Stack sx={{ height: '100%', overflow: 'auto' }}>
        <Stack px={3} pb={2} spacing={2}>
          {showMultipleApplicantsAlert && productType && (
            <Alert severity={'warning'}>
              <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
                Multiple applicants not supported.
              </AlertTitle>
              <Typography color={'inherit'}>
                The current product type, "{t(productType, { ns: 'applicationProductTypes' })}" does not support
                multiple applicants when submitting the application.
              </Typography>
            </Alert>
          )}
          {showIndividualRoles && (
            <LayoutGrid container rowSpacing={1} columnSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
              <FieldWrapper
                fieldId={'role'}
                label={'Role'}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name={'partKind'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        disabled={roleOptions.length <= 1}
                        onChange={(_, data) => onChange(data?.value ?? null)}
                        value={roleOptions.find((o) => o.value === value) ?? null}
                        options={roleOptions}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGrid>
          )}
          {showPurposeField && (
            <LayoutGrid container rowSpacing={1} columnSpacing={2} breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'purpose'}
                label={'Purpose'}
                disableHelperText
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name={'purpose'}
                    render={({ field }) => (
                      <TextField id={id} error={error} {...field} value={field.value ?? ''} sx={{ mb: 2 }} />
                    )}
                  />
                )}
              />
            </LayoutGrid>
          )}
          {type === CrmEnumsEntityType.Individual ? (
            <LayoutGrid container rowSpacing={1} columnSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
              <FieldWrapper
                fieldId={'firstName'}
                label={'First Name'}
                disableHelperText
                labelAdornment={
                  showRequiredLabels ? (
                    <Typography variant="small" fontStyle={'italic'}>
                      Required
                    </Typography>
                  ) : undefined
                }
                renderField={(error, id) => <TextField {...register('firstName')} id={id} error={error} />}
              />
              <FieldWrapper
                fieldId={'lastName'}
                label={'Last Name'}
                disableHelperText
                labelAdornment={
                  showRequiredLabels ? (
                    <Typography variant="small" fontStyle={'italic'}>
                      Required
                    </Typography>
                  ) : undefined
                }
                renderField={(error, id) => <TextField {...register('lastName')} id={id} error={error} />}
              />
              <FieldWrapper
                fieldId={'phone'}
                label={'Phone'}
                renderField={(error, id) => (
                  <MaskedPhoneField
                    slotProps={{
                      htmlInput: {
                        autoComplete: 'off',
                      },
                    }}
                    id={id}
                    name={'phone'}
                    control={control}
                    error={error}
                  />
                )}
              />
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
                <FieldWrapper
                  fieldId={'email'}
                  label={'Email'}
                  renderField={(error) => (
                    <TextField
                      slotProps={{
                        htmlInput: {
                          autoComplete: 'off',
                          inputMode: 'email',
                        },
                      }}
                      id={'email'}
                      error={error}
                      {...register('email')}
                    />
                  )}
                />
              </LayoutGridItem>
            </LayoutGrid>
          ) : (
            <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
              <FieldWrapper
                fieldId={'entityName'}
                label={'Entity Name'}
                disableHelperText
                labelAdornment={
                  isCreatingNew && useNewCRM ? (
                    <Typography variant="small" fontStyle={'italic'}>
                      Required
                    </Typography>
                  ) : undefined
                }
                renderField={() => <TextField {...register('entityName')} />}
              />
              <FieldWrapper
                fieldId={'entityType'}
                label={'Organisation Type'}
                disableHelperText
                labelAdornment={
                  isCreatingNew ? (
                    <Typography variant="small" fontStyle={'italic'}>
                      Required
                    </Typography>
                  ) : undefined
                }
                renderField={() => (
                  <Controller
                    control={control}
                    name={'entityType'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        onChange={(_, value) => onChange(value?.value ?? null)}
                        value={entityTypeOptions?.find((i) => i.value === value) ?? null}
                        getOptionKey={(option) => option.value}
                        getOptionLabel={(option) => option.label}
                        options={entityTypeOptions}
                        renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
              <FieldWrapper
                fieldId={'abn'}
                label={'ABN'}
                disableHelperText={!isCreatingNew}
                renderField={() => <AbnField name={'abn'} control={control} showSearchButton={false} />}
              />

              {entityType === NodifiEnumKindsBusiness.Company && (
                <FieldWrapper
                  fieldId={'acn'}
                  label={'ACN'}
                  disableHelperText={!isCreatingNew}
                  renderField={() => <MaskedField id={'acn'} control={control} name={'acn'} format={'### ### ###'} />}
                />
              )}

              {entityType === NodifiEnumKindsBusiness.Trust && (
                <FieldWrapper
                  fieldId={'trustType'}
                  label={'Trust Type'}
                  labelAdornment={
                    isCreatingNew ? (
                      <Typography variant="small" fontStyle={'italic'}>
                        Required
                      </Typography>
                    ) : undefined
                  }
                  disableHelperText
                  renderField={(error, id) => (
                    <Controller
                      control={control}
                      name={'trustType'}
                      render={({ field: { ref, onChange, value, ...field } }) => (
                        <Autocomplete
                          id={id}
                          onChange={(_, value) => onChange(value ?? null)}
                          value={trustTypeOptions?.find((i) => i === value) ?? null}
                          options={trustTypeOptions}
                          renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                        />
                      )}
                    />
                  )}
                />
              )}
            </LayoutGrid>
          )}
        </Stack>
        <Divider />
        <Stack flexGrow={1} overflow={'auto'}>
          {onCreateNew && (
            <ListItem divider disablePadding>
              <ListItemButton onClick={handleAddContactClick} disableRipple>
                <ListItemIcon sx={{ minWidth: 60, alignSelf: 'center', justifyContent: 'center' }}>
                  <Radio edge="start" checked={isCreatingNew} tabIndex={-1} />
                </ListItemIcon>
                <ListItemText>
                  <Stack direction={'column'} spacing={2} width={'100%'}>
                    <Stack>
                      <Typography color={'info'} fontWeight={500}>
                        Add Contact
                      </Typography>
                      <Typography variant={'small'} color={'info.main'}>
                        {type === CrmEnumsEntityType.Individual
                          ? 'Create a new person contact record.'
                          : 'Create a new business contact record.'}
                      </Typography>
                    </Stack>
                    <Collapse in={isCreatingNew} timeout={'auto'} unmountOnExit>
                      {type === CrmEnumsEntityType.Individual ? (
                        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 6 }}>
                          <KeyValue
                            keyText={'First Name'}
                            valueText={(displayWatchState ? firstName : defaultValues?.firstName) || ''}
                          />
                          <KeyValue
                            keyText={'Last Name'}
                            valueText={(displayWatchState ? lastName : defaultValues?.lastName) || ''}
                          />
                          <KeyValue
                            keyText={'Phone'}
                            valueText={formatPhoneWithPattern((displayWatchState ? phone : defaultValues?.phone) || '')}
                          />
                          <KeyValue
                            keyText={'Email'}
                            valueText={(displayWatchState ? email : defaultValues?.email) || ''}
                          />
                        </LayoutGrid>
                      ) : (
                        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 6 }}>
                          <KeyValue
                            keyText={'Entity Name'}
                            valueText={(displayWatchState ? entityName : defaultValues?.entityName) || ''}
                          />
                          <KeyValue
                            keyText={'Entity Type'}
                            valueText={
                              (displayWatchState
                                ? entityTypeOptions.find((o) => o.value === entityType)?.label
                                : entityTypeLabel) || ''
                            }
                          />
                          <KeyValue
                            keyText={'ABN'}
                            valueText={formatAbn((displayWatchState ? abn : defaultValues?.abn) ?? '')}
                          />

                          {(displayWatchState ? entityType : defaultValues?.entityType) ===
                            NodifiEnumKindsBusiness.Trust && (
                            <KeyValue
                              keyText={'Trust Type'}
                              valueText={(displayWatchState ? trustType : defaultValues?.trustType) || ''}
                            />
                          )}

                          {(displayWatchState ? entityType : defaultValues?.entityType) ===
                            NodifiEnumKindsBusiness.Company && (
                            <KeyValue
                              keyText={'ACN'}
                              valueText={formatAcn((displayWatchState ? acn : defaultValues?.acn) || '')}
                            />
                          )}
                        </LayoutGrid>
                      )}
                      {(errorText || showFormErrors) && (
                        <Stack spacing={1} mt={1}>
                          <Typography color={'error.main'} variant={'small'}>
                            {showFormErrors ?? errorText}
                          </Typography>
                        </Stack>
                      )}
                    </Collapse>
                  </Stack>
                </ListItemText>
              </ListItemButton>
            </ListItem>
          )}
          {isLoading && (
            <Stack sx={{ px: 3, py: 4 }} alignItems={'center'} justifyContent={'center'}>
              <CircularProgress />
            </Stack>
          )}
          {!isLoading &&
            contacts?.map((item, index) => (
              <ListItem key={item.id} disablePadding divider={index !== contacts?.length - 1}>
                <ListItemButton onClick={() => handleContactSelect(item.id)} disableRipple>
                  <ListItemIcon sx={{ minWidth: 60, alignSelf: 'center', justifyContent: 'center' }}>
                    <Radio edge="start" checked={selectedEntity === item.id} tabIndex={-1} />
                  </ListItemIcon>
                  <ListItemText>
                    <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} spacing={1}>
                      <Typography>{item.title}</Typography>
                    </Stack>
                    <Typography variant={'small'} fontWeight={400}>
                      {item.subtitles.join(' • ')}
                    </Typography>
                  </ListItemText>
                  {getEntityHref && getEntityHref(item) && (
                    <IconButton
                      component="a"
                      disabled={isLoading}
                      size="small"
                      target="_blank"
                      onClick={(e) => e.stopPropagation()}
                      href={getEntityHref(item)}
                    >
                      <OpenInNew color="info" fontSize="inherit" />
                    </IconButton>
                  )}
                </ListItemButton>
              </ListItem>
            ))}
          {!isLoading && !contacts?.length && (
            <Stack sx={{ px: 3, py: 4 }} alignItems={'center'}>
              <Typography color={'text.secondary'}>No results returned.</Typography>
            </Stack>
          )}
          {isFetchingNextPage && (
            <Stack sx={{ px: 3, py: 2 }} alignItems={'center'}>
              <CircularProgress size={24} />
            </Stack>
          )}
          {hasNextPage && <Divider ref={inViewRef} />}
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};

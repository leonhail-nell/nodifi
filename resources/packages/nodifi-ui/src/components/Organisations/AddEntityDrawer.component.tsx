import { zodResolver } from '@hookform/resolvers/zod';
import LinkIcon from '@mui/icons-material/Link';
import OpenInNew from '@mui/icons-material/OpenInNew';
import {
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
import { CrmEnumsEntityType, NodifiEnumKindsBusiness, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { formatAbn, formatPhoneWithPattern } from '@nodifi/utils';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useOnInView } from 'react-intersection-observer';
import { BaseDrawerSizes } from '../../constants';
import { getApplicableEntitySchema, GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { AbnField } from '../Forms/AbnField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../Forms/MaskedField.component';
import { MaskedPhoneField } from '../Forms/MaskedPhoneField.component';

export type AddEntityDrawerContact = {
  id: string;
  title: string;
  subtitles: string[];
};

type AddEntityDrawerProps = {
  open: boolean;
  title?: string;
  type?: TypeOfCrmEnumsEntityType;
  onClose: () => void;
  onSearchChange: (filters: GetApplicableEntitySchemaType) => void;
  onLinkExisting: (contact: AddEntityDrawerContact) => void;
  contacts: AddEntityDrawerContact[];
  isLoading: boolean;
  fetchNextPage?: () => void;
  hasNextPage?: boolean;
  isFetchingNextPage?: boolean;
  isMutating?: boolean;
  getEntityHref?: (contact: AddEntityDrawerContact) => string;
  defaultValues?: Partial<GetApplicableEntitySchemaType>;
  onCreateNew?: (data: GetApplicableEntitySchemaType) => void;
  isCreating?: boolean;
  hasHardDuplicates?: boolean;
  hasSoftDuplicates?: boolean;
  duplicateErrorText?: string;
};

export const AddEntityDrawer = ({
  open,
  title = 'Add Entity',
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
  hasHardDuplicates,
  hasSoftDuplicates,
  duplicateErrorText,
}: AddEntityDrawerProps) => {
  const [selectedEntity, setSelectedEntity] = useState('');
  const [isCreatingNew, setIsCreatingNew] = useState(false);

  const {
    register,
    control,
    watch,
    reset,
    handleSubmit,
    formState: { errors },
  } = useForm<GetApplicableEntitySchemaType>({
    resolver: zodResolver(getApplicableEntitySchema),
  });

  useEffect(() => {
    reset(defaultValues);
    setSelectedEntity('');
    setIsCreatingNew(false);
  }, [open, reset, defaultValues]);

  const { firstName, lastName, phone, email, abn, acn, entityName, entityType } = watch();

  useEffect(() => {
    onSearchChange({ firstName, lastName, phone, email, abn, acn, entityName, entityType });
  }, [firstName, lastName, phone, email, abn, acn, entityName, entityType, onSearchChange]);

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

  const handleAddContactClick = useCallback(() => {
    setIsCreatingNew(true);
    setSelectedEntity('');
  }, []);

  const handleContactSelect = useCallback((id: string) => {
    setSelectedEntity(id);
    setIsCreatingNew(false);
  }, []);

  const isCreateDisabled = useMemo(() => {
    if (type === CrmEnumsEntityType.Individual) {
      return !defaultValues?.firstName || !defaultValues.lastName;
    }
    return !defaultValues?.entityName;
  }, [type, defaultValues?.entityName, defaultValues?.firstName, defaultValues?.lastName]);

  const isButtonDisabled = isCreatingNew
    ? isCreateDisabled || isMutating || isCreating || hasHardDuplicates
    : !selectedEntity || isMutating;

  return (
    <BaseDrawer
      open={open}
      title={title}
      onClose={handleClose}
      primaryAction={{
        text: 'Link Contact',
        onClick: handleSubmit(onSubmit),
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
      disableContentPadding
      size={BaseDrawerSizes.lg}
    >
      <Stack sx={{ height: '100%', overflow: 'auto' }}>
        <Stack px={3} pb={2}>
          {type === CrmEnumsEntityType.Individual ? (
            <LayoutGrid container rowSpacing={1} columnSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
              <FieldWrapper
                fieldId={'firstName'}
                label={'First Name'}
                disableHelperText
                renderField={(error, id) => <TextField {...register('firstName')} id={id} error={error} />}
              />
              <FieldWrapper
                fieldId={'lastName'}
                label={'Last Name'}
                disableHelperText
                renderField={(error, id) => <TextField {...register('lastName')} id={id} error={error} />}
              />
              <FieldWrapper
                fieldId={'phone'}
                label={'Phone'}
                error={!!errors?.phone}
                errorMessage={errors?.phone?.message}
                renderField={(error, id) => (
                  <MaskedPhoneField
                    slotProps={{
                      htmlInput: {
                        autocomplete: 'off',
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
                  error={!!errors.email}
                  errorMessage={errors.email?.message}
                  renderField={(error) => (
                    <TextField
                      slotProps={{
                        htmlInput: {
                          autocomplete: 'off',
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
                renderField={() => <TextField {...register('entityName')} />}
              />
              <FieldWrapper
                fieldId={'entityType'}
                label={'Organisation Type'}
                disableHelperText
                renderField={() => (
                  <Controller
                    control={control}
                    name={'entityType'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        onChange={(_, value) => onChange(value?.value)}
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
                disableHelperText
                renderField={() => <AbnField name={'abn'} control={control} showSearchButton={false} />}
              />
              <FieldWrapper
                fieldId={'acn'}
                label={'ACN'}
                disableHelperText
                renderField={() => <MaskedField id={'acn'} control={control} name={'acn'} format={'### ### ###'} />}
              />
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
                          <KeyValue keyText={'First Name'} valueText={defaultValues?.firstName || ''} />
                          <KeyValue keyText={'Last Name'} valueText={defaultValues?.lastName || ''} />
                          <KeyValue keyText={'Phone'} valueText={formatPhoneWithPattern(defaultValues?.phone || '')} />
                          <KeyValue keyText={'Email'} valueText={defaultValues?.email || ''} />
                        </LayoutGrid>
                      ) : (
                        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 6 }}>
                          <KeyValue keyText={'Entity Name'} valueText={defaultValues?.entityName || ''} />
                          <KeyValue keyText={'Entity Type'} valueText={entityTypeLabel || ''} />
                          <KeyValue keyText={'ABN'} valueText={formatAbn(defaultValues?.abn ?? '')} />
                        </LayoutGrid>
                      )}
                      {(hasHardDuplicates || hasSoftDuplicates) && (
                        <Stack spacing={1} mt={1}>
                          <Typography color={'error.main'} variant={'small'}>
                            {duplicateErrorText}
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
              <ListItem key={item.id} dense divider={index !== contacts?.length - 1} sx={{ pl: 0 }}>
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
                  {getEntityHref && (
                    <IconButton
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

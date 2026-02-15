import { zodResolver } from '@hookform/resolvers/zod';
import LinkIcon from '@mui/icons-material/Link';
import OpenInNew from '@mui/icons-material/OpenInNew';
import {
  Autocomplete,
  CircularProgress,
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
import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import {
  CrmEnumsEntityType,
  NodifiEnumKindsBusiness,
  TypeOfCrmEnumsEntityType,
  TypeOfNodifiEnumKindsPart,
} from '@nodifi/types';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useOnInView } from 'react-intersection-observer';
import { BaseDrawerSizes } from '../../constants';
import {
  useAddRelationship,
  useGetApplicableIndividualsInfinite,
  useGetApplicableOrganisationsInfinite,
  useValidatedParams,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { getApplicableEntitySchema, GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { EntityStructureNodeData } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../Forms/MaskedPhoneField.component';

type AddEntityDrawerProps = {
  open: boolean;
  nodeData: EntityStructureNodeData;
  title?: string;
  type?: TypeOfCrmEnumsEntityType;
  kind?: TypeOfNodifiEnumKindsPart;
  onClose: () => void;
};

export const AddEntityDrawer = ({ open, title, type, onClose, nodeData, kind }: AddEntityDrawerProps) => {
  const { organisation } = useValidatedParams('organisation');
  const [selectedEntity, setSelectedEntity] = useState('');
  const notifications = useNotifications();

  const {
    register,
    control,
    watch,
    reset,
    formState: { errors },
  } = useForm<GetApplicableEntitySchemaType>({
    resolver: zodResolver(getApplicableEntitySchema),
  });

  useEffect(() => {
    reset();
    setSelectedEntity('');
  }, [open, reset]);

  const { firstName, lastName, phone, email, abn, acn, entityName, entityType } = watch();

  const {
    items: applicableOrganisations,
    isPending: isLoadingOrganisations,
    fetchNextPage: fetchNextPageOrganisations,
    hasNextPage: hasNextPageOrganisations,
    isFetchingNextPage: isFetchingNextPageOrganisations,
  } = useGetApplicableOrganisationsInfinite(
    organisation,
    { abn, acn, entityName, entityType },
    open && type === CrmEnumsEntityType.Organisation,
    50
  );

  const {
    items: applicableIndividuals,
    isPending: isLoadingIndividuals,
    fetchNextPage: fetchNextPageIndividuals,
    hasNextPage: hasNextPageIndividuals,
    isFetchingNextPage: isFetchingNextPageIndividuals,
  } = useGetApplicableIndividualsInfinite(
    organisation,
    { firstName, lastName, phone, email },
    open && type === CrmEnumsEntityType.Individual,
    50
  );

  const fetchNextPageCallback = useCallback(() => {
    if (type === CrmEnumsEntityType.Organisation) {
      if (hasNextPageOrganisations && !isFetchingNextPageOrganisations && fetchNextPageOrganisations) {
        fetchNextPageOrganisations();
      }
    } else {
      if (hasNextPageIndividuals && !isFetchingNextPageIndividuals && fetchNextPageIndividuals) {
        fetchNextPageIndividuals();
      }
    }
  }, [
    fetchNextPageIndividuals,
    fetchNextPageOrganisations,
    hasNextPageIndividuals,
    hasNextPageOrganisations,
    isFetchingNextPageIndividuals,
    isFetchingNextPageOrganisations,
    type,
  ]);

  const inViewRef = useOnInView((inView) => inView && fetchNextPageCallback());

  const addRelationship = useAddRelationship();

  const handleClose = useCallback(() => {
    onClose();
    setSelectedEntity('');
  }, [onClose, setSelectedEntity]);

  const handleSave = useCallback(() => {
    if (!nodeData?.nodeId || !kind) {
      notifications.addNotification({ title: 'Missing part or kind id', severity: 'error' });
      return;
    }
    addRelationship.mutate(
      {
        organisation,
        data: {
          organisationId: type === CrmEnumsEntityType.Organisation ? selectedEntity : undefined,
          individualId: type === CrmEnumsEntityType.Individual ? selectedEntity : undefined,
          parentId: nodeData.nodeId,
          kind,
        },
      },
      {
        onSuccess: () => {
          handleClose();
        },
        onError: () => notifications.addNotification({ title: 'Error adding relationship', severity: 'error' }),
      }
    );
  }, [selectedEntity, nodeData?.nodeId, kind, addRelationship, organisation, type, handleClose, notifications]);

  const getEntityData = useMemo(
    () => (type === CrmEnumsEntityType.Organisation ? applicableOrganisations : applicableIndividuals),
    [type, applicableOrganisations, applicableIndividuals]
  );

  const entityTypeOptions = useMemo(
    () =>
      Object.entries(NodifiEnumKindsBusiness)
        .map(([label, value]) => ({ value, label }))
        .filter((option) => option.value !== NodifiEnumKindsBusiness.Business),
    []
  );

  const isLoadingEntities = useMemo(
    () => (type === CrmEnumsEntityType.Organisation ? isLoadingOrganisations : isLoadingIndividuals),
    [isLoadingOrganisations, isLoadingIndividuals, type]
  );

  const isFetchingNextPage = useMemo(
    () => (type === CrmEnumsEntityType.Organisation ? isFetchingNextPageOrganisations : isFetchingNextPageIndividuals),
    [isFetchingNextPageOrganisations, isFetchingNextPageIndividuals, type]
  );

  const hasNextPage = useMemo(
    () => (type === CrmEnumsEntityType.Organisation ? hasNextPageOrganisations : hasNextPageIndividuals),
    [hasNextPageOrganisations, hasNextPageIndividuals, type]
  );

  return (
    <BaseDrawer
      open={open}
      title={`Add ${title}`}
      onClose={handleClose}
      primaryAction={{
        text: 'Link Contact',
        onClick: handleSave,
        buttonProps: {
          startIcon: <LinkIcon />,
          variant: 'contained',
          disabled: !selectedEntity || addRelationship.isPending,
          loading: addRelationship.isPending,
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
        <Stack px={3} pt={3} pb={2}>
          {type === CrmEnumsEntityType.Individual ? (
            <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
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
              <FieldWrapper fieldId={'abn'} label={'ABN'} renderField={() => <TextField {...register('abn')} />} />
              <FieldWrapper fieldId={'acn'} label={'ACN'} renderField={() => <TextField {...register('acn')} />} />
            </LayoutGrid>
          )}
        </Stack>
        <Divider />
        <Stack flexGrow={1} overflow={'auto'}>
          {isLoadingEntities && (
            <Stack sx={{ px: 3, py: 4 }} alignItems={'center'} justifyContent={'center'}>
              <CircularProgress />
            </Stack>
          )}
          {!isLoadingEntities &&
            getEntityData?.map((item, index) => (
              <ListItem key={item.id} dense divider={index !== getEntityData?.length - 1} sx={{ pl: 0 }}>
                <ListItemButton onClick={() => setSelectedEntity(item.id)} disableRipple>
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
                  <IconButton
                    disabled={isLoadingEntities}
                    size="small"
                    target="_blank"
                    onClick={(e) => e.stopPropagation()}
                    href={
                      type === CrmEnumsEntityType.Organisation
                        ? organisationsPaths.organisations.organisation.home.href(item.id)
                        : individualsPaths.individuals.individual.home.href(item.id)
                    }
                  >
                    <OpenInNew color="info" fontSize="inherit" />
                  </IconButton>
                </ListItemButton>
              </ListItem>
            ))}
          {!isLoadingEntities && !getEntityData?.length && (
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

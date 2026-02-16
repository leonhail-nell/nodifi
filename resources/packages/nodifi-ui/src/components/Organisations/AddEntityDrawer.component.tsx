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
import { CrmEnumsEntityType, NodifiEnumKindsBusiness, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useOnInView } from 'react-intersection-observer';
import { BaseDrawerSizes } from '../../constants';
import { getApplicableEntitySchema, GetApplicableEntitySchemaType } from '../../schemas/GetApplicableEntity.schema';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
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
};

export const AddEntityDrawer = ({
  open,
  title,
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
}: AddEntityDrawerProps) => {
  const [selectedEntity, setSelectedEntity] = useState('');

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
  }, [onClose, setSelectedEntity]);

  const handleSave = useCallback(() => {
    const selected = contacts.find((c) => c.id === selectedEntity);
    if (selected) {
      onLinkExisting(selected);
    }
  }, [selectedEntity, contacts, onLinkExisting]);

  const entityTypeOptions = useMemo(
    () =>
      Object.entries(NodifiEnumKindsBusiness)
        .map(([label, value]) => ({ value, label }))
        .filter((option) => option.value !== NodifiEnumKindsBusiness.Business),
    []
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
          disabled: !selectedEntity || isMutating,
          loading: isMutating,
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
                renderField={() => <TextField {...register('abn')} />}
              />
              <FieldWrapper
                fieldId={'acn'}
                label={'ACN'}
                disableHelperText
                renderField={() => <TextField {...register('acn')} />}
              />
            </LayoutGrid>
          )}
        </Stack>
        <Divider />
        <Stack flexGrow={1} overflow={'auto'}>
          {isLoading && (
            <Stack sx={{ px: 3, py: 4 }} alignItems={'center'} justifyContent={'center'}>
              <CircularProgress />
            </Stack>
          )}
          {!isLoading &&
            contacts?.map((item, index) => (
              <ListItem key={item.id} dense divider={index !== contacts?.length - 1} sx={{ pl: 0 }}>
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

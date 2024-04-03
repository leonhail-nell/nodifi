import { ApplicationOwnerProps, FieldWrapper, LayoutGrid, LayoutGridItem, ToggleButtonField } from '@/components';
import { Owner } from '@/constants';
import { Autocomplete, ListItem, ListItemText, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { ApplicationOwnerSchemaType } from './ApplicationOwner.schema';

export const ApplicationOwner = ({
  fieldBreakpoints = { xs: 6 },
  otherUserFieldBreakpoints = { xs: 12 },
  onSkip,
  currentUser,
  groups,
  groupsFetching = false,
  users,
  usersFetching = false,
}: ApplicationOwnerProps) => {
  const {
    control,
    watch,
    setValue,
    formState: { errors },
  } = useFormContext<ApplicationOwnerSchemaType>();

  const owner = watch('owner');

  const singleGroup = useMemo(() => groups?.length === 1, [groups]);
  const singleUser = useMemo(() => users?.length === 1, [users]);
  const hideBlock = useMemo(() => singleGroup && singleUser, [singleGroup, singleUser]);

  useEffect(() => {
    if (singleGroup) {
      setValue('groupId', groups?.at(0)?.id ?? '', { shouldValidate: true });
    }
    if (singleUser) {
      setValue('ownerId', users?.at(0)?.id ?? '', { shouldValidate: true });
      setValue('owner', Owner.Me, { shouldValidate: true });
    }
    if (singleGroup && singleUser) {
      onSkip?.();
    }
  }, [singleGroup, singleUser, setValue, users, groups, onSkip]);

  useEffect(() => {
    if (owner === Owner.Me && currentUser?.id) {
      setValue('ownerId', currentUser.id, { shouldValidate: true });
    } else if (owner === Owner.OtherUser) {
      setValue('groupId', '', { shouldValidate: true });
      setValue('ownerId', '', { shouldValidate: true });
    }
  }, [owner, setValue, currentUser]);

  useEffect(() => {
    if (currentUser?.defaultGroup?.id) {
      setValue('groupId', currentUser.defaultGroup.id, { shouldValidate: true });
    }
  }, [currentUser, setValue]);

  if (hideBlock) return null;

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Application Owner</Typography>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
        {!singleUser && (
          <LayoutGridItem breakPoints={fieldBreakpoints}>
            <FieldWrapper
              fieldId={'owner'}
              label={'Owner'}
              error={!!errors?.owner}
              errorMessage={errors?.owner?.message}
              renderField={() => (
                <ToggleButtonField name="owner" control={control}>
                  <ToggleButton value={Owner.Me}>{Owner.Me}</ToggleButton>
                  <ToggleButton value={Owner.OtherUser}>{Owner.OtherUser}</ToggleButton>
                </ToggleButtonField>
              )}
            />
          </LayoutGridItem>
        )}
        {!singleGroup && (
          <LayoutGridItem breakPoints={fieldBreakpoints}>
            <FieldWrapper
              label="Group"
              fieldId="groupId"
              error={!!errors?.groupId}
              errorMessage={errors?.groupId?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="groupId"
                  render={({ field: { value, onChange } }) => (
                    <Autocomplete
                      isOptionEqualToValue={(option, value) => option.id === value.id}
                      onChange={(_, data) => onChange(data?.id)}
                      value={groups?.find((o) => o.id === value) ?? null}
                      getOptionLabel={(option) => option.name}
                      loading={groupsFetching}
                      options={groups ?? []}
                      renderOption={(props, option) => (
                        <ListItem {...props} disablePadding>
                          <ListItemText
                            primary={option.name}
                            primaryTypographyProps={{
                              variant: 'body1',
                            }}
                            secondary={option.slug}
                            secondaryTypographyProps={{
                              variant: 'small',
                            }}
                          />
                        </ListItem>
                      )}
                      renderInput={(params) => <TextField {...params} />}
                    />
                  )}
                />
              )}
            />
          </LayoutGridItem>
        )}
        {owner === Owner.OtherUser && (
          <LayoutGridItem breakPoints={otherUserFieldBreakpoints}>
            <FieldWrapper
              label="Other User"
              fieldId="ownerId"
              error={!!errors?.ownerId}
              errorMessage={errors?.ownerId?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="ownerId"
                  render={({ field: { value, onChange } }) => (
                    <Autocomplete
                      isOptionEqualToValue={(option, value) => option.id === value.id}
                      getOptionLabel={(option) => `${option.name} - ${option.email}`}
                      onChange={(_, data) => onChange(data?.id)}
                      value={users?.find((o) => o.id === value) ?? null}
                      loading={usersFetching}
                      options={users ?? []}
                      renderOption={(props, option) => (
                        <ListItem {...props} disablePadding>
                          <ListItemText
                            primary={option.name}
                            primaryTypographyProps={{
                              variant: 'body1',
                            }}
                            secondary={option.email}
                            secondaryTypographyProps={{
                              variant: 'small',
                            }}
                          />
                        </ListItem>
                      )}
                      renderInput={(params) => <TextField {...params} />}
                    />
                  )}
                />
              )}
            />
          </LayoutGridItem>
        )}
      </LayoutGrid>
    </Stack>
  );
};

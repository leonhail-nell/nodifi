import { Autocomplete, ListItem, ListItemText, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { Owner } from '../../../constants';
import { ApplicationOwnerSchemaType } from '../../../schemas';
import { LayoutGrid, LayoutGridProps } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

export type ApplicationOwnerAccess = {
  isFetched: boolean;
  showGroups: boolean;
  showUser: boolean;
  canSelectSelf: boolean;
  users: App.Data.UserListData[];
  groups: App.Data.Groups.GroupListData[];
  defaultUserId: string;
  defaultUserGroupId: string;
};

export interface ApplicationOwnerProps {
  fieldBreakpoints?: LayoutGridProps['breakPoints'];
  otherUserFieldBreakpoints?: LayoutGridProps['breakPoints'];
  access: ApplicationOwnerAccess;
}

export type ApplicationOwnerForm = {
  applicationOwner: ApplicationOwnerSchemaType;
};

export const ApplicationOwner = ({
  fieldBreakpoints = { xs: 6 },
  otherUserFieldBreakpoints = { xs: 12 },
  access: { groups, users, showGroups, showUser, defaultUserId, defaultUserGroupId, canSelectSelf },
}: ApplicationOwnerProps) => {
  const {
    control,
    watch,
    setValue,
    formState: { errors },
  } = useFormContext<{ applicationOwner: ApplicationOwnerSchemaType }>();

  const owner = watch('applicationOwner.owner');
  const hideComponent = !showGroups && !showUser;

  const handleOwnerChange = useCallback(
    (owner: string) => {
      if (owner === Owner.OtherUser) {
        setValue('applicationOwner.owner', Owner.OtherUser, { shouldValidate: true });
        setValue('applicationOwner.groupId', '');
        setValue('applicationOwner.ownerId', '');
      } else {
        setValue('applicationOwner.owner', Owner.Me, { shouldValidate: true });
        setValue('applicationOwner.groupId', defaultUserGroupId, { shouldValidate: true });
        setValue('applicationOwner.ownerId', defaultUserId, { shouldValidate: true });
      }
    },
    [setValue, defaultUserId, defaultUserGroupId]
  );

  if (hideComponent) return null;

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Application Owner</Typography>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
        {showUser && (
          <LayoutGridItem breakPoints={fieldBreakpoints}>
            <FieldWrapper
              fieldId={'owner'}
              label={'Owner'}
              error={!!errors?.applicationOwner?.owner}
              errorMessage={errors?.applicationOwner?.owner?.message}
              renderField={() => (
                <ToggleButtonField
                  name="applicationOwner.owner"
                  control={control}
                  onChange={(_, value) => handleOwnerChange(value)}
                >
                  <ToggleButton value={Owner.Me} disabled={!canSelectSelf}>
                    {Owner.Me}
                  </ToggleButton>
                  <ToggleButton value={Owner.OtherUser}>{Owner.OtherUser}</ToggleButton>
                </ToggleButtonField>
              )}
            />
          </LayoutGridItem>
        )}
        {showGroups && (
          <LayoutGridItem breakPoints={fieldBreakpoints}>
            <FieldWrapper
              label="Group"
              fieldId="groupId"
              error={!!errors?.applicationOwner?.groupId}
              errorMessage={errors?.applicationOwner?.groupId?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name="applicationOwner.groupId"
                  render={({ field: { value, onChange } }) => (
                    <Autocomplete
                      isOptionEqualToValue={(option, value) => option.id === value.id}
                      onChange={(_, data) => onChange(data?.id)}
                      value={groups?.find((o) => o.id === value) ?? null}
                      getOptionLabel={(option) => option.name}
                      options={groups ?? []}
                      getOptionKey={(option) => option.id}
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
                      renderInput={(params) => <TextField error={error} {...params} />}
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
              error={!!errors?.applicationOwner?.ownerId}
              errorMessage={errors?.applicationOwner?.ownerId?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name="applicationOwner.ownerId"
                  render={({ field: { value, onChange } }) => (
                    <Autocomplete
                      isOptionEqualToValue={(option, value) => option.id === value.id}
                      getOptionLabel={(option) => `${option.name} - ${option.email}`}
                      onChange={(_, data) => onChange(data?.id)}
                      value={users?.find((o) => o.id === value) ?? null}
                      options={users ?? []}
                      getOptionKey={(option) => option.id}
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
                      renderInput={(params) => <TextField error={error} {...params} />}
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

import { ApplicationOwnerProps, FieldWrapper, LayoutGrid, LayoutGridItem, ToggleButtonField } from '@/components';
import { Owner } from '@/constants';
import { Autocomplete, ListItem, ListItemText, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { ApplicationOwnerSchemaType } from './ApplicationOwner.schema';

export const ApplicationOwner = ({
  fieldBreakpoints = { xs: 6 },
  otherUserFieldBreakpoints = { xs: 12 },
  access: { groups, users, showGroups, showUser },
}: ApplicationOwnerProps) => {
  const {
    control,
    watch,
    formState: { errors },
  } = useFormContext<ApplicationOwnerSchemaType>();

  const owner = watch('owner');
  const hideComponent = !showGroups && !showUser;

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
        {showGroups && (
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

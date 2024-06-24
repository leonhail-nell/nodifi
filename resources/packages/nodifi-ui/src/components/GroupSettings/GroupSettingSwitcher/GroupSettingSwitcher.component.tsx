import { Autocomplete, ListItem, ListItemText, Paper, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';

export const GroupSettingSwitcher = ({
  defaultGroup,
  accessibleGroups,
  onChangeGroup,
}: {
  defaultGroup: App.Data.Groups.GroupData;
  accessibleGroups: App.Data.Groups.GroupListData[];
  onChangeGroup?: (data: App.Data.Groups.GroupListData | null) => void;
}) => {
  const [group, setGroup] = useState<App.Data.Groups.GroupListData | null>(null);
  const groupId = useMemo(() => (group ? group.id : defaultGroup.id), [group, defaultGroup]);

  const handleChangeGroup = useCallback(
    (group: App.Data.Groups.GroupListData) => {
      setGroup(group);
      onChangeGroup?.(group);
    },
    [setGroup, onChangeGroup]
  );

  return (
    <Paper sx={(theme) => ({ backgroundColor: theme.palette.grey[100], padding: 2 })} elevation={0}>
      {accessibleGroups?.length > 1 ? (
        <Stack direction={'row'} gap={15} alignItems={'center'}>
          <Typography variant={'body2'}>Group</Typography>
          <Paper elevation={0} sx={{ width: '100%' }}>
            <Autocomplete
              fullWidth
              isOptionEqualToValue={(option, value) => option.id === value.id}
              disableClearable
              getOptionLabel={(option) => option.name}
              value={accessibleGroups?.find((group) => group.id === groupId) ?? undefined}
              options={accessibleGroups ?? []}
              onChange={(_, data) => handleChangeGroup(data)}
              renderInput={(params) => <TextField {...params} />}
              renderOption={(props, option) => (
                <ListItem {...props} disablePadding>
                  <ListItemText
                    primary={option.name}
                    primaryTypographyProps={{
                      variant: 'body1',
                    }}
                    secondary={`${option.slug}`}
                    secondaryTypographyProps={{
                      variant: 'small',
                    }}
                  />
                </ListItem>
              )}
            />
          </Paper>
        </Stack>
      ) : (
        <Typography variant={'body2'} sx={{ margin: 1 }}>
          {defaultGroup?.name}
        </Typography>
      )}
    </Paper>
  );
};

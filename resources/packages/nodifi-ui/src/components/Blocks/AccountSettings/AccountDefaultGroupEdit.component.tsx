import { Autocomplete, Button, ListItem, ListItemText, Stack, TextField } from '@mui/material';
import { useMemo, useState } from 'react';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

interface AccountDefaultGroupEditProps {
  defaultGroup: App.Data.Groups.GroupData;
  groups: App.Data.Groups.GroupListData[];
  onSave: (data: App.Data.Groups.GroupListData | null) => void;
  groupsFetching?: boolean;
  saving?: boolean;
}

export const AccountDefaultGroupEdit = ({
  defaultGroup,
  onSave,
  saving = false,
  groups,
  groupsFetching,
}: AccountDefaultGroupEditProps) => {
  const [group, setGroup] = useState<App.Data.Groups.GroupListData | null>(null);
  const groupId = useMemo(() => (group ? group.id : defaultGroup.id), [group, defaultGroup]);

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
      <FieldWrapper
        fieldId="accountGroupFieldEdit"
        label="Default Group"
        renderField={() => (
          <Autocomplete
            isOptionEqualToValue={(option, value) => option.id === value.id}
            loading={groupsFetching}
            getOptionLabel={(option) => option.name}
            value={groups?.find((group) => group.id === groupId) ?? null}
            options={groups ?? []}
            onChange={(_, data) => setGroup(data)}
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
        )}
      />
      <LayoutGridItem breakPoints={{ xs: 12 }}>
        <Stack direction={'row'} justifyContent={'flex-end'}>
          <Button variant={'contained'} loading={saving} onClick={() => onSave(group)}>
            Save Default Group
          </Button>
        </Stack>
      </LayoutGridItem>
    </LayoutGrid>
  );
};

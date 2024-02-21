import { FieldWrapper } from '@/components';
import { Divider, ListItem, ListItemButton, ListItemText, Stack, TextField } from '@mui/material';
import { memo, useMemo, useState } from 'react';

export interface EntitySearchProps {
  entities?: App.Data.Applications.BusinessData[];
  onClick: (business: App.Data.Applications.BusinessData) => void;
}

export const EntitySearch = ({ entities, onClick }: EntitySearchProps) => {
  const [filter, setFilter] = useState('');

  const EntityRow = memo(({ row }: { row: App.Data.Applications.BusinessData }) => {
    return (
      <ListItem disablePadding>
        <ListItemText
          primary={row.registeredBusinessName}
          primaryTypographyProps={{
            variant: 'body2',
          }}
          secondary={`${row.kind?.name} • Abn: ${row.abnNumber}`}
          secondaryTypographyProps={{
            variant: 'body1',
          }}
        />
      </ListItem>
    );
  });

  const filterEntities = useMemo(() => {
    return (
      entities?.filter((item: App.Data.Applications.BusinessData) => {
        const sanitise = (value: string | undefined) => value?.trim()?.toLocaleLowerCase() ?? '';

        const abnContains = item.abnNumber.replaceAll(' ', '')?.includes(filter.replaceAll(' ', ''));
        const businessContains = sanitise(item.registeredBusinessName)?.includes(sanitise(filter));
        const typeContains = sanitise(item?.kind?.name)?.includes(sanitise(filter));

        return abnContains || businessContains || typeContains;
      }) ?? []
    );
  }, [entities, filter]);

  return (
    <Stack direction={'column'} divider={<Divider />}>
      <FieldWrapper
        fieldId={'search'}
        label={'Search'}
        sx={{ paddingX: 3 }}
        renderField={() => <TextField onChange={(event) => setFilter(event.target?.value)} />}
      />

      {!filterEntities.length && (
        <ListItem>
          <ListItemText
            primary={'No results found.'}
            primaryTypographyProps={{
              variant: 'body1',
            }}
          />
        </ListItem>
      )}

      {!!filterEntities.length &&
        filterEntities.map((entity) => (
          <ListItemButton onClick={() => onClick(entity)}>
            <EntityRow row={entity} />
          </ListItemButton>
        ))}
    </Stack>
  );
};

import { Divider, ListItem, ListItemButton, ListItemText, Stack, TextField } from '@mui/material';
import { filterCommercialEntities } from '@nodifi/utils';
import { memo, useMemo, useState } from 'react';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';

interface EntitySearchProps {
  entities?: App.ApplicationForms.Enquiry.Data.Responses.PrimaryBorrowerData[];
  onClick: (business: App.ApplicationForms.Enquiry.Data.Responses.PrimaryBorrowerData) => void;
}

export const EntitySearch = ({ entities, onClick }: EntitySearchProps) => {
  const [filter, setFilter] = useState('');

  const EntityRow = memo(({ row }: { row: App.ApplicationForms.Enquiry.Data.Responses.PrimaryBorrowerData }) => {
    return (
      <ListItem disablePadding>
        <ListItemText
          primary={row.name}
          secondary={row.abn.length > 0 ? `${row.entityType} • ${row.abn}` : row.entityType}
          slotProps={{
            primary: {
              variant: 'body2',
            },
            secondary: {
              variant: 'body1',
            },
          }}
        />
      </ListItem>
    );
  });

  const filterEntities = useMemo(() => {
    return entities?.filter((item) => filterCommercialEntities(item, filter)) ?? [];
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
            slotProps={{
              primary: {
                variant: 'body2',
              },
            }}
          />
        </ListItem>
      )}

      {!!filterEntities.length &&
        filterEntities.map((entity) => (
          <ListItemButton key={entity.id} onClick={() => onClick(entity)}>
            <EntityRow row={entity} />
          </ListItemButton>
        ))}
    </Stack>
  );
};

import { Divider, ListItem, ListItemButton, ListItemText, Stack, TextField } from '@mui/material';
import { filterCommercialEntities } from '@nodifi/utils';
import { memo, useMemo, useState } from 'react';
import { getBusinessPrimaryLabel, getBusinessSecondaryLabel } from '../../../../utils';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';

export interface EntitySearchProps {
  entities?: App.ApplicationForms.Data.Responses.BusinessData[];
  onClick: (business: App.ApplicationForms.Data.Responses.BusinessData) => void;
}

export const EntitySearch = ({ entities, onClick }: EntitySearchProps) => {
  const [filter, setFilter] = useState('');

  const EntityRow = memo(({ row }: { row: App.ApplicationForms.Data.Responses.BusinessData }) => {
    return (
      <ListItem disablePadding>
        <ListItemText
          primary={getBusinessPrimaryLabel(row)}
          primaryTypographyProps={{
            variant: 'body2',
          }}
          secondary={getBusinessSecondaryLabel(row)}
          secondaryTypographyProps={{
            variant: 'body1',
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
            primaryTypographyProps={{
              variant: 'body1',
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

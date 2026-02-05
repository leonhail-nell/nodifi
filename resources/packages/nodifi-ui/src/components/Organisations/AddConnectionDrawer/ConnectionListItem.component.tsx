import ChevronRight from '@mui/icons-material/ChevronRight';
import { Chip, ListItem, ListItemButton, Stack, Typography, styled } from '@mui/material';
import { CrmEnumsEntityType } from '@nodifi/types';
import { RelationEntityIcon } from './RelationEntityIcon.component';

interface ConnectionListItemProps {
  connection: App.Crm.Organisations.Data.Responses.ApplicableRelationshipData;
  onClick: (connection: App.Crm.Organisations.Data.Responses.ApplicableRelationshipData) => void;
}

const StyledChip = styled(Chip)(() => ({
  borderRadius: 4,
}));

export const ConnectionListItem = ({ connection, onClick }: ConnectionListItemProps) => {
  return (
    <ListItem divider disablePadding>
      <ListItemButton onClick={() => onClick(connection)} sx={{ px: 3 }}>
        <Stack direction={'row'} spacing={2} alignItems={'center'} sx={{ width: '100%' }}>
          <RelationEntityIcon isOrganisationEntity={connection.entityType === CrmEnumsEntityType.Organisation} />
          <Stack flexGrow={1} spacing={0.5}>
            <Typography>{connection.title}</Typography>
            <Typography variant={'small'} color={'text.secondary'}>
              {connection.subtitles.join(' • ')}
            </Typography>
          </Stack>
          {connection.roles.length > 0 && (
            <Stack direction={'row'} spacing={1} sx={{ mt: 0.5 }}>
              {connection.roles.map((role) => (
                <StyledChip label={role} variant={'info'} size={'small'} key={role} />
              ))}
            </Stack>
          )}
          <Typography color={'text.secondary'} display={'flex'} alignItems={'center'} justifyContent={'center'}>
            <ChevronRight />
          </Typography>
        </Stack>
      </ListItemButton>
    </ListItem>
  );
};

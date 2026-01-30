import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import ChevronRight from '@mui/icons-material/ChevronRight';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Avatar, Chip, ListItem, ListItemButton, Stack, Typography, styled } from '@mui/material';
import { CrmEnumsEntityType } from '@nodifi/types';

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
        <Stack direction="row" spacing={2} alignItems="center" sx={{ width: '100%' }}>
          <Avatar
            variant="rounded"
            sx={(theme) => ({
              backgroundColor:
                connection.entityType === CrmEnumsEntityType.Organisation
                  ? theme.palette.primary.lighter
                  : theme.palette.green[50],
              borderRadius: 4,
            })}
          >
            {connection.entityType === CrmEnumsEntityType.Organisation ? (
              <BusinessOutlined color="primary" />
            ) : (
              <PersonOutlineOutlined color="success" />
            )}
          </Avatar>
          <Stack flexGrow={1} spacing={0.5}>
            <Typography>{connection.title}</Typography>
            <Typography variant="small" color="text.secondary">
              {connection.subtitles.join(' • ')}
            </Typography>
          </Stack>
          {connection.roles.length > 0 && (
            <Stack direction="row" spacing={1} sx={{ mt: 0.5 }}>
              {connection.roles.map((role) => (
                <StyledChip label={role} variant="info" size="small" key={role} />
              ))}
            </Stack>
          )}
          <Typography color="text.secondary" display={'flex'} alignItems={'center'} justifyContent={'center'}>
            <ChevronRight />
          </Typography>
        </Stack>
      </ListItemButton>
    </ListItem>
  );
};

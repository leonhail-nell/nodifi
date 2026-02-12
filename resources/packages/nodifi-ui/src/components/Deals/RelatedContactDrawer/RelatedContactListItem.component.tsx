import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import ChevronRight from '@mui/icons-material/ChevronRight';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Avatar, ListItem, ListItemButton, Stack, Typography } from '@mui/material';
import { BusinessTypes } from '../../../constants';

interface ContactListProps {
  contact: App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData;
  onClick: (
    contact: App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData
  ) => void;
  isBusiness?: boolean;
}

export const RelatedContactListItem = ({ contact, onClick, isBusiness = false }: ContactListProps) => {
  return (
    <ListItem key={contact.id} divider disablePadding>
      <ListItemButton onClick={() => onClick(contact)} sx={{ px: 3 }}>
        <Stack direction="row" spacing={2} alignItems="center" sx={{ width: '100%' }}>
          <Avatar
            variant="rounded"
            sx={(theme) => ({
              backgroundColor: isBusiness ? theme.palette.primary.lighter : theme.palette.green[50],
              borderRadius: 4,
            })}
          >
            {isBusiness ? <BusinessOutlined color="primary" /> : <PersonOutlineOutlined color="success" />}
          </Avatar>
          <Stack flexGrow={1} spacing={0.5}>
            <Typography>{contact.name}</Typography>
            <Typography variant="small" color="text.secondary">
              {'abn' in contact
                ? `${BusinessTypes[contact.type]}${contact.abn ? ` • ABN ${contact.abn}` : ''}${contact.acn ? ` • ACN ${contact.acn}` : ''}`
                : `${contact.phone || ''}${contact.phone && contact.email ? ' • ' : ''}${contact.email || ''}`}
            </Typography>
          </Stack>
          <Typography color="text.secondary" display={'flex'} alignItems={'center'} justifyContent={'center'}>
            <ChevronRight />
          </Typography>
        </Stack>
      </ListItemButton>
    </ListItem>
  );
};

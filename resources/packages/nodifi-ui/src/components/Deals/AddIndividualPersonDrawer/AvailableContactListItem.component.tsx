import EmailOutlined from '@mui/icons-material/EmailOutlined';
import OpenInNew from '@mui/icons-material/OpenInNew';
import PhoneOutlined from '@mui/icons-material/PhoneOutlined';
import { IconButton, ListItem, ListItemButton, Radio, Stack, Typography } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

/** Temporary type — replace with generated type once backend DTO exists. */
export interface ContactData {
  id: string;
  type: 'individual' | 'person';
  firstName: string;
  middleName: string | null;
  lastName: string;
  email: string | null;
  phone: string | null;
}

interface AvailableContactListItemProps {
  contact: ContactData;
  selected: boolean;
  onSelect: (contact: ContactData) => void;
}

export const AvailableContactListItem = ({ contact, selected, onSelect }: AvailableContactListItemProps) => {
  const navigate = useNavigate();

  const formattedPhone = formatPhoneWithPattern(contact.phone);
  const formatFullName = useCallback(({ firstName, middleName, lastName }: ContactData) => {
    return [firstName, middleName, lastName].filter(Boolean).join(' ');
  }, []);

  return (
    <ListItem divider disablePadding>
      <ListItemButton onClick={() => onSelect(contact)} sx={{ px: 3 }}>
        <Stack direction={'row'} spacing={2} alignItems={'center'} sx={{ width: '100%' }}>
          <Radio checked={selected} tabIndex={-1} disableRipple sx={{ p: 0 }} />
          <Stack flexGrow={1} spacing={0.5}>
            <Typography fontWeight={500}>{formatFullName(contact)}</Typography>
            <Stack direction={'row'} alignItems={'center'} spacing={0.5}>
              {formattedPhone && (
                <>
                  <PhoneOutlined sx={{ fontSize: 14, color: 'text.secondary' }} />
                  <Typography variant={'small'} color={'text.secondary'}>
                    {formattedPhone}
                  </Typography>
                </>
              )}
              {formattedPhone && contact.email && (
                <Typography variant={'small'} color={'text.secondary'}>
                  &bull;
                </Typography>
              )}
              {contact.email && (
                <>
                  <EmailOutlined sx={{ fontSize: 14, color: 'text.secondary' }} />
                  <Typography variant={'small'} color={'text.secondary'}>
                    {contact.email}
                  </Typography>
                </>
              )}
            </Stack>
          </Stack>
          {contact.type === 'individual' && (
            <IconButton
              size={'small'}
              onClick={(e) => {
                e.stopPropagation();
                navigate(paths.individuals.individual.home.href(contact.id));
              }}
              color={'info'}
            >
              <OpenInNew fontSize={'small'} />
            </IconButton>
          )}
        </Stack>
      </ListItemButton>
    </ListItem>
  );
};

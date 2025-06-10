import LinkIcon from '@mui/icons-material/Link';
import MailOutlineIcon from '@mui/icons-material/MailOutline';
import PhoneAndroidIcon from '@mui/icons-material/PhoneAndroid';
import { Box, ListItem, ListItemIcon, ListItemText, Stack, Typography } from '@mui/material';
import { HTMLAttributes } from 'react';

interface SendBankStatementRequestRecipientListItemProps {
  props: HTMLAttributes<HTMLLIElement>;
  email?: string;
  phone?: string;
  sent?: boolean;
}

export const SendBankStatementRequestRecipientListItem = ({
  props,
  email,
  phone,
  sent,
}: SendBankStatementRequestRecipientListItemProps) => {
  return (
    <ListItem {...props} disablePadding>
      <ListItemText
        primary={
          <Box sx={{ display: 'flex', flexDirection: 'column' }}>
            {email && (
              <Box
                sx={{
                  display: 'flex',
                  alignItems: 'center',
                  justifyContent: 'space-between',
                  mb: phone ? 2 : 0,
                }}
              >
                <Stack direction={'row'}>
                  <ListItemIcon sx={{ minWidth: 'unset', mr: 1 }}>
                    <MailOutlineIcon />
                  </ListItemIcon>
                  <Typography>{email}</Typography>
                </Stack>
                {sent && (
                  <ListItemIcon sx={{ minWidth: 'unset' }}>
                    <LinkIcon color="primary" />
                  </ListItemIcon>
                )}
              </Box>
            )}
            {phone && (
              <Box sx={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between' }}>
                <Stack direction={'row'}>
                  <ListItemIcon sx={{ minWidth: 'unset', mr: 1 }}>
                    <PhoneAndroidIcon />
                  </ListItemIcon>
                  <Typography>{phone}</Typography>
                </Stack>
                {sent && (
                  <ListItemIcon sx={{ minWidth: 'unset' }}>
                    <LinkIcon color="primary" />
                  </ListItemIcon>
                )}
              </Box>
            )}
            {!email && !phone && <Typography>No phone or email address entered.</Typography>}
          </Box>
        }
      />
    </ListItem>
  );
};

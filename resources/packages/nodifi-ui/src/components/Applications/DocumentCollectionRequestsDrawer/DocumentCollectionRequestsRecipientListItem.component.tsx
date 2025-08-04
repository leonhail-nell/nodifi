import LinkIcon from '@mui/icons-material/Link';
import MailOutlineIcon from '@mui/icons-material/MailOutline';
import PhoneAndroidIcon from '@mui/icons-material/PhoneAndroid';
import { Box, ListItem, ListItemIcon, ListItemProps, ListItemText, Stack, Typography } from '@mui/material';

interface DocumentCollectionRequestsRecipientListItemProps extends ListItemProps {
  email?: string;
  phone?: string;
  isExternal?: boolean;
  hasRequestsViaEmail?: boolean;
  hasRequestsViaPhone?: boolean;
}

export const DocumentCollectionRequestsRecipientListItem = ({
  email,
  phone,
  isExternal,
  hasRequestsViaEmail,
  hasRequestsViaPhone,
  ...rest
}: DocumentCollectionRequestsRecipientListItemProps) => {
  if (isExternal) return;

  return (
    <ListItem {...rest}>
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
                {hasRequestsViaEmail && (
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
                {hasRequestsViaPhone && (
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

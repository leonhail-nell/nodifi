import AlternateEmail from '@mui/icons-material/AlternateEmail';
import Domain from '@mui/icons-material/Domain';
import PhoneAndroid from '@mui/icons-material/PhoneAndroid';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { Stack, Typography } from '@mui/material';
import { ComponentPropsWithRef } from 'react';

interface ReferenceItemProps extends ComponentPropsWithRef<typeof Stack> {
  name: string;
  title: string;
  company?: string;
  addressOne?: string;
  addressTwo?: string;
  phone?: string;
  email?: string;
}

export const ReferenceItem = ({
  name,
  title,
  company,
  addressOne,
  addressTwo,
  phone,
  email,
  ...rest
}: ReferenceItemProps) => {
  return (
    <Stack padding={2} {...rest}>
      <Stack spacing={2} direction={'row'} alignItems={'center'}>
        <Typography variant="body2">{name}</Typography>
        <Typography variant="small">{title}</Typography>
      </Stack>

      {company && (
        <Stack direction={'row'} spacing={1}>
          <Domain fontSize="small" />
          <Typography noWrap>{company}</Typography>
        </Stack>
      )}

      {(addressOne || addressTwo) && (
        <Stack direction={'row'} spacing={1}>
          <PlaceOutlined fontSize="small" />

          <Stack minWidth={0}>
            <Typography noWrap>{addressOne}</Typography>
            <Typography noWrap>{addressTwo}</Typography>
          </Stack>
        </Stack>
      )}

      {phone && (
        <Stack direction={'row'} spacing={1}>
          <PhoneAndroid fontSize="small" />
          <Typography noWrap>{phone}</Typography>
        </Stack>
      )}

      {email && (
        <Stack direction={'row'} spacing={1}>
          <AlternateEmail fontSize="small" />
          <Typography noWrap>{email}</Typography>
        </Stack>
      )}
    </Stack>
  );
};

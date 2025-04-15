import OpenInNew from '@mui/icons-material/OpenInNew';
import { Box, Typography } from '@mui/material';
import { ReactElement } from 'react';
import { Link } from 'react-router-dom';
import {
  ContactCard,
  KeyValue,
  LayoutGrid,
  LayoutGridItem,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../components';
import { LMGStaff } from '../constants';
import { KeyOfLMGStaff } from '../types';

type ContactsTeamType = {
  [name: string]: (App.Data.ContactData & {
    image?: KeyOfLMGStaff;
  })[];
};

export interface ContactsDataProps {
  teams: ContactsTeamType;
  referralHubPhoneNumber: string;
}

export const Contacts = ({ teams, referralHubPhoneNumber }: ContactsDataProps): ReactElement => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Contacts" />
      </PageHeader>
      <PageContent spacing={4}>
        <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 3 }}>
          <Box>
            <Typography sx={{ color: (theme) => theme.palette.text.secondary }}> Referral Hub Support </Typography>
            <Link to={`tel:${referralHubPhoneNumber}`}>
              <Typography sx={{ color: (theme) => theme.palette.text.primary }} fontWeight={500}>
                {referralHubPhoneNumber}
              </Typography>
            </Link>
          </Box>
          <Box>
            <Typography sx={{ color: (theme) => theme.palette.text.secondary }}> Scenarios and Training </Typography>
            <Link to={'tel:1300 769 417'}>
              <Typography sx={{ color: (theme) => theme.palette.text.primary }} fontWeight={500}>
                1300 769 417
              </Typography>
            </Link>
          </Box>
          <Box>
            <Typography sx={{ color: (theme) => theme.palette.text.secondary }}> Security </Typography>
            <Link to={'/report-incident'} target="blank">
              <Typography fontWeight={500} sx={{ color: (theme) => theme.palette.info.main }}>
                Report a concern <OpenInNew fontSize="inherit" />
              </Typography>
            </Link>
          </Box>
          <Box>
            <Typography sx={{ color: (theme) => theme.palette.text.secondary }}> Data Request </Typography>
            <Link to={'/data-request'} target="blank">
              <Typography fontWeight={500} sx={{ color: (theme) => theme.palette.info.main }}>
                Request your data
                <OpenInNew fontSize="inherit" />
              </Typography>
            </Link>
          </Box>
        </LayoutGrid>
        <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12 }}>
          <KeyValue keyText={'Opening Hours'} valueText={'Monday to Friday 9am to 5pm (Sydney Time)'} />
        </LayoutGrid>

        {Object.keys(teams).map((name: string) => (
          <LayoutGrid breakPoints={{ xs: 12, sm: 12, md: 6, lg: 4 }} rowSpacing={4}>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <Typography variant="h4">{name}</Typography>
            </LayoutGridItem>
            {teams?.[name]?.map((person) => (
              <ContactCard
                name={person.name}
                team={person.team}
                role={person.role}
                email={person.email}
                phone={person.phone}
                image={LMGStaff[person.image]}
              />
            ))}
          </LayoutGrid>
        ))}
      </PageContent>
    </PageContainer>
  );
};

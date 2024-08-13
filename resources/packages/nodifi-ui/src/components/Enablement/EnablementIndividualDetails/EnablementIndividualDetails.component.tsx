import { IndividualDetailsStatusVariant } from '@/constants';
import { MailOutline, Phone } from '@mui/icons-material';
import { Chip, Divider, Stack, Typography } from '@mui/material';

export interface EnablementIndividualDetailsProps {
  people?: App.Enablement.Data.IndividualDetailsData[];
  loading: boolean;
}

export const EnablementIndividualDetails = ({ people = [], loading }: EnablementIndividualDetailsProps) => {
  if (loading) {
    return <Stack height={26}></Stack>;
  }

  return (
    <Stack divider={<Divider />} spacing={1}>
      {people.map((person) => (
        <Stack
          direction={'row'}
          flexWrap="wrap"
          justifyContent={'space-between'}
          spacing={{ md: 1, lg: 2 }}
          key={person.id}
        >
          <Stack direction={'row'} justifyContent={'start'} spacing={2}>
            <Typography variant="h6" noWrap>
              {person.name}
            </Typography>
            <Typography noWrap> {person.role} </Typography>
            <Stack direction="row" spacing={1} alignItems="center">
              <Phone sx={{ fontSize: 14 }} />
              <Typography variant={'body2'}>{person.mobileNumber}</Typography>
            </Stack>
            <Stack direction="row" spacing={1} alignItems="center">
              <MailOutline sx={{ fontSize: 14 }} />
              <Typography variant={'body2'}>{person.email}</Typography>
            </Stack>
          </Stack>

          <Stack direction={'row'} justifyContent={{ md: 'start', lg: 'end' }} spacing={1}>
            <Chip
              size="small"
              variant={IndividualDetailsStatusVariant[person.privacyStatement]}
              label={`Privacy Statement: ${person.privacyStatement}`}
            />
            {person.creditGuide && (
              <Chip
                size="small"
                variant={IndividualDetailsStatusVariant[person.creditGuide]}
                label={`Credit Guide and Quote: ${person.creditGuide}`}
              />
            )}
            <Chip
              size="small"
              variant={IndividualDetailsStatusVariant[person.factFind]}
              label={`Fact Find: ${person.factFind}`}
            />
            {person.cpdd && (
              <Chip size="small" variant={IndividualDetailsStatusVariant[person.cpdd]} label={`CPDD: ${person.cpdd}`} />
            )}
            {person.bid && (
              <Chip size="small" variant={IndividualDetailsStatusVariant[person.bid]} label={`BID: ${person.bid}`} />
            )}
          </Stack>
        </Stack>
      ))}
    </Stack>
  );
};

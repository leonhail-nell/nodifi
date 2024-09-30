import { ApplicationType, EnablementIndividualApplicationType, IndividualDetailsStatusVariant } from '@/constants';
import { useIndividualDetails } from '@/hooks';
import { TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';
import { getApplicationType } from '@/utils';
import { MailOutline, Phone } from '@mui/icons-material';
import { Chip, Divider, Stack, Typography } from '@mui/material';

export interface IndividualDetailsProps {
  application?: string;
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null;
}

export const IndividualDetails = ({ application, applicationType }: IndividualDetailsProps) => {
  const { data, isLoading } = useIndividualDetails(application, {
    enabled: !!application && !!applicationType && EnablementIndividualApplicationType.includes(applicationType),
  });

  if (getApplicationType(applicationType) === ApplicationType.business) {
    return;
  }

  return (
    <Stack height={isLoading ? 100 : 'auto'} divider={<Divider />}>
      {data?.map((person) => (
        <Stack direction={'row'} flexWrap="wrap" justifyContent={'space-between'} my={1} key={person.id}>
          <Stack direction={'row'} alignItems={'center'} justifyContent={'start'} spacing={2}>
            <Typography variant="h6" noWrap>
              {person.name}
            </Typography>
            <Typography noWrap color={'text.secondary'}>
              {person.role}
            </Typography>
            {person.mobileNumber && (
              <Stack direction="row" spacing={1} alignItems="center">
                <Phone sx={{ fontSize: 14 }} />
                <Typography variant={'label'}>{person.mobileNumber}</Typography>
              </Stack>
            )}

            {person.email && (
              <Stack direction="row" spacing={1} alignItems="center">
                <MailOutline sx={{ fontSize: 14 }} />
                <Typography variant={'label'}>{person.email}</Typography>
              </Stack>
            )}
          </Stack>

          <Stack direction={'row'} alignItems={'center'} justifyContent={{ md: 'start', lg: 'end' }} spacing={1}>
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

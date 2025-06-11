import MailOutline from '@mui/icons-material/MailOutline';
import Phone from '@mui/icons-material/Phone';
import { Chip, Divider, Stack, Typography } from '@mui/material';
import { NodifiEnumApplicantType, TypeOfNodifiEnumApplicantType } from '@nodifi/types';
import { IndividualDetailsStatusVariant } from '../../constants';
import { useApplication, useFeatureAccess, useIndividualDetails } from '../../hooks';
import { formatPhoneWithPattern } from '../../utils';

export interface IndividualDetailsProps {
  application?: string;
  applicantType?: TypeOfNodifiEnumApplicantType | null;
}

export const IndividualDetails = ({ application, applicantType }: IndividualDetailsProps) => {
  const { data: applicantsData } = useIndividualDetails(application, applicantType === NodifiEnumApplicantType.Person);
  const { data: applicationData } = useApplication(application);
  const { currentUser } = useFeatureAccess();

  if (applicantType === NodifiEnumApplicantType.Business) {
    return <></>;
  }

  return (
    <Stack divider={<Divider />}>
      {applicantsData?.map((person, index) => (
        <Stack direction={'row'} flexWrap="wrap" justifyContent={'space-between'} my={1} key={`applicant-${index}`}>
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
                <Typography variant={'label'}>{formatPhoneWithPattern(person.mobileNumber)}</Typography>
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
              variant={IndividualDetailsStatusVariant[person.privacyStatementStatus]}
              label={`Privacy Statement: ${person.privacyStatementStatus}`}
            />

            {person.creditGuideStatus && person.role !== 'Non-Borrowing Spouse' && (
              <Chip
                size="small"
                variant={IndividualDetailsStatusVariant[person.creditGuideStatus]}
                label={`Credit Guide and Quote: ${person.creditGuideStatus}`}
              />
            )}

            <Chip
              size="small"
              variant={IndividualDetailsStatusVariant[person.factFindStatus]}
              label={`Fact Find: ${person.factFindStatus}`}
            />

            {person.bidStatus && (
              <Chip
                size="small"
                variant={IndividualDetailsStatusVariant[person.bidStatus]}
                label={`BID: ${person.bidStatus}`}
              />
            )}

            {currentUser?.user?.defaultGroup?.showBrokerAcknowledgement &&
              applicationData?.isCommercial &&
              person.brokerAcknowledgementStatus && (
                <Chip
                  size="small"
                  variant={IndividualDetailsStatusVariant[person.brokerAcknowledgementStatus]}
                  label={`Broker Acknowledgement: ${person.brokerAcknowledgementStatus}`}
                />
              )}
          </Stack>
        </Stack>
      ))}
    </Stack>
  );
};

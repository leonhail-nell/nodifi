import MailOutlined from '@mui/icons-material/MailOutline';
import PhoneOutlined from '@mui/icons-material/PhoneOutlined';
import PrivacyTipOutlined from '@mui/icons-material/PrivacyTipOutlined';
import RequestQuoteOutlined from '@mui/icons-material/RequestQuoteOutlined';
import TaskOutllined from '@mui/icons-material/TaskOutlined';
import { Box, Chip, Divider, Stack, SvgIcon, Typography } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { NodifiEnumApplicantType, TypeOfEnablementEnumsIndividualDetailsStatus } from '@nodifi/types';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { memo, useCallback } from 'react';
import { useParams } from 'react-router-dom';
import { IndividualDetailsStatusVariant } from '../../../constants';
import { useApplication, useIndividualDetails } from '../../../hooks';
import { ContactLink } from '../ContactLink.component';

const DocumentStatus = memo(
  ({
    name,
    status,
    icon,
  }: {
    name: string;
    status: TypeOfEnablementEnumsIndividualDetailsStatus;
    icon: typeof SvgIcon;
  }) => {
    const Icon = icon;

    return (
      <Stack direction={'row'} alignItems={'center'} spacing={1} justifyContent={'space-between'}>
        <Chip
          size={'small'}
          label={<Icon sx={{ fontSize: 14 }} />}
          variant={IndividualDetailsStatusVariant[status]}
          sx={{
            width: 22,
            height: 22,
            '& .MuiChip-label': {
              p: 0,
              lineHeight: 0,
            },
          }}
        />
        <Typography variant={'small'} sx={{ flexGrow: 1 }}>
          <strong>{name}</strong>
        </Typography>
        <Typography variant={'small'}>{status}</Typography>
      </Stack>
    );
  }
);

const Applicant = memo(({ applicant }: { applicant: App.Enablement.Data.IndividualDetailsData }) => {
  return (
    <Stack spacing={1}>
      <Box>
        <ContactLink
          variant={'body2'}
          href={applicant.individualId ? paths.individuals.individual.home.href(applicant.individualId) : undefined}
          sx={{
            display: 'block',
            color: 'inherit',
          }}
          value={applicant.name}
        />
        <Typography variant={'small'} color={'text.secondary'}>
          {applicant.role}
        </Typography>
      </Box>

      <Box>
        {applicant.mobileNumber && (
          <Stack direction="row" spacing={1} alignItems="center">
            <PhoneOutlined sx={{ fontSize: 14 }} />
            <ContactLink
              variant={'small'}
              href={`tel:${applicant.mobileNumber}`}
              value={formatPhoneWithPattern(applicant.mobileNumber)}
            />
          </Stack>
        )}

        {applicant.email && (
          <Stack direction="row" spacing={1} alignItems="center">
            <MailOutlined sx={{ fontSize: 14 }} />
            <ContactLink
              variant={'small'}
              href={`mailto:${applicant.email}`}
              sx={{
                width: '220px',
                overflow: 'hidden',
                textOverflow: 'ellipsis',
                whiteSpace: 'nowrap',
              }}
              value={applicant.email}
            />
          </Stack>
        )}
      </Box>

      <Stack spacing={0.5}>
        {applicant.privacyStatementStatus && (
          <DocumentStatus name={'Privacy'} status={applicant.privacyStatementStatus} icon={PrivacyTipOutlined} />
        )}

        {applicant.creditGuideStatus && applicant.role !== 'Non-Borrowing Spouse' && (
          <DocumentStatus
            name={'Credit Guide & Quote'}
            status={applicant.creditGuideStatus}
            icon={RequestQuoteOutlined}
          />
        )}

        {applicant.bidStatus && <DocumentStatus name={'BID'} status={applicant.bidStatus} icon={TaskOutllined} />}
      </Stack>
    </Stack>
  );
});

export const ContactsContent = () => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { data: applicantsData } = useIndividualDetails(
    application,
    applicationData?.applicantType === NodifiEnumApplicantType.Person
  );

  // For the smooth brains
  const isNotLastApplicant = useCallback(
    (index: number) => index < (applicantsData?.length || 0) - 1,
    [applicantsData]
  );

  if (!applicantsData) {
    return null;
  }

  return (
    <Stack spacing={1}>
      <Typography variant={'h6'}>Contacts</Typography>

      <Stack spacing={1}>
        {applicantsData?.map((applicant, index) => (
          <>
            <Applicant key={applicant.id} applicant={applicant} />

            {isNotLastApplicant(index) && <Divider />}
          </>
        ))}
      </Stack>
    </Stack>
  );
};
